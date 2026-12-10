<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\User;
use App\Support\CertificateAssetHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use ZipArchive;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = Auth::user();
        $search = trim((string) $request->query('search', ''));

        $freeLimit = (int) ($user->free_quota_limit ?? SubscriptionController::FREE_QUOTA_LIMIT);
        $freeUsed = min((int) ($user->free_certificates_used ?? 0), $freeLimit);
        $freeRemaining = max(0, $freeLimit - $freeUsed);
        $paidRemaining = (int) ($user->paid_quota ?? 0);

        $stats = [
            'free_limit' => $freeLimit,
            'free_used' => $freeUsed,
            'free_remaining' => $freeRemaining,
            'paid_remaining' => $paidRemaining,
            'total_available_quota' => $freeRemaining + $paidRemaining,
            'total_batches' => $user->certificateBatches()->count(),
            'total_certificates' => $user->certificates()->count(),
            'total_downloads' => (int) $user->certificates()->sum('download_count'),
        ];

        $batchesQuery = $user->certificateBatches()
            ->withCount('certificates')
            ->latest();

        if ($search !== '') {
            $batchesQuery->where(function ($query) use ($search) {
                $query->where('event_name', 'like', "%{$search}%")
                    ->orWhere('organization_name', 'like', "%{$search}%")
                    ->orWhere('signer_name', 'like', "%{$search}%")
                    ->orWhere('template', 'like', "%{$search}%");
            });
        }

        $batches = $batchesQuery
            ->paginate(8, ['*'], 'batches_page')
            ->withQueryString();

        $certificatesQuery = $user->certificates()
            ->with('batch')
            ->latest();

        if ($search !== '') {
            $certificatesQuery->where(function ($query) use ($search) {
                $query->where('recipient_name', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhere('certificate_number', 'like', "%{$search}%")
                    ->orWhere('verification_code', 'like', "%{$search}%")
                    ->orWhereHas('batch', function ($batchQuery) use ($search) {
                        $batchQuery->where('event_name', 'like', "%{$search}%")
                            ->orWhere('organization_name', 'like', "%{$search}%");
                    });
            });
        }

        $certificates = $certificatesQuery
            ->paginate(10, ['*'], 'certificates_page')
            ->withQueryString();

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
            'batches' => $batches,
            'certificates' => $certificates,
            'search' => $search,
        ]);
    }

    public function downloadCertificate(Certificate $certificate)
    {
        abort_unless((int) $certificate->user_id === (int) Auth::id(), 403);

        $certificate->increment('download_count');
        $filename = Str::slug($certificate->recipient_name) ?: 'peserta';

        return CertificateAssetHelper::buildPdfForCertificate($certificate)
            ->download("sertifikat-{$filename}.pdf");
    }

    public function downloadBatchZip(CertificateBatch $batch)
    {
        abort_unless((int) $batch->user_id === (int) Auth::id(), 403);

        $batch->load(['certificates', 'user']);
        if ($batch->certificates->isEmpty()) {
            return back()->withErrors([
                'batch' => 'Batch ini belum memiliki data sertifikat untuk diunduh.',
            ]);
        }

        if (!class_exists(ZipArchive::class)) {
            return back()->withErrors([
                'batch' => 'Ekstensi ZipArchive tidak tersedia di server PHP.',
            ]);
        }

        $tempDir = storage_path('app/temp-zips');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0775, true);
        }

        $eventSlug = Str::slug($batch->event_name ?: 'kegiatan') ?: 'kegiatan';
        $zipPath = $tempDir . DIRECTORY_SEPARATOR . "batch-{$batch->id}-" . Str::random(8) . '.zip';

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->withErrors([
                'batch' => 'Gagal membuat arsip ZIP sertifikat.',
            ]);
        }

        foreach ($batch->certificates as $index => $certificate) {
            $pdfBytes = CertificateAssetHelper::buildPdfForCertificate($certificate)->output();
            $seq = str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);
            $recipientSlug = Str::slug($certificate->recipient_name) ?: 'peserta';
            $zip->addFromString("{$seq}-{$recipientSlug}.pdf", $pdfBytes);
            $certificate->increment('download_count');
        }

        $zip->close();

        return response()->streamDownload(function () use ($zipPath): void {
            $stream = @fopen($zipPath, 'rb');
            if ($stream !== false) {
                fpassthru($stream);
                fclose($stream);
            }
            @unlink($zipPath);
        }, "sertifikat-{$eventSlug}.zip", [
            'Content-Type' => 'application/zip',
        ]);
    }

    public function openInPreview(CertificateBatch $batch): RedirectResponse
    {
        abort_unless((int) $batch->user_id === (int) Auth::id(), 403);

        $batch->load(['certificates' => fn ($query) => $query->orderBy('id'), 'user']);
        if ($batch->certificates->isEmpty()) {
            return back()->withErrors([
                'batch' => 'Batch ini belum memiliki data sertifikat untuk dibuka di preview.',
            ]);
        }

        $logoPaths = CertificateAssetHelper::resolveBatchLogoPaths($batch);
        $userLogos = $batch->user
            ? $batch->user->resolvedOrganizationLogos()
            : [1 => null, 2 => null, 3 => null, 4 => null];

        $participants = [];
        foreach ($batch->certificates as $cert) {
            $participants[] = [
                'name' => $cert->recipient_name,
                'institution' => $cert->institution ?? '',
                'certificate_id' => $cert->id,
                'certificate_number' => $cert->certificate_number,
                'verification_code' => $cert->verification_code,
                'signer_qr_image' => CertificateAssetHelper::signerQrDataUri($cert->verification_code),
                'overrides' => is_array($cert->custom_data) ? $cert->custom_data : [],
            ];
        }

        $certificateData = [
            'batch_id' => $batch->id,
            'template' => $batch->template,
            'document_code' => $batch->document_code ?: 'SERT',
            'organizer_code' => $batch->organizer_code ?: '',
            'organization_name' => $batch->organization_name ?? '',
            'event_name' => $batch->event_name ?? '',
            'event_date' => optional($batch->event_date)->format('Y-m-d') ?? '',
            'description' => $batch->description ?? '',
            'signer_name' => $batch->signer_name ?? '',
            'signer_position' => $batch->signer_position ?? '',
            'quantity' => count($participants),
            'input_mode' => 'manual',
            'signature' => $batch->signature_path,
            'logo_slots' => $userLogos,
            'organization_logos' => $logoPaths,
        ];

        session([
            'certificateParticipants' => $participants,
            'certificateData' => $certificateData,
            'certificateSignature' => $batch->signature_path,
        ]);

        return redirect()->route('participants.preview.show');
    }
}

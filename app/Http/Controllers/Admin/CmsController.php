<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Template;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CmsController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_batches' => CertificateBatch::count(),
            'total_certificates' => Certificate::count(),
        ];

        $recentBatches = CertificateBatch::with('user')
            ->withCount('certificates')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBatches'));
    }

    public function batches()
    {
        $batches = CertificateBatch::with('user')
            ->withCount('certificates')
            ->latest()
            ->paginate(10);

        return view('admin.batches.index', compact('batches'));
    }

    public function certificates(Request $request)
    {
        $query = Certificate::with(['batch', 'user'])->latest();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($sub) use ($q) {
                $sub->where('recipient_name', 'like', "%{$q}%")
                    ->orWhere('institution', 'like', "%{$q}%")
                    ->orWhere('certificate_number', 'like', "%{$q}%")
                    ->orWhere('verification_code', 'like', "%{$q}%");
            });
        }

        $certificates = $query->paginate(15)->withQueryString();

        return view('admin.certificates.index', compact('certificates'));
    }
    public function templates()
    {
        $templates = Template::latest()->paginate(12);
        return view('admin.templates.index', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'template_image' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:5120'],
        ]);

        $imagePath = $request->file('template_image')->store('certificate-templates', 'public');

        $baseSlug = Str::slug($validated['name']) ?: 'template';
        $slug = $baseSlug;
        $counter = 1;

        while (Template::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        Template::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'category' => $validated['category'] ?? 'Umum',
            'image_path' => $imagePath,
            'is_active' => true,
        ]);

        return back()->with('success', 'Template sertifikat berhasil diupload dan tersedia untuk user.');
    }

    public function toggleTemplate(Template $template)
    {
        $template->update(['is_active' => !$template->is_active]);
        return back()->with('success', 'Status template berhasil diperbarui.');
    }

    public function destroyTemplate(Template $template)
    {
        if ($template->image_path && Storage::disk('public')->exists($template->image_path)) {
            Storage::disk('public')->delete($template->image_path);
        }

        $template->delete();
        return back()->with('success', 'Template berhasil dihapus.');
    }

    public function users()
    {
        $users = User::withCount('certificates')->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function resetQuota(User $user)
    {
        $user->update(['free_certificates_used' => 0]);
        return back()->with('success', "Kuota sertifikat gratis untuk {$user->name} berhasil di-reset.");
    }

    public function destroyCertificate(Certificate $certificate)
    {
        $certificate->delete();
        return back()->with('success', 'Data sertifikat berhasil dihapus.');
    }

    public function downloadPdf(Certificate $certificate)
    {
        $batch = $certificate->batch;
        $signatureImage = null;

        if ($batch && $batch->signature_path && Storage::disk('local')->exists($batch->signature_path)) {
            $fullPath = Storage::disk('local')->path($batch->signature_path);
            $mime = function_exists('mime_content_type')
                ? (mime_content_type($fullPath) ?: 'image/png')
                : 'image/png';

            $signatureImage = 'data:' . $mime . ';base64,' . base64_encode(
                Storage::disk('local')->get($batch->signature_path)
            );
        }

        $templateBackground = null;
        if ($batch && $batch->template) {
            $customTemplate = Template::query()
                ->where(function ($query) use ($batch) {
                    $query->where('slug', $batch->template);
                    if (is_numeric($batch->template)) {
                        $query->orWhere('id', (int) $batch->template);
                    }
                })
                ->first();

            if ($customTemplate && $customTemplate->image_path && Storage::disk('public')->exists($customTemplate->image_path)) {
                $tplFullPath = Storage::disk('public')->path($customTemplate->image_path);
                $tplMime = function_exists('mime_content_type')
                    ? (mime_content_type($tplFullPath) ?: 'image/png')
                    : 'image/png';

                $templateBackground = 'data:' . $tplMime . ';base64,' . base64_encode(
                    Storage::disk('public')->get($customTemplate->image_path)
                );
            }
        }

        $signerQrImage = null;
        if ($certificate->verification_code) {
            $url = route('certificates.signer', ['verification_code' => $certificate->verification_code]);
            $svg = QrCode::format('svg')
                ->size(110)
                ->margin(1)
                ->errorCorrection('M')
                ->generate($url);
            $signerQrImage = 'data:image/svg+xml;base64,' . base64_encode((string) $svg);
        }

        $filename = Str::slug($certificate->recipient_name) ?: 'peserta';

        return Pdf::loadView('certificates.certificate-pdf', [
            'participant' => [
                'name' => $certificate->recipient_name,
                'institution' => $certificate->institution,
                'certificate_number' => $certificate->certificate_number,
                'verification_code' => $certificate->verification_code,
            ],
            'certificateData' => [
                'organization_name' => $batch?->organization_name,
                'event_name' => $batch?->event_name,
                'event_date' => optional($batch?->event_date)->format('Y-m-d'),
                'description' => $batch?->description,
                'signer_name' => $batch?->signer_name,
                'signer_position' => $batch?->signer_position,
                'template' => $batch?->template ?? 'elegant-gold',
            ],
            'signatureImage' => $signatureImage,
            'signerQrImage' => $signerQrImage,
            'templateBackground' => $templateBackground,
        ])->setPaper('a4', 'landscape')
            ->download("sertifikat-{$filename}.pdf");
    }
}
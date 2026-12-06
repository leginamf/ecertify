<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Template;
use App\Support\CertificateNumberFormatter;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CmsController extends Controller
{
    private function applyBatchSearch($query, ?string $search): void
    {
        $q = trim((string) $search);
        if ($q === '') {
            return;
        }

        $query->where(function ($sub) use ($q) {
            $sub->where('event_name', 'like', "%{$q}%")
                ->orWhere('organization_name', 'like', "%{$q}%")
                ->orWhere('signer_name', 'like', "%{$q}%")
                ->orWhere('template', 'like', "%{$q}%")
                ->orWhereHas('user', function ($userQuery) use ($q) {
                    $userQuery->where('name', 'like', "%{$q}%");
                });
        });
    }

    public function dashboard(Request $request)
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'total_batches' => CertificateBatch::count(),
            'total_certificates' => Certificate::count(),
        ];

        $query = CertificateBatch::with('user')
            ->withCount('certificates')
            ->latest();

        $isSearching = $request->filled('search');
        if ($isSearching) {
            $this->applyBatchSearch($query, $request->search);
        }

        $recentBatches = $query
            ->take($isSearching ? 15 : 5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBatches'));
    }

    public function batches(Request $request)
    {
        $query = CertificateBatch::with('user')
            ->withCount('certificates')
            ->latest();

        if ($request->filled('search')) {
            $this->applyBatchSearch($query, $request->search);
        }

        $batches = $query->paginate(10)->withQueryString();

        return view('admin.batches.index', compact('batches'));
    }

    private function batchFormOptions(?CertificateBatch $batch = null): array
    {
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        $builtIn = [
            'elegant-gold' => 'Elegant Gold (Bawaan)',
            'modern-blue' => 'Modern Blue (Bawaan)',
            'academic-green' => 'Academic Green (Bawaan)',
            'classic-black' => 'Classic Black (Bawaan)',
        ];

        $templateOptions = [];
        foreach (Template::orderBy('name')->get(['slug', 'name', 'is_active']) as $tpl) {
            $status = $tpl->is_active ? 'Aktif' : 'Nonaktif';
            $templateOptions[$tpl->slug] = "{$tpl->name} ({$status})";
        }

        foreach ($builtIn as $slug => $label) {
            if (!isset($templateOptions[$slug])) {
                $templateOptions[$slug] = $label;
            }
        }

        if ($batch && $batch->template && !isset($templateOptions[$batch->template])) {
            $templateOptions[$batch->template] = $batch->template;
        }

        return compact('users', 'templateOptions');
    }

    public function createBatch()
    {
        return view('admin.batches.create', $this->batchFormOptions());
    }

    public function storeBatch(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'signer_name' => ['nullable', 'string', 'max:255'],
            'signer_position' => ['nullable', 'string', 'max:255'],
            'template' => ['required', 'string', 'max:120'],
            'participants' => ['nullable', 'array'],
            'participants.*.name' => ['nullable', 'string', 'max:255'],
            'participants.*.institution' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['participants'] ?? [] as $index => $row) {
            $name = trim((string) ($row['name'] ?? ''));
            $institution = trim((string) ($row['institution'] ?? ''));

            if ($name === '' && $institution !== '') {
                $rowNumber = (int) $index + 1;
                return back()->withInput()->withErrors([
                    'participants' => "Nama peserta ke-{$rowNumber} wajib diisi jika asal instansi diisi.",
                ]);
            }
        }

        DB::transaction(function () use ($validated): void {
            $batch = CertificateBatch::create([
                'user_id' => $validated['user_id'],
                'template' => $validated['template'],
                'organization_name' => $validated['organization_name'] ?? null,
                'event_name' => $validated['event_name'],
                'event_date' => $validated['event_date'] ?? null,
                'description' => $validated['description'] ?? null,
                'signer_name' => $validated['signer_name'] ?? null,
                'signer_position' => $validated['signer_position'] ?? null,
            ]);

            $seq = 1;
            foreach ($validated['participants'] ?? [] as $row) {
                $name = trim((string) ($row['name'] ?? ''));
                if ($name === '') {
                    continue;
                }

                Certificate::create([
                    'certificate_batch_id' => $batch->id,
                    'user_id' => $batch->user_id,
                    'certificate_number' => CertificateNumberFormatter::format(
                        $seq++,
                        $batch->id,
                        $batch->document_code,
                        $batch->organizer_code,
                        $batch->organization_name,
                        optional($batch->event_date)->format('Y-m-d')
                    ),
                    'verification_code' => strtoupper(Str::random(10)),
                    'recipient_name' => $name,
                    'institution' => trim((string) ($row['institution'] ?? '')) ?: null,
                ]);
            }
        });

        return redirect()
            ->route('admin.batches.index')
            ->with('success', 'Data kegiatan (batch) berhasil ditambahkan.');
    }

    public function showBatch(CertificateBatch $batch)
    {
        $batch->load([
            'user',
            'certificates' => fn ($query) => $query->latest(),
        ]);

        return view('admin.batches.show', compact('batch'));
    }

    public function editBatch(CertificateBatch $batch)
    {
        $batch->load(['user', 'certificates']);

        return view('admin.batches.edit', array_merge(
            ['batch' => $batch],
            $this->batchFormOptions($batch)
        ));
    }

    public function updateBatch(Request $request, CertificateBatch $batch)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'event_name' => ['required', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'signer_name' => ['nullable', 'string', 'max:255'],
            'signer_position' => ['nullable', 'string', 'max:255'],
            'template' => ['required', 'string', 'max:120'],
            'sync_participants' => ['nullable', 'boolean'],
            'participants' => ['nullable', 'array'],
            'participants.*.id' => ['nullable', 'integer'],
            'participants.*.name' => ['nullable', 'string', 'max:255'],
            'participants.*.institution' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($validated['participants'] ?? [] as $index => $row) {
            $name = trim((string) ($row['name'] ?? ''));
            $institution = trim((string) ($row['institution'] ?? ''));

            if ($name === '' && ($institution !== '' || !empty($row['id']))) {
                $rowNumber = (int) $index + 1;
                return back()->withInput()->withErrors([
                    'participants' => "Nama peserta ke-{$rowNumber} wajib diisi.",
                ]);
            }
        }

        DB::transaction(function () use ($validated, $batch, $request): void {
            $batch->update([
                'user_id' => $validated['user_id'],
                'template' => $validated['template'],
                'organization_name' => $validated['organization_name'] ?? null,
                'event_name' => $validated['event_name'],
                'event_date' => $validated['event_date'] ?? null,
                'description' => $validated['description'] ?? null,
                'signer_name' => $validated['signer_name'] ?? null,
                'signer_position' => $validated['signer_position'] ?? null,
            ]);

            if ($request->boolean('sync_participants')) {
                $keptIds = [];

                foreach ($validated['participants'] ?? [] as $row) {
                    $name = trim((string) ($row['name'] ?? ''));
                    if ($name === '') {
                        continue;
                    }

                    $institution = trim((string) ($row['institution'] ?? '')) ?: null;
                    $certId = !empty($row['id']) ? (int) $row['id'] : null;

                    if ($certId) {
                        $existing = $batch->certificates()->whereKey($certId)->first();
                        if ($existing) {
                            $existing->update([
                                'user_id' => $batch->user_id,
                                'recipient_name' => $name,
                                'institution' => $institution,
                            ]);
                            $keptIds[] = $existing->id;
                            continue;
                        }
                    }

                    $created = Certificate::create([
                        'certificate_batch_id' => $batch->id,
                        'user_id' => $batch->user_id,
                        'certificate_number' => CertificateNumberFormatter::format(
                            count($keptIds) + 1,
                            $batch->id,
                            $batch->document_code,
                            $batch->organizer_code,
                            $batch->organization_name,
                            optional($batch->event_date)->format('Y-m-d')
                        ),
                        'verification_code' => strtoupper(Str::random(10)),
                        'recipient_name' => $name,
                        'institution' => $institution,
                    ]);
                    $keptIds[] = $created->id;
                }

                $batch->certificates()
                    ->when(count($keptIds) > 0, fn ($q) => $q->whereNotIn('id', $keptIds))
                    ->delete();
            }
        });

        return redirect()
            ->route('admin.batches.index')
            ->with('success', 'Data kegiatan (batch) berhasil diperbarui.');
    }

    public function destroyBatch(CertificateBatch $batch)
    {
        $signaturePath = $batch->signature_path;
        $batchId = $batch->id;

        $batch->delete();

        if (
            $signaturePath &&
            Storage::disk('local')->exists($signaturePath) &&
            !CertificateBatch::where('id', '!=', $batchId)->where('signature_path', $signaturePath)->exists()
        ) {
            Storage::disk('local')->delete($signaturePath);
        }

        return redirect()
            ->route('admin.batches.index')
            ->with('success', 'Data kegiatan (batch) beserta sertifikat terkait berhasil dihapus.');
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

        $logoPaths = [];
        if ($batch && is_array($batch->organization_logos) && count($batch->organization_logos) > 0) {
            $logoPaths = $batch->organization_logos;
        } elseif ($batch && $batch->user) {
            $logoPaths = array_values(array_filter($batch->user->resolvedOrganizationLogos()));
        }

        $logoImages = [];
        foreach ($logoPaths as $logoPath) {
            $cleanPath = ltrim((string) $logoPath, '/');
            if ($cleanPath !== '' && Storage::disk('public')->exists($cleanPath)) {
                $logoFullPath = Storage::disk('public')->path($cleanPath);
                $logoMime = function_exists('mime_content_type')
                    ? (mime_content_type($logoFullPath) ?: 'image/png')
                    : 'image/png';
                $logoImages[] = 'data:' . $logoMime . ';base64,' . base64_encode(
                    Storage::disk('public')->get($cleanPath)
                );
            }
        }

        $filename = Str::slug($certificate->recipient_name) ?: 'peserta';

        $resolvedBatchData = $certificate->resolvedBatchData();

        return Pdf::loadView('certificates.certificate-pdf', [
            'participant' => [
                'name' => $certificate->recipient_name,
                'institution' => $certificate->institution,
                'certificate_number' => $certificate->certificate_number,
                'verification_code' => $certificate->verification_code,
            ],
            'certificateData' => $resolvedBatchData,
            'signatureImage' => $signatureImage,
            'signerQrImage' => $signerQrImage,
            'templateBackground' => $templateBackground,
            'logoImages' => $logoImages,
        ])->setPaper('a4', 'landscape')
            ->download("sertifikat-{$filename}.pdf");
    }
}
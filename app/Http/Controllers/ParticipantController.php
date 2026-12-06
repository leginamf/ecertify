<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Template;
use App\Models\User;
use App\Support\CertificateNumberFormatter;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ParticipantController extends Controller
{
    private function fileToDataUri(string $diskName, ?string $path): ?string
    {
        if (!$path) {
            return null;
        }

        /** @var FilesystemAdapter $disk */
        $disk = Storage::disk($diskName);

        if (!$disk->exists($path)) {
            return null;
        }

        $fullPath = $disk->path($path);
        $mimeType = function_exists('mime_content_type')
            ? (mime_content_type($fullPath) ?: 'image/png')
            : 'image/png';

        $content = $disk->get($path);

        return 'data:' . $mimeType . ';base64,' . base64_encode($content);
    }

    private function signerQrDataUri(?string $verificationCode): ?string
    {
        if (!$verificationCode) {
            return null;
        }

        $url = route('certificates.signer', ['verification_code' => $verificationCode]);

        $svg = QrCode::format('svg')
            ->size(110)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($url);

        return 'data:image/svg+xml;base64,' . base64_encode((string) $svg);
    }

    private function findActiveCustomTemplate(?string $templateKey): ?Template
    {
        if (!$templateKey) {
            return null;
        }

        return Template::query()
            ->where(function ($query) use ($templateKey) {
                $query->where('slug', $templateKey);
                if (is_numeric($templateKey)) {
                    $query->orWhere('id', (int) $templateKey);
                }
            })
            ->where('is_active', true)
            ->first();
    }

    private function templateBackgroundDataUri(?string $templateSlug): ?string
    {
        $customTemplate = $this->findActiveCustomTemplate($templateSlug);

        if (!$customTemplate || !$customTemplate->image_path) {
            return null;
        }

        return $this->fileToDataUri('public', $customTemplate->image_path);
    }

    private function signatureDataUri(?string $path): ?string
    {
        return $this->fileToDataUri('local', $path);
    }

    /**
     * Convert stored public logo paths into base64 data URIs for preview and PDF rendering.
     *
     * @param  array<int|string, string|null>  $paths
     * @return list<string>
     */
    private function logoDataUris(array $paths): array
    {
        $uris = [];

        foreach ($paths as $path) {
            if (empty($path)) {
                continue;
            }

            $uri = $this->fileToDataUri('public', ltrim((string) $path, '/'));
            if ($uri) {
                $uris[] = $uri;
            }
        }

        return $uris;
    }

    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peserta');

        $sheet->fromArray([
            ['No', 'Nama Peserta', 'Asal Instansi'],
            [1, 'Ahmad Fauzi', 'Politeknik Mardira Indonesia'],
            [2, 'Siti Rahma', 'Universitas Majalengka'],
        ]);

        $sheet->getStyle('A1:C1')->getFont()->setBold(true);

        foreach (['A', 'B', 'C'] as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(
            function () use ($writer) {
                $writer->save('php://output');
            },
            'Template_Peserta_Certify.xlsx'
        );
    }

    public function preview(Request $request)
    {
        $hasSavedParticipants = count(session('certificateParticipants', [])) > 0;
        $inputMode = $request->input(
            'input_mode',
            $request->hasFile('excel_file') ? 'excel' : ($request->has('manual_participants') ? 'manual' : 'excel')
        );

        $request->validate([
            'input_mode' => 'nullable|in:manual,excel',
            'manual_participants' => 'nullable|array',
            'manual_participants.*.name' => 'nullable|string|max:255',
            'manual_participants.*.institution' => 'nullable|string|max:255',
            'excel_file' => [
                $inputMode === 'excel' && !$hasSavedParticipants ? 'required' : 'nullable',
                'file',
                'mimes:xlsx,xls',
                'max:5120',
            ],
            'signature' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'organization_logos' => 'nullable|array',
            'organization_logos.*' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'selected_logo_slots' => 'nullable|array',
            'selected_logo_slots.*' => 'nullable|boolean',
            'organization_name' => 'nullable|string|max:255',
            'document_code' => 'nullable|string|max:30',
            'organizer_code' => 'nullable|string|max:40',
            'event_name' => 'nullable|string|max:255',
            'event_date' => 'nullable|date',
            'description' => 'nullable|string|max:2000',
            'signer_name' => 'nullable|string|max:255',
            'signer_position' => 'nullable|string|max:255',
            'quantity' => 'nullable|integer|min:1',
            'template' => [
                'required',
                'string',
                function ($attribute, mixed $value, \Closure $fail): void {
                    $builtIn = ['elegant-gold', 'modern-blue', 'academic-green', 'classic-black'];
                    $existsInDb = $this->findActiveCustomTemplate((string) $value) !== null;

                    if (!in_array($value, $builtIn, true) && !$existsInDb) {
                        $fail("Field {$attribute} tidak valid atau template tidak aktif.");
                    }
                },
            ],
        ]);

        $participants = session('certificateParticipants', []);

        if ($inputMode === 'manual') {
            $manualParticipants = [];
            foreach ($request->input('manual_participants', []) as $index => $row) {
                $name = trim((string) ($row['name'] ?? ''));
                $institution = trim((string) ($row['institution'] ?? ''));

                if ($name === '' && $institution !== '') {
                    $rowNumber = (int) $index + 1;
                    return back()->withInput()->withErrors([
                        'manual_participants' => "Nama Peserta {$rowNumber} wajib diisi.",
                    ]);
                }

                if ($name !== '') {
                    $manualParticipants[] = [
                        'name' => $name,
                        'institution' => $institution,
                    ];
                }
            }

            if (count($manualParticipants) === 0) {
                return back()->withInput()->withErrors([
                    'manual_participants' => 'Masukkan minimal 1 data peserta pada form Input Manual.',
                ]);
            }

            $participants = $manualParticipants;
        } elseif ($request->hasFile('excel_file')) {
            $file = $request->file('excel_file');
            $spreadsheet = IOFactory::load($file->getRealPath());
            $rows = $spreadsheet->getActiveSheet()->toArray();

            if (count($rows) < 2) {
                return back()->withInput()->withErrors([
                    'excel_file' => 'File Excel belum memiliki data peserta.',
                ]);
            }

            $headers = array_map(
                fn ($value) => strtolower(trim((string) $value)),
                $rows[0]
            );

            $nameIndex = array_search('nama peserta', $headers, true);
            $institutionIndex = array_search('asal instansi', $headers, true);

            if ($nameIndex === false || $institutionIndex === false) {
                return back()->withInput()->withErrors([
                    'excel_file' => 'Format kolom Excel tidak sesuai template Certify.',
                ]);
            }

            $participants = [];

            foreach (array_slice($rows, 1) as $row) {
                $name = trim((string) ($row[$nameIndex] ?? ''));

                if ($name !== '') {
                    $participants[] = [
                        'name' => $name,
                        'institution' => trim((string) ($row[$institutionIndex] ?? '')),
                    ];
                }
            }

            if (count($participants) === 0) {
                return back()->withInput()->withErrors([
                    'excel_file' => 'Tidak ditemukan nama peserta dalam file Excel.',
                ]);
            }
        }

        $newCount = count($participants);

        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $freeToUse = 0;
        $paidToUse = 0;

        if ($currentUser && ($currentUser->role ?? 'user') !== 'admin') {
            $freeLimit = (int) ($currentUser->free_quota_limit ?? 5);
            $freeUsed = min((int) ($currentUser->free_certificates_used ?? 0), $freeLimit);
            $freeRemaining = max(0, $freeLimit - $freeUsed);
            $paidRemaining = (int) ($currentUser->paid_quota ?? 0);

            $freeToUse = min($newCount, $freeRemaining);
            $paidToUse = $newCount - $freeToUse;

            if ($paidToUse > $paidRemaining) {
                $kurang = $paidToUse - $paidRemaining;
                $biaya = number_format($kurang * 2000, 0, ',', '.');

                return redirect()
                    ->route('user.subscription.index')
                    ->withErrors([
                        'quota' => "Kuota sertifikat tidak mencukupi (kurang {$kurang} kuota / Rp{$biaya}). Silakan beli kuota tambahan Rp2.000 per sertifikat.",
                    ]);
            }
        }

        $certificateData = $request->only([
            'organization_name',
            'document_code',
            'organizer_code',
            'event_name',
            'event_date',
            'description',
            'signer_name',
            'signer_position',
            'quantity',
            'template',
        ]);
        $certificateData['document_code'] = CertificateNumberFormatter::sanitizeDocumentCode($certificateData['document_code'] ?? null);
        $certificateData['organizer_code'] = CertificateNumberFormatter::resolveOrganizerCode(
            $certificateData['organizer_code'] ?? null,
            $certificateData['organization_name'] ?? null
        );
        $certificateData['input_mode'] = $inputMode;
        if (empty($certificateData['quantity'])) {
            $certificateData['quantity'] = count($participants);
        }

        if ($request->hasFile('signature')) {
            $previousSignature = session('certificateSignature');
            if ($previousSignature) {
                Storage::disk('local')->delete($previousSignature);
            }

            $certificateData['signature'] = $request->file('signature')
                ->store('certificate-signatures', 'local');
        } else {
            $certificateData['signature'] = session('certificateSignature');
        }

        $userLogoSlots = $currentUser
            ? $currentUser->resolvedOrganizationLogos()
            : [1 => null, 2 => null, 3 => null, 4 => null];
        $sessionLogoSlots = session('certificateData.logo_slots', []);
        $resolvedSlots = [];
        $hasSlotSelection = $request->has('logo_slots_submitted');
        $selectedSlotFlags = $request->input('selected_logo_slots', []);
        $activeLogoPaths = [];
        $selectedSlotNumbers = [];

        $existingOfficialLogo = $sessionLogoSlots[1] ?? $userLogoSlots[1] ?? null;
        if ($hasSlotSelection && empty($existingOfficialLogo) && !$request->hasFile('organization_logos.1')) {
            return back()->withInput()->withErrors([
                'organization_logos.1' => 'Logo Instansi Resmi wajib diisi (unggah pada form ini atau di Pengaturan & Instansi).',
            ]);
        }

        for ($slot = 1; $slot <= 4; $slot++) {
            $existingPath = $sessionLogoSlots[$slot] ?? $userLogoSlots[$slot] ?? null;
            $uploadedLogo = $request->file("organization_logos.{$slot}");

            if ($uploadedLogo) {
                $existingPath = $uploadedLogo->store('organization-logos', 'public');
                if ($currentUser && empty($userLogoSlots[$slot])) {
                    $userLogoSlots[$slot] = $existingPath;
                }
            }

            $resolvedSlots[$slot] = $existingPath;

            $isSelected = $slot === 1
                ? true
                : ($hasSlotSelection
                    ? (!empty($selectedSlotFlags[$slot]) || $uploadedLogo !== null)
                    : !empty($existingPath));

            if ($isSelected && !empty($existingPath)) {
                $activeLogoPaths[] = $existingPath;
                $selectedSlotNumbers[] = $slot;
            }
        }

        if ($currentUser) {
            $currentUser->update([
                'organization_logos' => $userLogoSlots,
                'organization_logo_path' => collect($userLogoSlots)->first(fn ($p) => !empty($p)),
            ]);
        }

        $certificateData['logo_slots'] = $resolvedSlots;
        $certificateData['selected_logo_slots'] = $selectedSlotNumbers;
        $certificateData['organization_logos'] = $activeLogoPaths;

        // SIMPAN KE DATABASE AGAR MUNCUL DI CMS
        $createdBatchId = null;
        DB::transaction(function () use ($certificateData, &$participants, $currentUser, $freeToUse, $paidToUse, &$createdBatchId): void {
            $userId = $currentUser?->id;

            $batch = CertificateBatch::create([
                'user_id' => $userId,
                'template' => $certificateData['template'],
                'document_code' => $certificateData['document_code'],
                'organizer_code' => $certificateData['organizer_code'],
                'organization_name' => $certificateData['organization_name'] ?? null,
                'event_name' => $certificateData['event_name'] ?? null,
                'event_date' => $certificateData['event_date'] ?? null,
                'description' => $certificateData['description'] ?? null,
                'signer_name' => $certificateData['signer_name'] ?? null,
                'signer_position' => $certificateData['signer_position'] ?? null,
                'signature_path' => $certificateData['signature'] ?? null,
                'organization_logos' => $certificateData['organization_logos'] ?? [],
            ]);
            $createdBatchId = $batch->id;

            foreach ($participants as $i => $participant) {
                $certificateNumber = CertificateNumberFormatter::format(
                    $i + 1,
                    $batch->id,
                    $certificateData['document_code'] ?? null,
                    $certificateData['organizer_code'] ?? null,
                    $certificateData['organization_name'] ?? null,
                    $certificateData['event_date'] ?? null
                );

                $cert = Certificate::create([
                    'certificate_batch_id' => $batch->id,
                    'user_id' => $userId,
                    'certificate_number' => $certificateNumber,
                    'verification_code' => strtoupper(Str::random(10)),
                    'recipient_name' => $participant['name'],
                    'institution' => $participant['institution'] ?? null,
                ]);

                $participants[$i]['certificate_id'] = $cert->id;
                $participants[$i]['certificate_number'] = $cert->certificate_number;
                $participants[$i]['verification_code'] = $cert->verification_code;
                $participants[$i]['signer_qr_image'] = $this->signerQrDataUri($cert->verification_code);
                $participants[$i]['overrides'] = [];
            }

            if ($currentUser) {
                if (($currentUser->role ?? 'user') === 'admin') {
                    User::query()
                        ->whereKey($currentUser->id)
                        ->increment('free_certificates_used', count($participants));
                } else {
                    if ($freeToUse > 0) {
                        User::query()
                            ->whereKey($currentUser->id)
                            ->increment('free_certificates_used', $freeToUse);
                    }
                    if ($paidToUse > 0) {
                        User::query()
                            ->whereKey($currentUser->id)
                            ->decrement('paid_quota', $paidToUse);
                    }
                }
            }
        });

        $certificateData['batch_id'] = $createdBatchId;

        session([
            'certificateParticipants' => $participants,
            'certificateData' => $certificateData,
            'certificateSignature' => $certificateData['signature'],
        ]);

        return $this->renderPreviewView($participants, $certificateData);
    }

    private function renderPreviewView(array $participants, array $certificateData)
    {
        $signatureImage = $this->signatureDataUri($certificateData['signature'] ?? null);
        $signerQrImage = $participants[0]['signer_qr_image'] ?? null;
        $templateBackground = $this->templateBackgroundDataUri($certificateData['template'] ?? null);
        $logoImages = $this->logoDataUris($certificateData['organization_logos'] ?? []);

        return view('certificates.participants-preview', [
            'participants' => $participants,
            'certificateData' => $certificateData,
            'signatureImage' => $signatureImage,
            'signerQrImage' => $signerQrImage,
            'templateBackground' => $templateBackground,
            'logoImages' => $logoImages,
        ]);
    }

    public function showPreview()
    {
        $participants = session('certificateParticipants', []);
        $certificateData = session('certificateData');

        if (count($participants) === 0 || !$certificateData) {
            return redirect()->route('home');
        }

        return $this->renderPreviewView($participants, $certificateData);
    }

    public function updatePreviewCertificate(Request $request, int $index)
    {
        $participants = session('certificateParticipants', []);
        abort_unless(isset($participants[$index]), 404);

        $certificateData = session('certificateData');
        abort_unless($certificateData, 404);

        $validated = $request->validate([
            'apply_to_all' => ['nullable', 'boolean'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'certificate_number' => ['required', 'string', 'max:120'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'event_name' => ['nullable', 'string', 'max:255'],
            'event_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string', 'max:2000'],
            'signer_name' => ['nullable', 'string', 'max:255'],
            'signer_position' => ['nullable', 'string', 'max:255'],
        ]);

        $applyToAll = $request->boolean('apply_to_all');
        $sharedFields = [
            'organization_name',
            'event_name',
            'event_date',
            'description',
            'signer_name',
            'signer_position',
        ];

        $currentParticipant = $participants[$index];
        $currentEffective = array_merge($certificateData, $currentParticipant['overrides'] ?? []);
        $institutionChanged = trim((string) ($validated['institution'] ?? '')) !== trim((string) ($currentParticipant['institution'] ?? ''));

        $editedNumber = trim((string) $validated['certificate_number']);
        $originalNumber = trim((string) ($currentParticipant['certificate_number'] ?? ''));
        $numberChanged = $editedNumber !== $originalNumber;

        /** @var User|null $currentUser */
        $currentUser = Auth::user();
        $targetCertId = $currentParticipant['certificate_id'] ?? null;

        if ($targetCertId) {
            $targetCert = Certificate::query()->findOrFail($targetCertId);
            if ($currentUser && ($currentUser->role ?? 'user') !== 'admin' && (int) $targetCert->user_id !== (int) $currentUser->id) {
                abort(403);
            }
        }

        $newNumberSuffix = null;
        if ($applyToAll && $numberChanged && str_contains($editedNumber, '/')) {
            $slashPos = strpos($editedNumber, '/');
            $newNumberSuffix = substr($editedNumber, $slashPos + 1);
        }

        try {
            DB::transaction(function () use (
                $applyToAll,
                $validated,
                $sharedFields,
                &$participants,
                &$certificateData,
                $index,
                $institutionChanged,
                $editedNumber,
                $numberChanged,
                $newNumberSuffix
            ): void {
                if (!$applyToAll) {
                    $certId = $participants[$index]['certificate_id'] ?? null;

                    if ($certId && Certificate::where('certificate_number', $editedNumber)->where('id', '!=', $certId)->exists()) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'certificate_number' => "Nomor sertifikat \"{$editedNumber}\" sudah digunakan oleh sertifikat lain.",
                        ]);
                    }

                    $overrides = [];
                    foreach ($sharedFields as $field) {
                        $val = $validated[$field] ?? null;
                        $batchVal = $certificateData[$field] ?? null;
                        if ((string) ($val ?? '') !== (string) ($batchVal ?? '')) {
                            $overrides[$field] = $val;
                        }
                    }

                    if ($certId) {
                        Certificate::query()->whereKey($certId)->update([
                            'recipient_name' => trim((string) $validated['recipient_name']),
                            'institution' => trim((string) ($validated['institution'] ?? '')) ?: null,
                            'certificate_number' => $editedNumber,
                            'custom_data' => count($overrides) > 0 ? $overrides : null,
                        ]);
                    }

                    $participants[$index]['name'] = trim((string) $validated['recipient_name']);
                    $participants[$index]['institution'] = trim((string) ($validated['institution'] ?? ''));
                    $participants[$index]['certificate_number'] = $editedNumber;
                    $participants[$index]['overrides'] = $overrides;

                    return;
                }

                // Apply to all certificates in batch
                $batchId = $certificateData['batch_id'] ?? null;
                if (!$batchId && !empty($participants[$index]['certificate_id'])) {
                    $batchId = Certificate::query()->whereKey($participants[$index]['certificate_id'])->value('certificate_batch_id');
                }

                if ($batchId) {
                    CertificateBatch::query()->whereKey($batchId)->update([
                        'organization_name' => $validated['organization_name'] ?? null,
                        'event_name' => $validated['event_name'] ?? null,
                        'event_date' => $validated['event_date'] ?? null,
                        'description' => $validated['description'] ?? null,
                        'signer_name' => $validated['signer_name'] ?? null,
                        'signer_position' => $validated['signer_position'] ?? null,
                    ]);
                }

                foreach ($sharedFields as $field) {
                    $certificateData[$field] = $validated[$field] ?? null;
                }

                $plannedNumbers = [];
                foreach ($participants as $i => $item) {
                    $candidateNumber = $item['certificate_number'] ?? '';
                    if ($i === $index) {
                        $candidateNumber = $editedNumber;
                    } elseif ($newNumberSuffix !== null) {
                        $oldNum = (string) ($item['certificate_number'] ?? '');
                        $prefix = str_contains($oldNum, '/')
                            ? substr($oldNum, 0, strpos($oldNum, '/'))
                            : str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT);
                        $candidateNumber = $prefix . '/' . $newNumberSuffix;
                    }

                    if (in_array($candidateNumber, $plannedNumbers, true)) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'certificate_number' => "Nomor sertifikat \"{$candidateNumber}\" bentrok di dalam batch. Pastikan nomor urut tetap unik.",
                        ]);
                    }

                    $itemCertId = $item['certificate_id'] ?? null;
                    if ($candidateNumber !== '' && Certificate::where('certificate_number', $candidateNumber)->when($itemCertId, fn ($q) => $q->where('id', '!=', $itemCertId))->exists()) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'certificate_number' => "Nomor sertifikat \"{$candidateNumber}\" sudah digunakan oleh sertifikat lain di database.",
                        ]);
                    }

                    $plannedNumbers[$i] = $candidateNumber;
                }

                foreach ($participants as $i => $item) {
                    $updatedName = $i === $index
                        ? trim((string) $validated['recipient_name'])
                        : ($item['name'] ?? '');
                    $updatedInstitution = ($i === $index || $institutionChanged)
                        ? trim((string) ($validated['institution'] ?? ''))
                        : ($item['institution'] ?? '');
                    $updatedNumber = $plannedNumbers[$i] ?? ($item['certificate_number'] ?? '');

                    if (!empty($item['certificate_id'])) {
                        Certificate::query()->whereKey($item['certificate_id'])->update([
                            'recipient_name' => $updatedName,
                            'institution' => $updatedInstitution !== '' ? $updatedInstitution : null,
                            'certificate_number' => $updatedNumber,
                            'custom_data' => null,
                        ]);
                    }

                    $participants[$i]['name'] = $updatedName;
                    $participants[$i]['institution'] = $updatedInstitution;
                    $participants[$i]['certificate_number'] = $updatedNumber;
                    $participants[$i]['overrides'] = [];
                }
            });
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()
                ->route('participants.preview.show')
                ->withErrors($e->errors())
                ->withInput()
                ->with('editingIndex', $index);
        }

        session([
            'certificateParticipants' => $participants,
            'certificateData' => $certificateData,
        ]);

        $scopeMessage = $applyToAll
            ? 'Perubahan berhasil diterapkan ke seluruh sertifikat pada batch ini.'
            : "Perubahan hanya diterapkan pada sertifikat milik {$participants[$index]['name']}.";

        return redirect()
            ->route('participants.preview.show')
            ->with('status', $scopeMessage);
    }

    public function downloadCertificate(int $index)
    {
        $participants = session('certificateParticipants', []);
        abort_unless(isset($participants[$index]), 404);

        $certificateData = session('certificateData');
        abort_unless($certificateData, 404);

        $effectiveCertificateData = array_merge(
            $certificateData,
            is_array($participants[$index]['overrides'] ?? null) ? $participants[$index]['overrides'] : []
        );

        if (!empty($participants[$index]['certificate_id'])) {
            Certificate::query()
                ->whereKey($participants[$index]['certificate_id'])
                ->increment('download_count');
        }

        $signatureImage = $this->signatureDataUri(
            $effectiveCertificateData['signature'] ?? null
        );

        $signerQrImage = $this->signerQrDataUri(
            $participants[$index]['verification_code'] ?? null
        );

        $templateBackground = $this->templateBackgroundDataUri(
            $effectiveCertificateData['template'] ?? null
        );

        $logoImages = $this->logoDataUris(
            $effectiveCertificateData['organization_logos'] ?? []
        );

        $filename = Str::slug($participants[$index]['name']) ?: 'peserta';

        return Pdf::loadView('certificates.certificate-pdf', [
            'participant' => $participants[$index],
            'certificateData' => $effectiveCertificateData,
            'signatureImage' => $signatureImage,
            'signerQrImage' => $signerQrImage,
            'templateBackground' => $templateBackground,
            'logoImages' => $logoImages,
        ])->setPaper('a4', 'landscape')
            ->download("sertifikat-{$filename}.pdf");
    }
}
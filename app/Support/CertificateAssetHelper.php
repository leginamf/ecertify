<?php

namespace App\Support;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Template;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfWrapper;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateAssetHelper
{
    public static function fileToDataUri(string $diskName, ?string $path): ?string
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

    public static function signerQrDataUri(?string $verificationCode): ?string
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

    public static function findCustomTemplate(?string $templateKey, bool $onlyActive = true): ?Template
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
            ->when($onlyActive, fn ($query) => $query->where('is_active', true))
            ->first();
    }

    public static function templateBackgroundDataUri(?string $templateKey, bool $onlyActive = true): ?string
    {
        $customTemplate = self::findCustomTemplate($templateKey, $onlyActive);

        if (!$customTemplate || !$customTemplate->image_path) {
            return null;
        }

        return self::fileToDataUri('public', $customTemplate->image_path);
    }

    public static function signatureDataUri(?string $path): ?string
    {
        return self::fileToDataUri('local', $path);
    }

    /**
     * @param  array<int|string, string|null>  $paths
     * @return list<string>
     */
    public static function logoDataUris(array $paths): array
    {
        $uris = [];

        foreach ($paths as $path) {
            if (empty($path)) {
                continue;
            }

            $uri = self::fileToDataUri('public', ltrim((string) $path, '/'));
            if ($uri) {
                $uris[] = $uri;
            }
        }

        return $uris;
    }

    /**
     * @return list<string>
     */
    public static function resolveBatchLogoPaths(?CertificateBatch $batch): array
    {
        if ($batch && is_array($batch->organization_logos) && count($batch->organization_logos) > 0) {
            return array_values(array_filter($batch->organization_logos));
        }

        if ($batch && $batch->user) {
            return array_values(array_filter($batch->user->resolvedOrganizationLogos()));
        }

        return [];
    }

    public static function buildPdfForCertificate(Certificate $certificate): DomPdfWrapper
    {
        $certificate->loadMissing(['batch.user']);
        $batch = $certificate->batch;

        $resolvedBatchData = $certificate->resolvedBatchData();
        $signatureImage = self::signatureDataUri($batch?->signature_path);
        $signerQrImage = self::signerQrDataUri($certificate->verification_code);
        $templateBackground = self::templateBackgroundDataUri($resolvedBatchData['template'] ?? null, false);
        $logoImages = self::logoDataUris(self::resolveBatchLogoPaths($batch));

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
        ])->setPaper('a4', 'landscape');
    }
}

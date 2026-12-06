<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class CertificateNumberFormatter
{
    private const ROMAN_MONTHS = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    public static function sanitizeDocumentCode(?string $documentCode): string
    {
        $clean = strtoupper(trim((string) $documentCode));
        $clean = preg_replace('/[^A-Z0-9-]+/', '-', $clean) ?? '';
        $clean = trim($clean, '-');

        return $clean !== '' ? substr($clean, 0, 20) : 'SERT';
    }

    public static function resolveOrganizerCode(?string $organizerCode, ?string $organizationName): string
    {
        $explicit = strtoupper(trim((string) $organizerCode));
        $explicit = preg_replace('/[^A-Z0-9-]+/', '-', $explicit) ?? '';
        $explicit = trim($explicit, '-');

        if ($explicit !== '') {
            return substr($explicit, 0, 24);
        }

        $org = trim((string) $organizationName);
        if ($org === '') {
            return 'CERTIFY';
        }

        $words = preg_split('/\s+/', strtoupper($org)) ?: [];
        $words = array_values(array_filter(array_map(
            fn ($w) => preg_replace('/[^A-Z0-9]/', '', $w) ?? '',
            $words
        )));

        if (count($words) === 0) {
            return 'CERTIFY';
        }

        $joined = implode('-', $words);
        if (strlen($joined) <= 14) {
            return $joined;
        }

        $initials = implode('', array_map(fn ($w) => $w[0], $words));

        return substr($initials !== '' ? $initials : $words[0], 0, 14);
    }

    public static function format(
        int $sequence,
        int $batchId,
        ?string $documentCode = null,
        ?string $organizerCode = null,
        ?string $organizationName = null,
        ?string $eventDate = null
    ): string {
        $seqStr = str_pad((string) max(1, $sequence), 3, '0', STR_PAD_LEFT);
        $docCode = self::sanitizeDocumentCode($documentCode);
        $orgCode = self::resolveOrganizerCode($organizerCode, $organizationName);
        $batchCode = 'B' . max(1, $batchId);

        try {
            $date = $eventDate ? Carbon::parse($eventDate) : now();
        } catch (\Throwable) {
            $date = now();
        }

        $romanMonth = self::ROMAN_MONTHS[(int) $date->format('n')] ?? 'I';
        $year = $date->format('Y');

        return "{$seqStr}/{$docCode}/{$orgCode}-{$batchCode}/{$romanMonth}/{$year}";
    }
}

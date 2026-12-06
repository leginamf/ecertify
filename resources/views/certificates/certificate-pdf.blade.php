@php
    $pdfLogos = array_values(array_filter($logoImages ?? []));
    $hasLogos = count($pdfLogos) > 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page { size: a4 landscape; margin: 22px; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #243650;
        }
        .certificate {
            width: 100%;
            height: 540px;
            padding: 14px;
            background: #f5f0e5;
        }
        .certificate-inner {
            display: table;
            width: 100%;
            height: 100%;
            padding: 10px;
            border: 1px solid #b99252;
            background: #fffdf8;
        }
        .certificate-content {
            display: table-cell;
            padding: 18px 20px;
            border: 1px solid #e2d4b8;
            text-align: center;
            vertical-align: middle;
        }
        .certificate-layout {
            position: relative;
            display: block;
            padding: 14px 32px;
            text-align: center;
        }
        .certificate-corner {
            position: absolute;
            width: 24px;
            height: 24px;
            border-color: #b99252;
            border-style: solid;
        }
        .certificate-corner--top-left { top: 0; left: 0; border-width: 1px 0 0 1px; }
        .certificate-corner--top-right { top: 0; right: 0; border-width: 1px 1px 0 0; }
        .certificate-corner--bottom-left { bottom: 0; left: 0; border-width: 0 0 1px 1px; }
        .certificate-corner--bottom-right { right: 0; bottom: 0; border-width: 0 1px 1px 0; }
        .certificate-logos {
            width: 100%;
            margin: 0 auto 8px;
            text-align: center;
            line-height: 1;
        }
        .certificate-logo-item {
            display: inline-block;
            margin: 0 7px;
            vertical-align: middle;
        }
        .certificate-logo-item img {
            max-height: 38px;
            max-width: 90px;
            width: auto;
            height: auto;
            vertical-align: middle;
        }
        .certificate-brand { margin: 0 0 12px; color: #64748b; font-size: 10px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; text-align: center; }
        .certificate-brand-mark { display: inline-block; margin-right: 7px; color: #9a7437; font-family: DejaVu Serif, serif; }
        .certificate-eyebrow { margin: 0; color: #9a7437; font-size: 10px; font-weight: bold; letter-spacing: 4px; }
        .certificate-number { margin: 4px 0 4px; color: #64748b; font-size: 9.5px; font-weight: bold; letter-spacing: 0.8px; }
        .certificate-title { margin: 8px 0; color: #243650; font-family: DejaVu Serif, serif; font-size: 28px; font-weight: normal; }
        .certificate-presented { margin: 6px 0; color: #68758a; font-size: 11px; }
        .participant-name { margin: 6px 0; color: #1d2d46; font-family: DejaVu Serif, serif; font-size: 26px; font-weight: bold; }
        .certificate-divider { margin: 8px 0; color: #b99252; }
        .certificate-divider::before, .certificate-divider::after { display: inline-block; width: 45px; border-top: 1px solid #d7c49c; content: ""; vertical-align: middle; }
        .certificate-divider span { display: inline-block; width: 6px; height: 6px; margin: 0 8px; transform: rotate(45deg); background: #b99252; vertical-align: middle; }
        .participant-institution { margin: 4px 0; color: #718096; font-size: 10px; }
        .event-description { max-width: 560px; margin: 6px auto; color: #59677c; font-size: 11px; line-height: 1.45; }

        .certificate-footer { display: table; width: 100%; table-layout: fixed; margin-top: 14px; }
        .certificate-date { display: table-cell; width: 38%; text-align: left; vertical-align: bottom; }
        .certificate-signature { display: table-cell; width: 50%; text-align: center; vertical-align: bottom; }
        .certificate-qr-area { display: table-cell; width: 50%; text-align: center; vertical-align: bottom; }
        .signature-top, .qr-top { width: 100%; text-align: center; }
        .signature-top-inner, .qr-top-inner { width: 100%; text-align: center; }
        .footer-label, .footer-value { display: block; }
        .footer-label { color: #8993a2; font-size: 8.5px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .footer-value { margin-top: 4px; color: #46556c; font-size: 12px; font-weight: bold; }

        .qr-wrapper { display: inline-block; width: auto; margin: 0 auto 6px; text-align: center; }
        .qr-scan-text { display: inline-block; margin-right: 4px; color: #334155; font-size: 8px; font-weight: bold; letter-spacing: 1.5px; vertical-align: middle; }
        .signer-qr { display: inline-block; width: 68px; height: 68px; vertical-align: middle; }
        .signature { display: inline-block; max-width: 190px; max-height: 60px; width: auto; height: auto; margin: 4px auto 6px; }
        .signature-placeholder { height: 56px; margin-bottom: 6px; }
        .signature-line { display: block; width: 220px; margin: 0 auto; border-top: 1px solid #aeb8c6; }
        .signer-name { display: block; width: 220px; margin: 5px auto 0; color: #34445c; font-size: 13px; font-weight: bold; text-align: center; }
        .signer-position { display: block; width: 220px; margin: 2px auto 0; color: #7a8798; font-size: 11px; text-align: center; }

        .certificate--modern-blue { background: #eef5fb; }
        .certificate--modern-blue .certificate-inner { border-color: #477eaa; background: #f9fcff; }
        .certificate--modern-blue .certificate-content { border-color: #c3d7e8; }
        .certificate--modern-blue .certificate-corner { border-color: #477eaa; }
        .certificate--modern-blue .certificate-brand-mark, .certificate--modern-blue .certificate-eyebrow, .certificate--modern-blue .certificate-divider { color: #477eaa; }
        .certificate--modern-blue .certificate-title, .certificate--modern-blue .participant-name { color: #203c5a; }
        .certificate--academic-green { background: #eef5ef; }
        .certificate--academic-green .certificate-inner { border-color: #538168; background: #fbfdfb; }
        .certificate--academic-green .certificate-content { border-color: #c5d8ca; }
        .certificate--academic-green .certificate-corner { border-color: #538168; }
        .certificate--academic-green .certificate-brand-mark, .certificate--academic-green .certificate-eyebrow, .certificate--academic-green .certificate-divider { color: #47775b; }
        .certificate--academic-green .certificate-title, .certificate--academic-green .participant-name { color: #244b36; }
        .certificate--classic-black { background: #eef0f3; }
        .certificate--classic-black .certificate-inner { border-color: #5b6573; background: #fff; }
        .certificate--classic-black .certificate-content { border-color: #d4d8de; }
        .certificate--classic-black .certificate-corner { border-color: #5b6573; }
        .certificate--classic-black .certificate-brand-mark, .certificate--classic-black .certificate-eyebrow, .certificate--classic-black .certificate-divider { color: #4a5564; }
        .certificate--classic-black .certificate-title, .certificate--classic-black .participant-name { color: #202a38; }

        @if (!empty($templateBackground))
        @page { size: a4 landscape; margin: 0; }
        body {
            margin: 0;
            padding: 0;
            position: relative;
        }
        .certificate-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: -1;
        }
        .certificate--custom {
            position: relative;
            width: 297mm;
            height: 208mm;
            padding: 0;
            background: transparent;
        }
        .certificate--custom .certificate-inner,
        .certificate--custom .certificate-content,
        .certificate--custom .certificate-layout {
            display: block;
            position: relative;
            width: 297mm;
            height: 208mm;
            padding: 0;
            border: none;
            background: transparent;
        }
        .certificate--custom .certificate-corner,
        .certificate--custom .certificate-divider,
        .certificate--custom .signature-line {
            display: none;
        }
        .certificate--custom .certificate-header-top {
            position: absolute;
            top: {{ $hasLogos ? '7mm' : '15mm' }};
            left: 38mm;
            width: 221mm;
            text-align: center;
        }
        .certificate--custom .certificate-logos {
            position: static;
            width: 100%;
            margin: 0 0 2mm;
            padding: 0;
            text-align: center;
            line-height: 1;
        }
        .certificate--custom .certificate-logo-item {
            display: inline-block;
            margin: 0 3.5mm;
            vertical-align: middle;
            text-align: center;
        }
        .certificate--custom .certificate-logo-item img {
            max-height: 12mm;
            max-width: 30mm;
            width: auto;
            height: auto;
            vertical-align: middle;
        }
        .certificate--custom .certificate-brand {
            position: static;
            width: 100%;
            margin: 0 0 2.2mm;
            text-align: center;
            font-size: 12px;
            letter-spacing: 2px;
        }
        .certificate--custom .certificate-brand-mark {
            font-size: 13px;
        }
        .certificate--custom .certificate-eyebrow {
            position: static;
            width: 100%;
            margin: 0 0 1.2mm;
            text-align: center;
            font-size: 13px;
            letter-spacing: 3.5px;
        }
        .certificate--custom .certificate-number {
            position: static;
            width: 100%;
            margin: 0 0 2mm;
            text-align: center;
            font-size: 10.5px;
            font-weight: bold;
            letter-spacing: 1px;
            color: #64748b;
        }
        .certificate--custom .certificate-title {
            position: static;
            width: 100%;
            margin: 0;
            text-align: center;
            font-size: 30px;
            line-height: 1.15;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .certificate--custom .certificate-name-zone {
            position: static;
        }
        .certificate--custom .certificate-presented {
            position: absolute;
            top: 66mm;
            left: 48mm;
            width: 201mm;
            margin: 0;
            text-align: center;
            font-size: 14px;
        }
        .certificate--custom .participant-name {
            position: absolute;
            top: 97mm;
            left: 38mm;
            width: 221mm;
            margin: 0;
            text-align: center;
            font-size: 38px;
            line-height: 1.1;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .certificate--custom .certificate-details {
            position: absolute;
            top: 117mm;
            left: 52mm;
            width: 193mm;
            text-align: center;
        }
        .certificate--custom .participant-institution {
            margin: 0 0 3px;
            font-size: 13.5px;
            font-weight: bold;
            color: #334155;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .certificate--custom .event-description {
            width: 100%;
            max-width: 193mm;
            margin: 0 auto;
            font-size: 12px;
            line-height: 1.38;
            color: #475569;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }
        .certificate--custom .certificate-footer {
            position: static;
            display: block;
            margin: 0;
        }
        .certificate--custom .certificate-signature {
            position: absolute;
            top: 135mm;
            left: 40mm;
            width: 86mm;
            display: block;
            text-align: center;
        }
        .certificate--custom .signature-top {
            display: table;
            height: 30mm;
            width: 86mm;
            table-layout: fixed;
        }
        .certificate--custom .signature-top-inner {
            display: table-cell;
            width: 86mm;
            height: 30mm;
            text-align: center;
            vertical-align: bottom;
            padding-bottom: 1.5mm;
        }
        .certificate--custom .signature-date {
            margin: 0 0 3px;
            font-size: 13.5px;
        }
        .certificate--custom .signature {
            max-width: 72mm;
            max-height: 20mm;
            width: auto;
            height: auto;
            margin: 0 auto;
            display: inline-block;
        }
        .certificate--custom .signature-placeholder {
            height: 18mm;
            margin: 0;
        }
        .certificate--custom .signer-meta {
            position: absolute;
            top: 35.5mm;
            left: 0;
            width: 86mm;
            text-align: center;
        }
        .certificate--custom .signer-name {
            width: 86mm;
            margin: 0;
            text-align: center;
            font-size: 16px;
            line-height: 1.2;
        }
        .certificate--custom .signer-position {
            width: 86mm;
            margin: 3px 0 0;
            text-align: center;
            font-size: 13.5px;
            line-height: 1.2;
        }
        .certificate--custom .certificate-qr-area {
            position: absolute;
            top: 135mm;
            left: 171mm;
            width: 86mm;
            display: block;
            text-align: center;
        }
        .certificate--custom .qr-top {
            display: table;
            height: 30mm;
            width: 86mm;
            table-layout: fixed;
        }
        .certificate--custom .qr-top-inner {
            display: table-cell;
            width: 86mm;
            height: 30mm;
            text-align: center;
            vertical-align: bottom;
            padding-bottom: 1.5mm;
        }
        .certificate--custom .qr-wrapper {
            display: inline-block;
            width: auto;
            margin: 0 auto;
            text-align: center;
        }
        .certificate--custom .signer-qr {
            width: 66px;
            height: 66px;
        }
        .certificate--custom .qr-caption {
            position: absolute;
            top: 35.5mm;
            left: 0;
            width: 86mm;
            text-align: center;
            font-size: 10.5px;
        }
        @endif
    </style>
</head>
<body>
    @if (!empty($templateBackground))
        <img class="certificate-bg" src="{{ $templateBackground }}" alt="Template Sertifikat">
    @endif
    <div class="certificate certificate--{{ $certificateData['template'] }} {{ !empty($templateBackground) ? 'certificate--custom' : '' }}">
        <div class="certificate-inner">
            <div class="certificate-content">
                @include('certificates.partials.certificate-content', [
                    'participant' => $participant,
                    'certificateData' => $certificateData,
                    'signatureImage' => $signatureImage,
                    'signerQrImage' => $signerQrImage ?? null,
                    'templateBackground' => $templateBackground ?? null,
                    'logoImages' => $logoImages ?? [],
                ])
            </div>
        </div>
    </div>
</body>
</html>
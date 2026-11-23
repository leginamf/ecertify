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
        .certificate-brand { margin: 0 0 14px; color: #64748b; font-size: 10px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase; }
        .certificate-brand-mark { display: inline-block; margin-right: 7px; color: #9a7437; font-family: DejaVu Serif, serif; }
        .certificate-eyebrow { margin: 0; color: #9a7437; font-size: 10px; font-weight: bold; letter-spacing: 4px; }
        .certificate-title { margin: 8px 0; color: #243650; font-family: DejaVu Serif, serif; font-size: 28px; font-weight: normal; }
        .certificate-presented { margin: 6px 0; color: #68758a; font-size: 11px; }
        .participant-name { margin: 6px 0; color: #1d2d46; font-family: DejaVu Serif, serif; font-size: 26px; font-weight: bold; }
        .certificate-divider { margin: 8px 0; color: #b99252; }
        .certificate-divider::before, .certificate-divider::after { display: inline-block; width: 45px; border-top: 1px solid #d7c49c; content: ""; vertical-align: middle; }
        .certificate-divider span { display: inline-block; width: 6px; height: 6px; margin: 0 8px; transform: rotate(45deg); background: #b99252; vertical-align: middle; }
        .participant-institution { margin: 4px 0; color: #718096; font-size: 10px; }
        .event-description { max-width: 560px; margin: 6px auto; color: #59677c; font-size: 11px; line-height: 1.45; }

        .certificate-footer { display: table; width: 100%; table-layout: fixed; margin-top: 16px; }
        .certificate-date { display: table-cell; width: 38%; text-align: left; vertical-align: bottom; }
        .certificate-signature { display: table-cell; width: 62%; text-align: right; vertical-align: bottom; }
        .footer-label, .footer-value { display: block; }
        .footer-label { color: #8993a2; font-size: 8px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .footer-value { margin-top: 4px; color: #46556c; font-size: 10px; font-weight: bold; }

        .qr-wrapper { display: inline-block; width: 240px; margin-bottom: 6px; text-align: center; }
        .qr-scan-text { display: inline-block; margin-right: 4px; color: #334155; font-size: 8px; font-weight: bold; letter-spacing: 1.5px; vertical-align: middle; }
        .signer-qr { display: inline-block; width: 72px; height: 72px; vertical-align: middle; }
        .signature-placeholder { height: 72px; margin-bottom: 6px; }
        .signature-line { display: block; width: 240px; margin-left: auto; border-top: 1px solid #aeb8c6; }
        .signer-name { display: block; width: 240px; margin-left: auto; margin-top: 5px; color: #34445c; font-size: 10px; font-weight: bold; text-align: center; }
        .signer-position { display: block; width: 240px; margin-left: auto; margin-top: 2px; color: #7a8798; font-size: 9px; text-align: center; }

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
    </style>
</head>
<body>
    <div class="certificate certificate--{{ $certificateData['template'] }}">
        <div class="certificate-inner">
            <div class="certificate-content">
                @include('certificates.partials.certificate-content', [
                    'participant' => $participant,
                    'certificateData' => $certificateData,
                    'signatureImage' => $signatureImage,
                    'signerQrImage' => $signerQrImage ?? null,
                    'templateBackground' => $templateBackground ?? null,
                ])
            </div>
        </div>
    </div>
</body>
</html>
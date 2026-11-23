<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        body {
            margin: 0;
            padding: 0;
            width: 297mm;
            height: 210mm;
            position: relative;
            font-family: DejaVu Sans, sans-serif;
        }
        .bg-template {
            position: fixed;
            top: 0;
            left: 0;
            width: 297mm;
            height: 210mm;
            z-index: -1;
        }
        .content {
            position: relative;
            z-index: 1;
            padding: 45px 70px;
            text-align: center;
        }
        .recipient-name {
            font-size: 32px;
            font-weight: bold;
            margin: 18px 0 6px;
        }
    </style>
</head>
<body>
    @if (!empty($templateBackground))
        <img src="{{ $templateBackground }}" class="bg-template" alt="Template Sertifikat">
    @endif

    <div class="content">
        <div>{{ $certificateData['organization_name'] ?? '' }}</div>
        <div class="recipient-name">{{ $participant['name'] }}</div>
        <div>{{ $participant['institution'] ?? '' }}</div>
        <p>{{ $certificateData['description'] ?? '' }}</p>
        <div><strong>{{ $certificateData['event_name'] ?? '' }}</strong></div>
        <div>{{ $certificateData['event_date'] ?? '' }}</div>

        @if (!empty($signatureImage))
            <div style="margin-top: 24px;">
                <img src="{{ $signatureImage }}" style="max-height: 60px;" alt="Tanda Tangan">
            </div>
        @endif

        <div style="margin-top: 8px;">
            <div><strong>{{ $certificateData['signer_name'] ?? '' }}</strong></div>
            <div>{{ $certificateData['signer_position'] ?? '' }}</div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identitas Penandatangan Sertifikat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            background: #FAF7F2;
            color: #2B1D14;
            margin: 0;
            padding: 36px 16px;
        }
        .card {
            max-width: 560px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 26px rgba(62, 39, 25, 0.06);
        }
        .badge {
            display: inline-block;
            background: #EFE5D8;
            color: #7C4D2B;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        h1 {
            font-size: 22px;
            margin: 0 0 8px;
            color: #241710;
        }
        .subtitle {
            color: #6F5B4D;
            font-size: 14px;
            margin: 0 0 22px;
        }
        .row {
            padding: 13px 0;
            border-top: 1px solid #EFE5D8;
        }
        .label {
            font-size: 11px;
            color: #7C6659;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .value {
            font-size: 15px;
            font-weight: 600;
            color: #2B1D14;
            margin-top: 4px;
        }
    </style>
</head>
<body>
    <div class="card">
        <span class="badge">Informasi Penandatangan Resmi</span>
        <h1>Identitas Penandatangan</h1>
        <p class="subtitle">Data penandatangan yang tercatat pada sertifikat digital.</p>

        <div class="row">
            <div class="label">Nama Penandatangan</div>
            <div class="value">{{ $resolved['signer_name'] ?? $batch->signer_name ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Jabatan / Peran</div>
            <div class="value">{{ $resolved['signer_position'] ?? $batch->signer_position ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Organisasi / Penyelenggara</div>
            <div class="value">{{ $resolved['organization_name'] ?? $batch->organization_name ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Nama Kegiatan</div>
            <div class="value">{{ $resolved['event_name'] ?? $batch->event_name ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Tanggal Kegiatan</div>
            <div class="value">{{ $resolved['event_date'] ?? $batch->event_date ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Nomor Sertifikat & Penerima</div>
            <div class="value">
                {{ $certificate->certificate_number }} — {{ $certificate->recipient_name }}
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identitas Penandatangan Sertifikat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 32px 16px;
        }
        .card {
            max-width: 560px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
        }
        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
            padding: 5px 10px;
            border-radius: 999px;
            margin-bottom: 14px;
        }
        h1 {
            font-size: 22px;
            margin: 0 0 8px;
        }
        .subtitle {
            color: #64748b;
            font-size: 14px;
            margin: 0 0 22px;
        }
        .row {
            padding: 12px 0;
            border-top: 1px solid #f1f5f9;
        }
        .label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .value {
            font-size: 15px;
            font-weight: 600;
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
            <div class="value">{{ $batch->signer_name ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Jabatan / Peran</div>
            <div class="value">{{ $batch->signer_position ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Organisasi / Penyelenggara</div>
            <div class="value">{{ $batch->organization_name ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Nama Kegiatan</div>
            <div class="value">{{ $batch->event_name ?? '-' }}</div>
        </div>

        <div class="row">
            <div class="label">Tanggal Kegiatan</div>
            <div class="value">{{ $batch->event_date ?? '-' }}</div>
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
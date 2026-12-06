<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Sertifikat - Certify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        }

        body {
            background: #FAF7F2;
            color: #2B1D14;
            -webkit-font-smoothing: antialiased;
        }

        /* NAVBAR */
        nav {
            background: #FFFFFF;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #E6DCD0;
            box-shadow: 0 2px 14px rgba(62, 39, 25, 0.04);
        }

        .logo {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #7C4D2B;
            text-decoration: none;
        }

        .back {
            text-decoration: none;
            color: #6F5B4D;
            font-size: 14px;
            font-weight: 600;
            transition: color 0.15s ease;
        }

        .back:hover {
            color: #7C4D2B;
        }

        /* MAIN */
        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 25px;
        }

        .page-heading {
            margin-bottom: 30px;
        }

        .page-heading h1 {
            font-size: 30px;
            margin-bottom: 10px;
            color: #241710;
            letter-spacing: -0.015em;
        }

        .page-heading p {
            color: #6F5B4D;
            line-height: 1.6;
        }

        .content {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            align-items: start;
        }

        /* FORM */
        .form-card {
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-radius: 14px;
            padding: 30px;
            box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04);
        }

        .form-card h2 {
            font-size: 19px;
            margin-bottom: 8px;
            color: #2B1D14;
        }

        .description {
            color: #6F5B4D;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #4A372B;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #D6C7B7;
            border-radius: 8px;
            font-size: 14px;
            background: #FFFFFF;
            color: #2B1D14;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #7C4D2B;
            box-shadow: 0 0 0 3px #EFE5D8;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .hint {
            display: block;
            color: #968172;
            font-size: 12px;
            margin-top: 7px;
        }

        .divider {
            border: none;
            border-top: 1px solid #EAE1D6;
            margin: 28px 0;
        }


/* UPLOAD EXCEL */
.upload-section {
    margin-top: 20px;
}

.upload-box {
    border: 2px dashed #D6C7B7;
    background: #FAF7F2;
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    transition: .2s;
}

.upload-box:hover {
    border-color: #7C4D2B;
    background: #F3EAE0;
}

.upload-box input[type="file"] {
    display: none;
}

.upload-label {
    display: inline-block;
    padding: 11px 20px;
    background: #7C4D2B;
    color: #FFFFFF;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    box-shadow: 0 4px 10px rgba(124, 77, 43, 0.18);
    transition: background-color 0.15s ease;
}

.upload-label:hover {
    background: #633B1F;
}

.template-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 15px;
    color: #7C4D2B;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
}

.template-link:hover {
    text-decoration: underline;
}


        /* TEMPLATE PREVIEW */
        .preview-card {
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-radius: 14px;
            padding: 25px;
            position: sticky;
            top: 25px;
            box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04);
        }

        .preview-card h3 {
            margin-bottom: 18px;
            font-size: 17px;
            color: #2B1D14;
        }

        .certificate {
            aspect-ratio: 1.414 / 1;
            background: #F6F0E8;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .certificate-inner {
            width: 100%;
            height: 100%;
            background: #FFFFFF;
            border: 5px double #B88B4A;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px;
            color: #3E271B;
        }

        .certificate-inner h2 {
            font-size: 17px;
            margin: 12px 0;
        }

        .certificate-inner p {
            font-size: 9px;
            color: #6F5B4D;
            margin-bottom: 7px;
        }

        .template-name {
            font-size: 14px;
            font-weight: 700;
            color: #2B1D14;
            margin-top: 18px;
        }

        .template-description {
            color: #6F5B4D;
            font-size: 12px;
            margin-top: 7px;
        }

        /* BUTTON */
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 25px;
        }

        .btn {
            padding: 13px 20px;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        .btn-primary {
            background: #7C4D2B;
            color: #FFFFFF;
            flex: 1;
            box-shadow: 0 4px 12px rgba(124, 77, 43, 0.20);
        }

        .btn-primary:hover {
            background: #633B1F;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #EFE5D8;
            color: #5C483B;
        }

        .btn-secondary:hover {
            background: #E3D2BE;
        }

        .info-box {
            margin-top: 20px;
            padding: 15px;
            background: #F3EAE0;
            border: 1px solid #DFCEBA;
            border-radius: 10px;
            color: #4B2B15;
            font-size: 13px;
            line-height: 1.6;
        }

        /* MODE SWITCHER & MANUAL PARTICIPANTS */
        .mode-switcher {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4px;
            padding: 4px;
            background: #EFE5D8;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .mode-tab {
            padding: 10px 14px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #633B1F;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.18s ease, color 0.18s ease, box-shadow 0.18s ease;
        }

        .mode-tab.is-active {
            background: #7C4D2B;
            color: #FFFFFF;
            box-shadow: 0 2px 8px rgba(124, 77, 43, 0.22);
        }

        .manual-list {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-bottom: 14px;
        }

        .participant-item {
            background: #FAF7F2;
            border: 1px solid #E6DCD0;
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 2px 10px rgba(62, 39, 25, 0.03);
        }

        .participant-item-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .participant-item-title {
            font-size: 14px;
            font-weight: 700;
            color: #2B1D14;
        }

        .participant-remove-btn {
            border: none;
            background: #FEE2E2;
            color: #B91C1C;
            font-size: 12px;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .participant-remove-btn:hover {
            background: #FECACA;
        }

        .participant-fields {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .add-participant-btn {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px dashed #8B5A36;
            border-radius: 10px;
            background: #FAF7F2;
            color: #7C4D2B;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .add-participant-btn:hover {
            background: #F3EAE0;
            border-color: #633B1F;
        }

        .is-hidden {
            display: none !important;
        }

        /* SYNC & 4-LOGO INSTANSI */
        .sync-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 14px;
            margin-bottom: 18px;
            background: #F6F0E8;
            border: 1px solid #DFCEBA;
            border-radius: 10px;
            font-size: 12.5px;
            color: #4B2B15;
        }

        .sync-banner a {
            color: #7C4D2B;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
        }

        .sync-banner a:hover {
            text-decoration: underline;
        }

        .logo-slots-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
            margin-top: 8px;
        }

        @media (max-width: 600px) {
            .logo-slots-grid {
                grid-template-columns: 1fr;
            }
        }

        .logo-slot-card {
            background: #FAF7F2;
            border: 1px solid #E6DCD0;
            border-radius: 10px;
            padding: 12px;
        }

        .logo-slot-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .logo-slot-name {
            font-size: 12px;
            font-weight: 700;
            color: #7C4D2B;
        }

        .logo-slot-check {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.5px;
            font-weight: 600;
            color: #4A372B;
            margin: 0;
            cursor: pointer;
        }

        .logo-slot-check input {
            width: auto;
            padding: 0;
        }

        .logo-slot-thumb {
            margin-bottom: 8px;
            padding: 8px;
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 54px;
        }

        .logo-slot-thumb img {
            max-height: 44px;
            max-width: 110px;
            object-fit: contain;
            display: block;
        }

        .logo-slot-card input[type="file"] {
            padding: 8px 10px;
            font-size: 12px;
        }

        @media(max-width: 800px) {
            .content {
                grid-template-columns: 1fr;
            }

            .preview-card {
                position: static;
                grid-row: 1;
            }
        }

        @media(max-width: 500px) {
            .form-card {
                padding: 20px;
            }

            .page-heading h1 {
                font-size: 25px;
            }

            .button-group {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav>
    <a href="{{ route('home') }}" class="logo">Certify.</a>

    <a href="{{ route('home') }}" class="back">
        ← Kembali ke Beranda
    </a>
</nav>

<div class="container">

    <div class="page-heading">
        <h1>Buat Sertifikat Baru</h1>
        <p>
            Lengkapi informasi di bawah ini untuk mulai membuat
            sertifikat digital organisasi Anda.
        </p>
    </div>

    <div class="content">

        <!-- FORM DATA -->
        <div class="form-card">

            <h2>Informasi Sertifikat</h2>

            <p class="description">
                Masukkan informasi organisasi dan kegiatan.
            </p>

            <form action="{{ route('participants.preview') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="template" value="{{ $template }}">

                @if ($errors->any())
                    <div class="info-box" role="alert">
                        <strong>Periksa kembali data Anda:</strong>
                        <ul style="margin: 8px 0 0 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="sync-banner">
                    <span>Data instansi, penandatangan, dan logo disinkronkan dari <strong>Pengaturan & Instansi</strong>.</span>
                    <a href="{{ route('user.settings.edit') }}">Edit Profil Instansi →</a>
                </div>

                <div class="form-group">
                    <label>Nama Organisasi</label>
                    <input type="text"
                           name="organization_name"
                           value="{{ old('organization_name', $certificateData['organization_name'] ?? ($userProfile->organization_name ?? '')) }}"
                           placeholder="Contoh: Politeknik Mardira Indonesia">
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;" class="form-group">
                    <div>
                        <label for="document_code">Kode Jenis Dokumen</label>
                        <input type="text"
                               id="document_code"
                               name="document_code"
                               value="{{ old('document_code', $certificateData['document_code'] ?? 'SERT') }}"
                               placeholder="Contoh: SERT / PANITIA">
                        <span class="hint">Default: SERT (format: 001/SERT/ORG-B#/XII/2026)</span>
                    </div>
                    <div>
                        <label for="organizer_code">Kode Penyelenggara (Opsional)</label>
                        <input type="text"
                               id="organizer_code"
                               name="organizer_code"
                               value="{{ old('organizer_code', $certificateData['organizer_code'] ?? '') }}"
                               placeholder="Contoh: HIMA / BEM">
                        <span class="hint">Otomatis dari Nama Organisasi jika dikosongkan.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>Logo Instansi Resmi &amp; Sponsorship</label>
                    <input type="hidden" name="logo_slots_submitted" value="1">
                    @php
                        $activeLogoSlots = $logoSlots ?? ($certificateData['logo_slots'] ?? [1 => null, 2 => null, 3 => null, 4 => null]);
                        $selectedSlots = old('selected_logo_slots', $certificateData['selected_logo_slots'] ?? null);
                        $certLogoLabels = [
                            1 => ['title' => 'Logo Instansi Resmi', 'required' => true],
                            2 => ['title' => 'Logo Sponsorship 1', 'required' => false],
                            3 => ['title' => 'Logo Sponsorship 2', 'required' => false],
                            4 => ['title' => 'Logo Sponsorship 3', 'required' => false],
                        ];
                    @endphp
                    <div class="logo-slots-grid">
                        @for ($slot = 1; $slot <= 4; $slot++)
                            @php
                                $slotPath = $activeLogoSlots[$slot] ?? null;
                                $slotMeta = $certLogoLabels[$slot];
                                $isChecked = $slotMeta['required']
                                    ? true
                                    : (is_array($selectedSlots)
                                        ? (!empty($selectedSlots[$slot]) || in_array($slot, $selectedSlots, true))
                                        : !empty($slotPath));
                            @endphp
                            <div class="logo-slot-card">
                                <div class="logo-slot-head">
                                    <span class="logo-slot-name">
                                        {{ $slotMeta['title'] }}
                                        @if ($slotMeta['required'])
                                            <span style="color:#B91C1C;">*</span>
                                        @endif
                                    </span>
                                    @if ($slotMeta['required'])
                                        <input type="hidden" name="selected_logo_slots[1]" value="1">
                                        <span style="font-size:11px;font-weight:700;color:#7C4D2B;background:#EFE5D8;padding:2px 8px;border-radius:999px;">Wajib</span>
                                    @else
                                        <label class="logo-slot-check">
                                            <input type="checkbox"
                                                   name="selected_logo_slots[{{ $slot }}]"
                                                   value="1"
                                                   {{ $isChecked ? 'checked' : '' }}>
                                            Tampilkan
                                        </label>
                                    @endif
                                </div>
                                @if (!empty($slotPath))
                                    <div class="logo-slot-thumb">
                                        <img src="{{ asset('storage/' . ltrim($slotPath, '/')) }}"
                                             alt="{{ $slotMeta['title'] }}">
                                    </div>
                                @endif
                                <input type="file"
                                       name="organization_logos[{{ $slot }}]"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       {{ $slotMeta['required'] && empty($slotPath) ? 'required' : '' }}>
                            </div>
                        @endfor
                    </div>
                    <span class="hint">Logo Instansi Resmi wajib diisi. Logo Sponsorship 1–3 opsional; jika hanya mencetak Logo Instansi Resmi saja, posisinya otomatis lurus rata tengah di sertifikat.</span>
                </div>

                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text"
                           name="event_name"
                           value="{{ old('event_name', $certificateData['event_name'] ?? '') }}"
                           placeholder="Masukkan nama kegiatan">
                </div>

                <div class="form-group">
                    <label>Tanggal Kegiatan</label>
                    <input type="date" name="event_date"
                           value="{{ old('event_date', $certificateData['event_date'] ?? '') }}">
                </div>

                <div class="form-group">
                    <label>Deskripsi Kegiatan</label>
                    <textarea name="description"
                        placeholder="Tuliskan deskripsi singkat kegiatan...">{{ old('description', $certificateData['description'] ?? '') }}</textarea>
                </div>

                <hr class="divider">

                <h2>Data Penandatangan</h2>

                <p class="description">
                    Informasi pihak yang akan menandatangani sertifikat.
                </p>

                <div class="form-group">
                    <label>Nama Penandatangan</label>
                    <input type="text"
                           name="signer_name"
                           value="{{ old('signer_name', $certificateData['signer_name'] ?? '') }}"
                           placeholder="Nama lengkap penandatangan">
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text"
                           name="signer_position"
                           value="{{ old('signer_position', $certificateData['signer_position'] ?? '') }}"
                           placeholder="Contoh: Ketua Pelaksana">
                </div>

                <div class="form-group">
                    <label for="signature">Upload Tanda Tangan (Opsional)</label>
                    @if (session('certificateSignature'))
                        <p style="font-size:13px;color:#065F46;margin-bottom:8px;">
                            Tanda tangan tersimpan. Pilih file baru hanya jika ingin menggantinya.
                        </p>
                    @endif
                    <input type="file"
                           id="signature"
                           name="signature"
                           accept=".png,.jpg,.jpeg">
                    <span class="hint">Format PNG, JPG, atau JPEG (maks. 2MB).</span>
                </div>

                <hr class="divider">

                <h2>Data Peserta</h2>

                <p class="description">
                    Tentukan jumlah sertifikat yang ingin dibuat.
                </p>

                @php
                    $activeInputMode = old('input_mode', $certificateData['input_mode'] ?? 'manual');
                    $initialManualParticipants = old('manual_participants');
                    if (!is_array($initialManualParticipants) || count($initialManualParticipants) === 0) {
                        $initialManualParticipants = count($participants)
                            ? array_map(fn ($item) => [
                                'name' => $item['name'] ?? '',
                                'institution' => $item['institution'] ?? '',
                            ], $participants)
                            : [
                                ['name' => '', 'institution' => ''],
                            ];
                    }
                    $initialQuantity = old('quantity', $certificateData['quantity'] ?? count($initialManualParticipants));
                @endphp

                <input type="hidden" name="input_mode" id="input_mode" value="{{ $activeInputMode }}">

                <div class="mode-switcher" role="tablist" aria-label="Metode Input Peserta">
                    <button type="button"
                            class="mode-tab {{ $activeInputMode === 'manual' ? 'is-active' : '' }}"
                            data-mode="manual"
                            role="tab"
                            aria-selected="{{ $activeInputMode === 'manual' ? 'true' : 'false' }}">
                        Input Manual
                    </button>
                    <button type="button"
                            class="mode-tab {{ $activeInputMode === 'excel' ? 'is-active' : '' }}"
                            data-mode="excel"
                            role="tab"
                            aria-selected="{{ $activeInputMode === 'excel' ? 'true' : 'false' }}">
                        Upload Excel
                    </button>
                </div>

                <div class="form-group">
                    <label for="quantity_input">Jumlah Sertifikat</label>
                    <input type="number"
                           id="quantity_input"
                           name="quantity"
                           min="1"
                           value="{{ $initialQuantity }}"
                           placeholder="Contoh: 2">
                </div>

                <div id="manual-panel" class="{{ $activeInputMode === 'manual' ? '' : 'is-hidden' }}">
                    <div id="manual-participants-list" class="manual-list">
                        @foreach ($initialManualParticipants as $idx => $manualRow)
                            <div class="participant-item" data-participant-item>
                                <div class="participant-item-header">
                                    <span class="participant-item-title">Peserta {{ $idx + 1 }}</span>
                                    <button type="button"
                                            class="participant-remove-btn {{ count($initialManualParticipants) <= 1 ? 'is-hidden' : '' }}"
                                            data-remove-participant>
                                        Hapus
                                    </button>
                                </div>
                                <div class="participant-fields">
                                    <input type="text"
                                           name="manual_participants[{{ $idx }}][name]"
                                           value="{{ $manualRow['name'] ?? '' }}"
                                           placeholder="Nama Peserta"
                                           data-field="name"
                                           {{ $activeInputMode === 'manual' ? 'required' : '' }}>
                                    <input type="text"
                                           name="manual_participants[{{ $idx }}][institution]"
                                           value="{{ $manualRow['institution'] ?? '' }}"
                                           placeholder="Asal Instansi"
                                           data-field="institution">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" id="add-participant-btn" class="add-participant-btn">
                        + Tambah Peserta
                    </button>
                </div>

<div id="excel-panel" class="upload-section {{ $activeInputMode === 'excel' ? '' : 'is-hidden' }}">

    <label>Upload Data Peserta (Excel)</label>

    <div class="upload-box">

            <p>Unggah daftar peserta Anda</p>

            <p style="font-size:13px;color:#6F5B4D;margin:10px 0 18px;">
                Format Excel .xlsx atau .xls
            </p>

            @if (count($participants))
                <p style="font-size:13px;color:#065F46;margin-bottom:15px;">
                    {{ count($participants) }} data peserta tersimpan. Pilih file baru hanya jika ingin menggantinya.
                </p>
            @endif

            <label for="excel_file" class="upload-label">
                Pilih File Excel
            </label>

            <input type="file"
                   id="excel_file"
                   name="excel_file"
                   accept=".xlsx,.xls"
                   @if ($activeInputMode === 'excel' && !count($participants)) required @endif>

            <p id="file-name"
               style="margin-top:12px;font-size:13px;color:#6F5B4D;">
               Belum ada file dipilih
            </p>

            <button type="submit" class="btn btn-primary"
                    name="action" value="preview"
                    style="margin-top:15px;width:100%;">
                Upload dan Preview
            </button>

    </div>

</div>

                <div class="button-group">
                    <a href="{{ route('home') }}"
                       class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary"
                            name="action" value="continue">
                        Simpan dan Preview
                    </button>
                </div>

            </form>

        </div>

        <!-- PREVIEW TEMPLATE -->
        <div class="preview-card">

            <h3>Template yang Dipilih</h3>
            @php
    $selectedModel = $templateModel
        ?? \App\Models\Template::where('slug', $template)->orWhere('id', $template)->first();
    $templateImage = $selectedModel->image_path ?? null;
@endphp

@if(!empty($templateImage))
    <div style="width: 100%; aspect-ratio: 16 / 10; border-radius: 10px; overflow: hidden; border: 1px solid #E6DCD0; background: #FAF7F2;">
        <img src="{{ asset('storage/' . ltrim($templateImage, '/')) }}"
             alt="{{ $selectedModel->name ?? $template }}"
             style="width: 100%; height: 100%; object-fit: cover; display: block;">
    </div>
@else
    <div class="certificate" style="padding: 28px 16px; border: 4px double #B88B4A; text-align: center; color: #3E271B; background: #fff;">
        <small style="letter-spacing: 1px; color: #7C4D2B;">CERTIFICATE</small>
        <h4 style="margin: 6px 0;">OF APPRECIATION</h4>
        <small>Presented to</small>
        <div style="font-weight: 700; margin: 8px 0;">Participant Name</div>
        <small>For participating in the event</small>
    </div>
@endif

            {{-- <div class="certificate">
                <div class="certificate-inner">

                    <p>CERTIFICATE</p>

                    <h2>OF APPRECIATION</h2>

                    <p>Presented to</p>

                    <strong>Participant Name</strong>

                    <p style="margin-top: 15px;">
                        For participating in an event
                    </p>

                    <p style="margin-top: 20px;">
                        Authorized Signature
                    </p>

                </div>
            </div> --}}

            <div class="template-name">
                {{ $selectedModel->name ?? ucwords(str_replace('-', ' ', $template)) }}
            </div>

            <div class="template-description">
                Template sertifikat yang telah Anda pilih.
            </div>

            <div class="info-box">
                <strong>Informasi</strong><br>
                Pastikan seluruh data yang dimasukkan sudah benar
                sebelum melanjutkan proses pembuatan sertifikat.
            </div>

        </div>

    </div>

</div>

<script>
    const excelFile = document.getElementById('excel_file');
    const hasSavedParticipants = {{ count($participants) > 0 ? 'true' : 'false' }};
    const inputModeField = document.getElementById('input_mode');
    const manualPanel = document.getElementById('manual-panel');
    const excelPanel = document.getElementById('excel-panel');
    const modeTabs = document.querySelectorAll('.mode-tab');
    const manualList = document.getElementById('manual-participants-list');
    const addParticipantBtn = document.getElementById('add-participant-btn');
    const quantityInput = document.getElementById('quantity_input');

    excelFile.addEventListener('change', function () {
        document.getElementById('file-name').textContent =
            this.files.length ? this.files[0].name : 'Belum ada file dipilih';
    });

    function createParticipantCard(index) {
        const card = document.createElement('div');
        card.className = 'participant-item';
        card.setAttribute('data-participant-item', '');
        card.innerHTML = `
            <div class="participant-item-header">
                <span class="participant-item-title">Peserta ${index + 1}</span>
                <button type="button" class="participant-remove-btn" data-remove-participant>Hapus</button>
            </div>
            <div class="participant-fields">
                <input type="text" name="manual_participants[${index}][name]" placeholder="Nama Peserta" data-field="name">
                <input type="text" name="manual_participants[${index}][institution]" placeholder="Asal Instansi" data-field="institution">
            </div>
        `;
        return card;
    }

    function syncParticipantCards() {
        const cards = manualList.querySelectorAll('[data-participant-item]');
        const isManual = inputModeField.value === 'manual';

        cards.forEach((card, index) => {
            const title = card.querySelector('.participant-item-title');
            const nameInput = card.querySelector('[data-field="name"]');
            const instInput = card.querySelector('[data-field="institution"]');
            const removeBtn = card.querySelector('[data-remove-participant]');

            if (title) title.textContent = `Peserta ${index + 1}`;
            if (nameInput) {
                nameInput.name = `manual_participants[${index}][name]`;
                nameInput.required = isManual;
            }
            if (instInput) {
                instInput.name = `manual_participants[${index}][institution]`;
            }
            if (removeBtn) {
                removeBtn.classList.toggle('is-hidden', cards.length <= 1);
            }
        });
    }

    function setInputMode(mode) {
        inputModeField.value = mode;

        modeTabs.forEach((tab) => {
            const active = tab.dataset.mode === mode;
            tab.classList.toggle('is-active', active);
            tab.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        const isManual = mode === 'manual';
        manualPanel.classList.toggle('is-hidden', !isManual);
        excelPanel.classList.toggle('is-hidden', isManual);

        excelFile.required = !isManual && !hasSavedParticipants;
        syncParticipantCards();
    }

    modeTabs.forEach((tab) => {
        tab.addEventListener('click', () => setInputMode(tab.dataset.mode));
    });

    addParticipantBtn.addEventListener('click', () => {
        const currentCount = manualList.querySelectorAll('[data-participant-item]').length;
        manualList.appendChild(createParticipantCard(currentCount));
        quantityInput.value = currentCount + 1;
        syncParticipantCards();
    });

    manualList.addEventListener('click', (event) => {
        const removeBtn = event.target.closest('[data-remove-participant]');
        if (!removeBtn) return;

        const cards = manualList.querySelectorAll('[data-participant-item]');
        if (cards.length <= 1) return;

        removeBtn.closest('[data-participant-item]').remove();
        quantityInput.value = manualList.querySelectorAll('[data-participant-item]').length;
        syncParticipantCards();
    });

    quantityInput.addEventListener('input', () => {
        if (inputModeField.value !== 'manual') return;

        let targetCount = parseInt(quantityInput.value, 10);
        if (isNaN(targetCount) || targetCount < 1) return;
        if (targetCount > 100) targetCount = 100;

        let currentCards = manualList.querySelectorAll('[data-participant-item]');
        while (currentCards.length < targetCount) {
            manualList.appendChild(createParticipantCard(currentCards.length));
            currentCards = manualList.querySelectorAll('[data-participant-item]');
        }
        while (currentCards.length > targetCount) {
            currentCards[currentCards.length - 1].remove();
            currentCards = manualList.querySelectorAll('[data-participant-item]');
        }
        syncParticipantCards();
    });

    setInputMode(inputModeField.value || 'manual');
</script>

</body>
</html>

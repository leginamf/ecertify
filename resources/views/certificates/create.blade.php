
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Sertifikat - Certify</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #172554;
        }

        /* NAVBAR */
        nav {
            background: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #e2e8f0;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #2563eb;
            text-decoration: none;
        }

        .back {
            text-decoration: none;
            color: #64748b;
            font-size: 14px;
        }

        .back:hover {
            color: #2563eb;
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
        }

        .page-heading p {
            color: #64748b;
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
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 30px;
        }

        .form-card h2 {
            font-size: 19px;
            margin-bottom: 8px;
        }

        .description {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 9px;
            color: #334155;
        }

        input, textarea, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            background: white;
            color: #334155;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .hint {
            display: block;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 28px 0;
        }


/* UPLOAD EXCEL */
.upload-section {
    margin-top: 20px;
}

.upload-box {
    border: 2px dashed #cbd5e1;
    background: #f8fafc;
    border-radius: 12px;
    padding: 25px;
    text-align: center;
    transition: .2s;
}

.upload-box:hover {
    border-color: #2563eb;
    background: #eff6ff;
}

.upload-box input[type="file"] {
    display: none;
}

.upload-label {
    display: inline-block;
    padding: 12px 20px;
    background: #2563eb;
    color: white;
    border-radius: 8px;
    cursor: pointer;
}

.upload-label:hover {
    background: #1d4ed8;
}

.template-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-top: 15px;
    color: #2563eb;
    text-decoration: none;
    font-size: 14px;
    font-weight: 600;
}

.template-link:hover {
    text-decoration: underline;
}


        /* TEMPLATE PREVIEW */
        .preview-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 25px;
            position: sticky;
            top: 25px;
        }

        .preview-card h3 {
            margin-bottom: 18px;
            font-size: 17px;
        }

        .certificate {
            aspect-ratio: 1.414 / 1;
            background: #fffbeb;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .certificate-inner {
            width: 100%;
            height: 100%;
            background: white;
            border: 5px double #c5a253;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 10px;
            color: #1e3a8a;
        }

        .certificate-inner h2 {
            font-size: 17px;
            margin: 12px 0;
        }

        .certificate-inner p {
            font-size: 9px;
            color: #64748b;
            margin-bottom: 7px;
        }

        .template-name {
            font-size: 14px;
            font-weight: bold;
            margin-top: 18px;
        }

        .template-description {
            color: #64748b;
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
            border-radius: 7px;
            text-decoration: none;
            text-align: center;
            font-size: 14px;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: #2563eb;
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
        }

        .info-box {
            margin-top: 20px;
            padding: 15px;
            background: #eff6ff;
            border-radius: 8px;
            color: #1d4ed8;
            font-size: 13px;
            line-height: 1.6;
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

                <div class="form-group">
                    <label>Nama Organisasi</label>
                    <input type="text"
                           name="organization_name"
                           value="{{ old('organization_name', $certificateData['organization_name'] ?? '') }}"
                           placeholder="Contoh: Politeknik Mardira Indonesia">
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

                <hr class="divider">

                <h2>Data Peserta</h2>

                <p class="description">
                    Tentukan jumlah sertifikat yang ingin dibuat.
                </p>

                <div class="form-group">
                    <label>Jumlah Sertifikat</label>
                    <input type="number"
                           name="quantity"
                           min="1"
                           value="{{ old('quantity', $certificateData['quantity'] ?? '') }}"
                           placeholder="Contoh: 20">
                </div>

<div class="upload-section">

    <label>Upload Data Peserta (Excel)</label>

    <div class="upload-box">

            <p>Unggah daftar peserta Anda</p>

            <p style="font-size:13px;color:#64748b;margin:10px 0 18px;">
                Format Excel .xlsx atau .xls
            </p>

            @if (count($participants))
                <p style="font-size:13px;color:#166534;margin-bottom:15px;">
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
                   @if (!count($participants)) required @endif>

            <p id="file-name"
               style="margin-top:12px;font-size:13px;color:#64748b;">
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
                        Lanjutkan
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
    <div style="width: 100%; aspect-ratio: 16 / 10; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; background: #f8fafc;">
        <img src="{{ asset('storage/' . ltrim($templateImage, '/')) }}"
             alt="{{ $selectedModel->name ?? $template }}"
             style="width: 100%; height: 100%; object-fit: cover; display: block;">
    </div>
@else
    <div class="certificate" style="padding: 28px 16px; border: 4px double #c5a253; text-align: center; color: #1e3a8a; background: #fff;">
        <small style="letter-spacing: 1px;">CERTIFICATE</small>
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
    excelFile.addEventListener('change', function () {
        document.getElementById('file-name').textContent =
            this.files.length ? this.files[0].name : 'Belum ada file dipilih';
    });
</script>

</body>
</html>

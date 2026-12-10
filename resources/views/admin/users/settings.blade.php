<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan User & Profil Instansi - Certify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif; margin: 0; padding: 0; }
        body { background: #FAF7F2; color: #2B1D14; padding: 36px 16px; line-height: 1.5; }
        .container { max-width: 780px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #E6DCD0; }
        .top-bar h1 { font-size: 24px; font-weight: 700; color: #241710; letter-spacing: -0.015em; }
        .top-bar a { text-decoration: none; color: #7C4D2B; font-size: 14px; font-weight: 600; transition: color 0.15s ease; }
        .top-bar a:hover { color: #4B2B15; text-decoration: underline; }
        .card { background: #FFFFFF; border: 1px solid #E6DCD0; border-radius: 14px; padding: 26px; margin-bottom: 22px; box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04); }
        .card h2 { font-size: 18px; font-weight: 700; margin-bottom: 6px; color: #2B1D14; }
        .card p.desc { font-size: 13px; color: #6F5B4D; margin-bottom: 20px; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #4A372B; }
        input[type="text"], input[type="email"], input[type="password"], input[type="file"], textarea {
            width: 100%; padding: 10px 13px; border: 1px solid #D6C7B7; border-radius: 8px; font-size: 14px; color: #2B1D14; background: #FFFFFF; transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        input:focus, textarea:focus { outline: none; border-color: #7C4D2B; box-shadow: 0 0 0 3px #EFE5D8; }
        .btn { background: #7C4D2B; color: #FFFFFF; border: none; padding: 11px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(124, 77, 43, 0.20); transition: background-color 0.15s ease, transform 0.15s ease; }
        .btn:hover { background: #633B1F; transform: translateY(-1px); }
        .alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
        .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
        .logos-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px; margin-top: 8px; }
        @media (max-width: 640px) { .logos-grid { grid-template-columns: 1fr; } }
        .logo-slot { background: #FAF7F2; border: 1px solid #E6DCD0; border-radius: 10px; padding: 14px; }
        .logo-slot-title { font-size: 12px; font-weight: 700; color: #7C4D2B; margin-bottom: 8px; }
        .logo-preview-wrap { margin-top: 10px; display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 8px; background: #FFFFFF; border: 1px solid #E6DCD0; border-radius: 8px; }
        .logo-preview { max-height: 54px; max-width: 120px; object-fit: contain; display: block; }
        .remove-check { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 600; color: #B91C1C; cursor: pointer; margin: 0; }
        .remove-check input { width: auto; }
        .hint { font-size: 12px; color: #7C6659; margin-top: 4px; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Pengaturan Akun & Profil Instansi</h1>
        <div style="display:flex;gap:14px;align-items:center;">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ url('/') }}">← Kembali ke Beranda</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <ul style="padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h2>Profil User & Instansi</h2>
        <p class="desc">Data instansi, penandatangan default, dan hingga 4 logo instansi akan otomatis tersinkron ke form pembuatan sertifikat.</p>

        <form action="{{ route('user.settings.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Lengkap User</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div class="form-group">
                <label for="organization_name">Nama Instansi / Organisasi</label>
                <input id="organization_name" type="text" name="organization_name" value="{{ old('organization_name', $user->organization_name) }}" placeholder="Contoh: HIMA TRPL / Universitas Majalengka">
            </div>

            <div class="form-group">
                <label for="organization_address">Alamat Instansi</label>
                <textarea id="organization_address" name="organization_address" rows="2" placeholder="Alamat lengkap instansi">{{ old('organization_address', $user->organization_address) }}</textarea>
            </div>

            <div class="form-group">
                <label for="default_signer_name">Nama Penandatangan Default</label>
                <input id="default_signer_name" type="text" name="default_signer_name" value="{{ old('default_signer_name', $user->default_signer_name) }}" placeholder="Contoh: Budi Santoso, S.Kom., M.T.">
            </div>

            <div class="form-group">
                <label for="default_signer_position">Jabatan Penandatangan Default</label>
                <input id="default_signer_position" type="text" name="default_signer_position" value="{{ old('default_signer_position', $user->default_signer_position) }}" placeholder="Contoh: Ketua Pelaksana / Sekretaris">
            </div>

            <div class="form-group">
                <label>Logo Instansi Resmi &amp; Sponsorship (Maksimal 4 Logo — JPG/PNG/WEBP, maks 2MB per file)</label>
                <p class="hint">Logo Instansi Resmi wajib diisi. Logo Sponsorship 1–3 bersifat opsional; jika hanya 1 logo yang dipakai, posisinya otomatis rata tengah pada sertifikat.</p>

                @php
                    $slots = $logoSlots ?? $user->resolvedOrganizationLogos();
                    $slotLabels = [
                        1 => ['title' => 'Logo Instansi Resmi', 'required' => true],
                        2 => ['title' => 'Logo Sponsorship 1', 'required' => false],
                        3 => ['title' => 'Logo Sponsorship 2', 'required' => false],
                        4 => ['title' => 'Logo Sponsorship 3', 'required' => false],
                    ];
                @endphp

                <div class="logos-grid">
                    @for ($slot = 1; $slot <= 4; $slot++)
                        @php
                            $slotPath = $slots[$slot] ?? null;
                            $slotMeta = $slotLabels[$slot];
                        @endphp
                        <div class="logo-slot">
                            <div class="logo-slot-title">
                                {{ $slotMeta['title'] }}
                                @if ($slotMeta['required'])
                                    <span style="color:#B91C1C;">*</span>
                                    <span style="font-size:11px;font-weight:600;color:#7C4D2B;background:#EFE5D8;padding:1px 7px;border-radius:999px;margin-left:4px;">Wajib</span>
                                @else
                                    <span style="font-size:11px;font-weight:500;color:#8A7465;margin-left:4px;">(Opsional)</span>
                                @endif
                            </div>
                            <input id="organization_logos_{{ $slot }}"
                                   type="file"
                                   name="organization_logos[{{ $slot }}]"
                                   accept=".jpg,.jpeg,.png,.webp"
                                   {{ $slotMeta['required'] && empty($slotPath) ? 'required' : '' }}>
                            @if (!empty($slotPath))
                                <div class="logo-preview-wrap">
                                    <img src="{{ asset('storage/' . ltrim($slotPath, '/')) }}"
                                         alt="{{ $slotMeta['title'] }}"
                                         class="logo-preview">
                                    @if (!$slotMeta['required'])
                                        <label class="remove-check">
                                            <input type="checkbox" name="remove_logos[{{ $slot }}]" value="1">
                                            Hapus
                                        </label>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endfor
                </div>
            </div>

            <button type="submit" class="btn">Simpan Profil</button>
        </form>
    </div>

    <div class="card">
        <h2>Ubah Password</h2>
        <p class="desc">Perbarui password akun user kamu secara berkala.</p>

        <form action="{{ route('user.settings.password.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="current_password">Password Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru</label>
                <input id="password" type="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <button type="submit" class="btn">Update Password</button>
        </form>
    </div>
</div>
</body>
</html>

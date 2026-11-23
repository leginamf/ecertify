<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan User & Profil Instansi - Certify</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background: #f8fafc; color: #0f172a; padding: 32px 16px; }
        .container { max-width: 760px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .top-bar a { text-decoration: none; color: #2563eb; font-size: 14px; font-weight: bold; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 22px; }
        .card h2 { font-size: 18px; margin-bottom: 6px; color: #172554; }
        .card p.desc { font-size: 13px; color: #64748b; margin-bottom: 18px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #334155; }
        input[type="text"], input[type="email"], input[type="password"], input[type="file"], textarea {
            width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 7px; font-size: 14px;
        }
        .btn { background: #2563eb; color: #fff; border: none; padding: 11px 18px; border-radius: 7px; font-size: 14px; cursor: pointer; }
        .btn:hover { background: #1d4ed8; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 18px; font-size: 14px; }
        .logo-preview { margin-top: 8px; max-height: 70px; border-radius: 6px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Pengaturan Akun & Profil Instansi</h1>
        <a href="{{ url('/') }}">← Kembali ke Beranda</a>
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
        <p class="desc">Data instansi dan penandatangan default akan membantu mengisi form pembuatan sertifikat.</p>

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
                <label for="organization_logo">Logo Instansi (JPG/PNG, maks 2MB)</label>
                <input id="organization_logo" type="file" name="organization_logo" accept=".jpg,.jpeg,.png">
                @if ($user->organization_logo_path)
                    <img src="{{ asset('storage/' . $user->organization_logo_path) }}" alt="Logo Instansi" class="logo-preview">
                @endif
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
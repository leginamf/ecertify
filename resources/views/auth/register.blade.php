
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Certify</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 460px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }

        .logo {
            color: #2563eb;
            font-size: 28px;
            font-weight: bold;
            text-align: center;
        }

        h2 {
            text-align: center;
            color: #172554;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: bold;
            color: #334155;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        input:focus {
            outline: 2px solid #bfdbfe;
            border-color: #2563eb;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: -12px;
            margin-bottom: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #64748b;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="logo">Certify.</div>

    <h2>Buat Akun Baru</h2>

    <form action="{{ url('/register') }}" method="POST">
        @csrf

        <label>Nama</label>
        <input type="text" name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama lengkap" required>
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="nama@email.com" required>
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Nomor handphone</label>
        <input type="text" name="phone"
            value="{{ old('phone') }}" required
            placeholder="Contoh: 081234567890">
        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Minimal 8 karakter" required>
        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
            placeholder="Ulangi password" required>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="footer">
        Sudah punya akun?
        <a href="{{ url('/login') }}">Login di sini</a>
    </div>

</div>

</body>
</html>

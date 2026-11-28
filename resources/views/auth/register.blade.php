<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Certify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
        }

        body {
            margin: 0;
            background: #FAF7F2;
            color: #2B1D14;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .container {
            background: #FFFFFF;
            width: 100%;
            max-width: 460px;
            padding: 36px;
            border-radius: 16px;
            border: 1px solid #E6DCD0;
            box-shadow: 0 12px 35px rgba(62, 39, 25, 0.07);
        }

        .logo {
            color: #7C4D2B;
            font-size: 28px;
            font-weight: 700;
            text-align: center;
            letter-spacing: -0.02em;
        }

        h2 {
            text-align: center;
            color: #241710;
            margin-top: 14px;
            margin-bottom: 18px;
        }

        .subtitle {
            text-align: center;
            color: #6F5B4D;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
            color: #4A372B;
        }

        input {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #D6C7B7;
            border-radius: 8px;
            margin-bottom: 16px;
            color: #2B1D14;
            font-size: 14px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus {
            outline: none;
            box-shadow: 0 0 0 3px #EFE5D8;
            border-color: #7C4D2B;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #7C4D2B;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(124, 77, 43, 0.22);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }

        button:hover {
            background: #633B1F;
            transform: translateY(-1px);
        }

        .error {
            color: #B91C1C;
            font-size: 12px;
            margin-top: -10px;
            margin-bottom: 12px;
        }

        .footer {
            text-align: center;
            margin-top: 22px;
            font-size: 14px;
            color: #6F5B4D;
        }

        a {
            color: #7C4D2B;
            font-weight: 600;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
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

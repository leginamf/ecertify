
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Certify</title>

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
            max-width: 420px;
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
        }

        p {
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
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-bottom: 15px;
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

    <h2>Selamat Datang Kembali</h2>

    <p>Login untuk mengelola sertifikat organisasi Anda.</p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <label>Email</label>
        <input type="email" name="email"
            value="{{ old('email') }}"
            placeholder="nama@email.com" required>

        <label>Password</label>
        <input type="password" name="password"
            placeholder="Masukkan password" required>

        <button type="submit">Login</button>
    </form>

    <div class="footer">
        Belum punya akun?
        <a href="{{ url('/register') }}">Daftar sekarang</a>
    </div>

</div>

</body>
</html>

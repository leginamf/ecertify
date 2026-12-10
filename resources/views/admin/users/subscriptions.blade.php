<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beli Kuota Sertifikat - Certify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif; margin: 0; padding: 0; }
        body { background: #FAF7F2; color: #2B1D14; padding: 36px 16px; line-height: 1.5; }
        .container { max-width: 720px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 1px solid #E6DCD0; }
        .top-bar h1 { font-size: 24px; font-weight: 700; color: #241710; letter-spacing: -0.015em; }
        .top-bar a { text-decoration: none; color: #7C4D2B; font-size: 14px; font-weight: 600; transition: color 0.15s ease; }
        .top-bar a:hover { color: #4B2B15; text-decoration: underline; }
        .card { background: #FFFFFF; border: 1px solid #E6DCD0; border-radius: 14px; padding: 26px; margin-bottom: 20px; box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04); }
        .card h2 { font-size: 18px; font-weight: 700; color: #2B1D14; }
        .quota-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 16px; }
        @media(max-width: 600px) { .quota-grid { grid-template-columns: 1fr; } }
        .quota-box { background: #F6F0E8; border: 1px solid #E6DCD0; border-radius: 10px; padding: 15px; }
        .quota-box small { color: #6F5B4D; font-size: 12px; font-weight: 500; display: block; }
        .quota-box strong { font-size: 22px; color: #7C4D2B; margin-top: 4px; display: block; }
        .form-group { margin-top: 16px; margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #4A372B; }
        input[type="number"] { width: 100%; padding: 10px 13px; border: 1px solid #D6C7B7; border-radius: 8px; font-size: 15px; color: #2B1D14; transition: border-color 0.15s ease, box-shadow 0.15s ease; }
        input[type="number"]:focus { outline: none; border-color: #7C4D2B; box-shadow: 0 0 0 3px #EFE5D8; }
        .total-box { background: #F3EAE0; border: 1px solid #DFCEBA; color: #4B2B15; padding: 13px 15px; border-radius: 10px; margin-bottom: 18px; font-size: 14px; }
        .btn { background: #7C4D2B; color: #FFFFFF; border: none; padding: 12px 20px; border-radius: 8px; font-size: 14px; font-weight: 600; cursor: pointer; box-shadow: 0 4px 12px rgba(124, 77, 43, 0.20); transition: background-color 0.15s ease, transform 0.15s ease; }
        .btn:hover { background: #633B1F; transform: translateY(-1px); }
        .alert-success { background: #ECFDF5; border: 1px solid #A7F3D0; color: #065F46; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Kuota & Pembelian Sertifikat</h1>
        <div style="display:flex;gap:14px;align-items:center;">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ url('/') }}">← Kembali ke Beranda</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <h2>Status Kuota Akun ({{ $user->name }})</h2>
        <p style="color:#6F5B4D; font-size:13px; margin-top:4px;">
            Setiap akun mendapatkan {{ $freeLimit }} kuota gratis. Sertifikat berikutnya dikenakan biaya Rp{{ number_format($pricePerCertificate, 0, ',', '.') }} per sertifikat.
        </p>

        <div class="quota-grid">
            <div class="quota-box">
                <small>Kuota Gratis Terpakai</small>
                <strong>{{ $freeUsed }} / {{ $freeLimit }}</strong>
            </div>
            <div class="quota-box">
                <small>Sisa Kuota Tambahan</small>
                <strong>{{ $paidRemaining }}</strong>
            </div>
            <div class="quota-box">
                <small>Total Kuota Siap Pakai</small>
                <strong>{{ $totalAvailableQuota }}</strong>
            </div>
        </div>
    </div>

    <div class="card">
        <h2>Beli Kuota Tambahan</h2>
        <p style="color:#6F5B4D; font-size:13px; margin-top:4px;">
            Tarif: <strong>Rp{{ number_format($pricePerCertificate, 0, ',', '.') }}</strong> per 1 sertifikat.
        </p>

        <form action="{{ route('user.subscription.buy') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="quantity">Jumlah Sertifikat Tambahan</label>
                <input id="quantity" type="number" name="quantity" min="1" max="10000" value="{{ old('quantity', 10) }}" required oninput="updateTotal()">
            </div>

            <div class="total-box" id="totalBox">
                Total Bayar: <strong>Rp20.000</strong> (10 sertifikat × Rp2.000)
            </div>

            <button type="submit" class="btn">Beli Kuota Sekarang</button>
        </form>
    </div>
</div>

<script>
    const pricePerCert = {{ $pricePerCertificate }};
    function updateTotal() {
        const qty = parseInt(document.getElementById('quantity').value || '0', 10);
        const safeQty = qty > 0 ? qty : 0;
        const total = safeQty * pricePerCert;
        const formatted = 'Rp' + total.toLocaleString('id-ID');
        document.getElementById('totalBox').innerHTML =
            `Total Bayar: <strong>${formatted}</strong> (${safeQty} sertifikat × Rp2.000)`;
    }
    updateTotal();
</script>
</body>
</html>

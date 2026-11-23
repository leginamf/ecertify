<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beli Kuota Sertifikat - Certify</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; margin: 0; padding: 0; }
        body { background: #f8fafc; color: #0f172a; padding: 32px 16px; }
        .container { max-width: 720px; margin: 0 auto; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .top-bar a { text-decoration: none; color: #2563eb; font-size: 14px; font-weight: bold; }
        .card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 24px; margin-bottom: 20px; }
        .quota-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 14px; }
        .quota-box { background: #f1f5f9; border-radius: 10px; padding: 14px; }
        .quota-box small { color: #64748b; font-size: 12px; display: block; }
        .quota-box strong { font-size: 20px; color: #172554; margin-top: 4px; display: block; }
        .form-group { margin-top: 16px; margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 6px; color: #334155; }
        input[type="number"] { width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 15px; }
        .total-box { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .btn { background: #2563eb; color: #fff; border: none; padding: 11px 18px; border-radius: 8px; font-size: 14px; font-weight: bold; cursor: pointer; }
        .btn:hover { background: #1d4ed8; }
        .alert-success { background: #dcfce7; color: #166534; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Kuota & Pembelian Sertifikat</h1>
        <a href="{{ url('/') }}">← Kembali ke Beranda</a>
    </div>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert-error">{{ $errors->first() }}</div>
    @endif

    <div class="card">
        <h2>Status Kuota Akun ({{ $user->name }})</h2>
        <p style="color:#64748b; font-size:13px; margin-top:4px;">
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
        <p style="color:#64748b; font-size:13px; margin-top:4px;">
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
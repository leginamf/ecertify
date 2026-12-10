<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saya - Certify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif; margin: 0; padding: 0; }
        body { background: #FAF7F2; color: #2B1D14; line-height: 1.5; }
        a { text-decoration: none; color: inherit; }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 8%;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #E6DCD0;
            position: sticky;
            top: 0;
            z-index: 30;
        }
        .logo { font-size: 26px; font-weight: 700; color: #7C4D2B; letter-spacing: -0.02em; }
        .menu { display: flex; align-items: center; gap: 22px; flex-wrap: wrap; }
        .menu a { font-size: 14px; font-weight: 500; color: #5C483B; transition: color 0.15s ease; }
        .menu a:hover, .menu a.is-active { color: #7C4D2B; font-weight: 700; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border-radius: 8px;
            background: #7C4D2B;
            color: #FFFFFF !important;
            border: 1px solid transparent;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(124, 77, 43, 0.18);
            transition: background-color 0.15s ease, transform 0.15s ease;
        }
        .btn:hover { background: #633B1F; transform: translateY(-1px); }
        .btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 8px;
            border: 1px solid #D6C7B7;
            background: #FFFFFF;
            color: #4B2B15 !important;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-outline:hover { background: #F6F0E8; border-color: #7C4D2B; }
        .btn-sm { padding: 7px 12px; font-size: 12px; border-radius: 7px; }

        .container { max-width: 1140px; margin: 36px auto 60px; padding: 0 24px; }

        .page-head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }
        .eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.6px;
            text-transform: uppercase;
            color: #7C4D2B;
            margin-bottom: 6px;
        }
        .page-head h1 { font-size: 28px; font-weight: 700; color: #241710; letter-spacing: -0.02em; }
        .page-head p { font-size: 14px; color: #6F5B4D; margin-top: 4px; }
        .head-actions { display: flex; gap: 10px; flex-wrap: wrap; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-top: 4px solid #7C4D2B;
            border-radius: 13px;
            padding: 18px 20px;
            box-shadow: 0 4px 16px rgba(62, 39, 25, 0.04);
        }
        .stat-card--amber { border-top-color: #A47148; }
        .stat-card--sand { border-top-color: #C2956B; }
        .stat-card--dark { border-top-color: #4B2B15; }
        .stat-label { font-size: 11.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #7C6659; }
        .stat-value { font-size: 28px; font-weight: 700; color: #241710; margin-top: 6px; }
        .stat-sub { font-size: 12px; color: #6F5B4D; margin-top: 4px; }

        .search-card {
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-radius: 13px;
            padding: 16px 20px;
            margin-bottom: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .search-form { display: flex; gap: 10px; flex: 1; min-width: 260px; align-items: center; }
        .search-form input[type="text"] {
            flex: 1;
            padding: 10px 14px;
            border: 1px solid #D6C7B7;
            border-radius: 8px;
            font-size: 13.5px;
            color: #2B1D14;
            background: #FFFFFF;
        }
        .search-form input:focus { outline: none; border-color: #7C4D2B; box-shadow: 0 0 0 3px #EFE5D8; }

        .panel {
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04);
            margin-bottom: 26px;
        }
        .panel-head {
            padding: 16px 22px;
            background: #FDFBF8;
            border-bottom: 1px solid #E6DCD0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .panel-head h2 { font-size: 16.5px; font-weight: 700; color: #241710; }
        .panel-head span { font-size: 12.5px; color: #7C6659; }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th {
            padding: 11px 16px;
            background: #F7F1E9;
            color: #6F5B4D;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #E6DCD0;
            white-space: nowrap;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #F0E8DE;
            font-size: 13.5px;
            color: #3E2A1E;
            vertical-align: middle;
        }
        tbody tr:hover { background: #FCF9F4; }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px; }
        .pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            background: #EFE5D8;
            color: #633B1F;
            font-size: 11.5px;
            font-weight: 600;
        }
        .action-row { display: flex; gap: 6px; justify-content: flex-end; flex-wrap: wrap; }
        .empty-cell { padding: 30px 18px; text-align: center; color: #8A7465; font-size: 13.5px; }

        .pagination-wrap { padding: 14px 20px; border-top: 1px solid #E6DCD0; background: #FDFBF8; }
        .pagination-wrap nav { position: static; background: transparent; border: 0; padding: 0; backdrop-filter: none; }

        .alert-error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13.5px;
        }
        .toast {
            position: fixed;
            right: 20px;
            bottom: 20px;
            background: #241710;
            color: #FFFFFF;
            padding: 11px 16px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.22);
            display: none;
            z-index: 60;
        }

        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 600px) {
            nav, .menu { justify-content: center; gap: 14px; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <a href="{{ route('home') }}" class="logo">Certify.</a>

    <div class="menu">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('dashboard') }}" class="is-active">Dashboard</a>
        <a href="{{ route('home') }}#templates">Buat Sertifikat</a>
        <a href="{{ route('user.settings.edit') }}">Pengaturan &amp; Instansi</a>
        <a href="{{ route('user.subscription.index') }}">Beli Kuota</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn" type="submit">Logout</button>
        </form>
    </div>
</nav>

<main class="container">
    <header class="page-head">
        <div>
            <p class="eyebrow">Dashboard Akun</p>
            <h1>Halo, {{ $user->name }}</h1>
            <p>
                @if ($user->organization_name)
                    Instansi aktif: <strong>{{ $user->organization_name }}</strong> ·
                @endif
                Pantau sisa kuota dan unduh ulang sertifikat yang pernah Anda terbitkan kapan saja.
            </p>
        </div>

        <div class="head-actions">
            <a href="{{ route('home') }}#templates" class="btn">+ Buat Sertifikat Baru</a>
            <a href="{{ route('user.subscription.index') }}" class="btn-outline">Beli Kuota</a>
            <a href="{{ route('user.settings.edit') }}" class="btn-outline">Profil Instansi</a>
        </div>
    </header>

    @if ($errors->any())
        <div class="alert-error" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <section class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Sisa Kuota Siap Pakai</div>
            <div class="stat-value">{{ $stats['total_available_quota'] }}</div>
            <div class="stat-sub">
                Gratis: {{ $stats['free_remaining'] }}/{{ $stats['free_limit'] }} · Tambahan: {{ $stats['paid_remaining'] }}
            </div>
        </div>

        <div class="stat-card stat-card--amber">
            <div class="stat-label">Total Kegiatan (Batch)</div>
            <div class="stat-value">{{ $stats['total_batches'] }}</div>
            <div class="stat-sub">Riwayat acara tersimpan</div>
        </div>

        <div class="stat-card stat-card--sand">
            <div class="stat-label">Total Sertifikat Terbit</div>
            <div class="stat-value">{{ $stats['total_certificates'] }}</div>
            <div class="stat-sub">Seluruh peserta terdaftar</div>
        </div>

        <div class="stat-card stat-card--dark">
            <div class="stat-label">Total Unduhan PDF</div>
            <div class="stat-value">{{ $stats['total_downloads'] }}</div>
            <div class="stat-sub">Akumulasi unduhan peserta</div>
        </div>
    </section>

    <section class="search-card">
        <form method="GET" action="{{ route('dashboard') }}" class="search-form">
            <input type="text"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari nama peserta, instansi, kegiatan, nomor sertifikat, atau kode verifikasi...">
            <button type="submit" class="btn">Cari</button>
            @if ($search !== '')
                <a href="{{ route('dashboard') }}" class="btn-outline">Reset</a>
            @endif
        </form>
        <div style="font-size: 12.5px; color: #6F5B4D;">
            Menampilkan arsip permanen dari database
        </div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Riwayat Kegiatan (Batch)</h2>
            <span>{{ $batches->total() }} kegiatan ditemukan</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama Kegiatan</th>
                        <th>Organisasi</th>
                        <th>Template</th>
                        <th>Peserta</th>
                        <th>Tanggal Dibuat</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($batches as $batch)
                        <tr>
                            <td>
                                <strong>{{ $batch->event_name ?: 'Tanpa Nama Kegiatan' }}</strong>
                                @if ($batch->event_date)
                                    <div style="font-size: 12px; color: #7C6659;">
                                        Tanggal acara: {{ $batch->event_date->format('d/m/Y') }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $batch->organization_name ?: '-' }}</td>
                            <td><span class="pill">{{ $batch->template }}</span></td>
                            <td><strong>{{ $batch->certificates_count }}</strong> peserta</td>
                            <td>{{ $batch->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="action-row">
                                    <a href="{{ route('dashboard.batches.preview', $batch) }}" class="btn-outline btn-sm">
                                        Preview &amp; Edit
                                    </a>
                                    @if ($batch->certificates_count > 0)
                                        <a href="{{ route('dashboard.batches.zip', $batch) }}" class="btn btn-sm">
                                            Unduh ZIP
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">
                                Belum ada kegiatan yang tersimpan. Klik <strong>+ Buat Sertifikat Baru</strong> untuk mulai membuat sertifikat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($batches->hasPages())
            <div class="pagination-wrap">
                {{ $batches->links() }}
            </div>
        @endif
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Daftar Sertifikat Terbit</h2>
            <span>{{ $certificates->total() }} sertifikat ditemukan</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No. Sertifikat</th>
                        <th>Nama Peserta</th>
                        <th>Asal Instansi</th>
                        <th>Kegiatan</th>
                        <th>Unduhan</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($certificates as $cert)
                        <tr>
                            <td class="mono">{{ $cert->certificate_number }}</td>
                            <td>
                                <strong>{{ $cert->recipient_name }}</strong>
                                <div class="mono" style="color: #7C6659;">Kode: {{ $cert->verification_code }}</div>
                            </td>
                            <td>{{ $cert->institution ?: '-' }}</td>
                            <td>{{ $cert->batch->event_name ?? '-' }}</td>
                            <td>{{ $cert->download_count }}x</td>
                            <td>
                                <div class="action-row">
                                    <a href="{{ route('certificates.signer', $cert->verification_code) }}"
                                       target="_blank"
                                       class="btn-outline btn-sm">
                                        Cek QR
                                    </a>
                                    <button type="button"
                                            class="btn-outline btn-sm"
                                            data-copy-url="{{ route('certificates.signer', $cert->verification_code) }}">
                                        Salin Link
                                    </button>
                                    <a href="{{ route('dashboard.certificates.download', $cert) }}"
                                       class="btn btn-sm">
                                        Unduh PDF
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">
                                Belum ada sertifikat terbit yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($certificates->hasPages())
            <div class="pagination-wrap">
                {{ $certificates->links() }}
            </div>
        @endif
    </section>
</main>

<div class="toast" id="copyToast">Link verifikasi berhasil disalin!</div>

<script>
    const toast = document.getElementById('copyToast');
    let toastTimer = null;

    document.querySelectorAll('[data-copy-url]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const url = btn.getAttribute('data-copy-url');
            if (!url) return;

            try {
                await navigator.clipboard.writeText(url);
                toast.style.display = 'block';
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => {
                    toast.style.display = 'none';
                }, 2200);
            } catch (e) {
                window.prompt('Salin link verifikasi berikut:', url);
            }
        });
    });
</script>
</body>
</html>

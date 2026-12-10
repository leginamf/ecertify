<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certify - Digital Certificate Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-page: #FAF7F2;
            --bg-surface: #FFFFFF;
            --bg-soft: #F6F0E8;
            --bg-accent-soft: #EFE5D8;
            --border-subtle: #E6DCD0;
            --text-primary: #2B1D14;
            --text-secondary: #6F5B4D;
            --brand: #7C4D2B;
            --brand-hover: #633B1F;
            --brand-accent: #9C6238;
            --gold-frame: #B88B4A;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body {
            background: var(--bg-page);
            color: var(--text-primary);
            -webkit-font-smoothing: antialiased;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-subtle);
            box-shadow: 0 2px 14px rgba(62, 39, 25, 0.04);
        }

        .logo {
            font-size: 27px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--brand);
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .menu a {
            text-decoration: none;
            color: #5C483B;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.18s ease;
        }

        .menu a:hover {
            color: var(--brand);
        }

        .btn {
            display: inline-block;
            padding: 11px 20px;
            border: none;
            border-radius: 8px;
            background: var(--brand);
            color: #FFFFFF !important;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(124, 77, 43, 0.20);
            transition: background-color 0.18s ease, transform 0.18s ease, box-shadow 0.18s ease;
        }

        .btn:hover {
            background: var(--brand-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(124, 77, 43, 0.26);
        }

        .btn-outline {
            border: 1px solid var(--brand);
            padding: 10px 19px;
            border-radius: 8px;
            color: var(--brand) !important;
            background: transparent;
            font-weight: 600;
            transition: background-color 0.18s ease;
        }

        .btn-outline:hover {
            background: var(--bg-soft);
        }

        .hero-greeting {
            margin: 0 0 10px;
            font-size: 40px;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--brand);
        }

        .hero {
            padding: 88px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }

        .hero-content {
            max-width: 570px;
        }

        .hero h1 {
            font-size: 48px;
            line-height: 1.2;
            margin-bottom: 22px;
            letter-spacing: -0.02em;
        }

        .hero h1 .title-word {
            display: inline-block;
            color: var(--text-primary);
            will-change: transform, opacity;
        }

        .hero h1 .title-accent {
            color: var(--brand);
        }

        .hero-content > p:not(.hero-greeting) {
            color: var(--text-secondary);
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .hero-image p {
            margin-bottom: 0;
            line-height: 1.4;
        }

        .hero-image {
            width: 470px;
            max-width: 100%;
            flex-shrink: 0;
            padding: 18px;
            background: var(--bg-accent-soft);
            border: 1px solid #DFCEBA;
            border-radius: 20px;
            box-shadow: 0 18px 40px rgba(92, 58, 33, 0.10);
        }

        .hero-template-frame {
            width: 100%;
            aspect-ratio: 1.414 / 1;
            border-radius: 12px;
            overflow: hidden;
            background: #FFFFFF;
            border: 1px solid #E2D5C5;
            box-shadow: 0 6px 18px rgba(62, 39, 25, 0.08);
        }

        .hero-template-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-template-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 12px;
            padding: 2px 4px 0;
        }

        .hero-template-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .hero-template-badge {
            flex-shrink: 0;
            padding: 4px 10px;
            border-radius: 999px;
            background: #FFFFFF;
            border: 1px solid #DFCEBA;
            color: var(--brand);
            font-size: 11px;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .hero-template-badge:hover {
            background: var(--brand);
            color: #FFFFFF;
            border-color: var(--brand);
        }

        .certificate-sample {
            width: 100%;
            height: 100%;
            padding: 10px;
            background: #F5F0E5;
        }

        .certificate-sample-inner {
            position: relative;
            width: 100%;
            height: 100%;
            padding: 8px;
            background: #FFFDF8;
            border: 1px solid #B99252;
        }

        .certificate-sample-layout {
            position: relative;
            display: flex;
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 16px 24px;
            border: 1px solid #E2D4B8;
            text-align: center;
            color: #2B1D14;
        }

        .sample-corner {
            position: absolute;
            width: 16px;
            height: 16px;
            border-color: #B99252;
            border-style: solid;
        }

        .sample-corner--tl { top: 7px; left: 7px; border-width: 1px 0 0 1px; }
        .sample-corner--tr { top: 7px; right: 7px; border-width: 1px 1px 0 0; }
        .sample-corner--bl { bottom: 7px; left: 7px; border-width: 0 0 1px 1px; }
        .sample-corner--br { bottom: 7px; right: 7px; border-width: 0 1px 1px 0; }

        .sample-brand {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 6px;
            color: #6F5B4D;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .sample-brand-mark {
            display: grid;
            width: 16px;
            height: 16px;
            place-items: center;
            border: 1px solid #B99252;
            border-radius: 50%;
            color: #9A7437;
            font-family: Georgia, serif;
            font-size: 9px;
        }

        .sample-eyebrow {
            color: #9A7437;
            font-size: 8px;
            font-weight: 700;
            letter-spacing: 2.2px;
        }

        .sample-title {
            margin: 4px 0 6px;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 16px;
            font-weight: 600;
            color: #2B1D14;
        }

        .sample-presented {
            font-size: 9px;
            color: #6F5B4D;
        }

        .sample-recipient {
            margin: 4px 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 20px;
            font-weight: 700;
            color: #2B1D14;
        }

        .sample-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            margin: 4px 0 6px;
        }

        .sample-divider::before,
        .sample-divider::after {
            content: "";
            width: 28px;
            height: 1px;
            background: #D7C49C;
        }

        .sample-divider span {
            width: 5px;
            height: 5px;
            margin: 0 6px;
            background: #B99252;
            transform: rotate(45deg);
        }

        .sample-desc {
            max-width: 82%;
            font-size: 8.5px;
            line-height: 1.45;
            color: #6F5B4D;
        }

        .sample-footer {
            display: flex;
            width: 100%;
            align-items: flex-end;
            justify-content: space-between;
            margin-top: 14px;
            padding: 0 8px;
        }

        .sample-sign {
            width: 44%;
            text-align: center;
        }

        .sample-sign-line {
            display: block;
            width: 100%;
            height: 1px;
            background: #C7B7A5;
            margin-bottom: 4px;
        }

        .sample-sign-name {
            display: block;
            font-size: 8.5px;
            font-weight: 700;
            color: #3E2C22;
        }

        .sample-sign-role {
            display: block;
            font-size: 7.5px;
            color: #8A7465;
        }

        .sample-qr {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .sample-qr-box {
            width: 28px;
            height: 28px;
            border: 1px solid #C7B7A5;
            border-radius: 4px;
            background:
                linear-gradient(90deg, #3E2C22 40%, transparent 40%, transparent 60%, #3E2C22 60%) 4px 4px / 20px 6px no-repeat,
                linear-gradient(90deg, transparent 25%, #3E2C22 25%, #3E2C22 50%, transparent 50%, transparent 75%, #3E2C22 75%) 4px 12px / 20px 6px no-repeat,
                linear-gradient(90deg, #3E2C22 30%, transparent 30%, transparent 55%, #3E2C22 55%) 4px 20px / 20px 4px no-repeat;
            background-color: #FFFFFF;
        }

        .sample-qr span {
            font-size: 6.5px;
            font-weight: 700;
            letter-spacing: 1px;
            color: #8A7465;
        }

        .trial {
            background: #F3EAE0;
            border-top: 1px solid var(--border-subtle);
            border-bottom: 1px solid var(--border-subtle);
            padding: 28px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .trial h3 {
            margin-bottom: 6px;
            color: var(--text-primary);
            font-size: 19px;
        }

        .trial p {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .trial strong {
            color: var(--brand);
        }

        .template-section {
            padding: 75px 8%;
            text-align: center;
        }

        .template-section h2 {
            font-size: 30px;
            margin-bottom: 12px;
            color: var(--text-primary);
            letter-spacing: -0.015em;
        }

        .subtitle {
            color: var(--text-secondary);
            margin-bottom: 40px;
        }

        .templates {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .template-card {
            background: var(--bg-surface);
            padding: 16px;
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            text-align: left;
            box-shadow: 0 4px 18px rgba(62, 39, 25, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .template-card:hover {
            border-color: #C9B29B;
            box-shadow: 0 12px 28px rgba(62, 39, 25, 0.08);
        }

        .template-preview {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 8px;
            background: var(--bg-soft);
            border: 1px solid #EDE3D7;
        }

        .preview-inner {
            background: #FFFFFF;
            width: 100%;
            height: 100%;
            border: 4px double var(--gold-frame);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #3E271B;
        }

        .preview-inner strong {
            font-size: 12px;
            margin-bottom: 8px;
            color: var(--brand);
        }

        .preview-inner small {
            font-size: 8px;
            color: var(--text-secondary);
        }

        .template-card h3 {
            font-size: 16px;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        .template-card p {
            color: var(--text-secondary);
            font-size: 12px;
            line-height: 1.5;
            margin-bottom: 18px;
        }

        .choose {
            display: block;
            text-align: center;
            padding: 11px;
            background: var(--brand);
            color: #FFFFFF;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: background-color 0.18s ease;
        }

        .choose:hover {
            background: var(--brand-hover);
        }

        .features {
            padding: 75px 8%;
            background: var(--bg-surface);
            border-top: 1px solid var(--border-subtle);
            text-align: center;
        }

        .features h2 {
            font-size: 28px;
            color: var(--text-primary);
            letter-spacing: -0.015em;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 35px;
        }

        .feature-card {
            padding: 26px;
            background: #FDFBF8;
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            text-align: left;
            box-shadow: 0 4px 16px rgba(62, 39, 25, 0.04);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .feature-card:hover {
            border-color: #C9B29B;
            box-shadow: 0 10px 26px rgba(62, 39, 25, 0.07);
        }

        .feature-card h3 {
            color: var(--brand);
            font-size: 17px;
        }

        .feature-card p {
            color: var(--text-secondary);
            line-height: 1.7;
            font-size: 14px;
            margin-top: 12px;
        }

        footer {
            text-align: center;
            padding: 26px;
            background: var(--bg-page);
            border-top: 1px solid var(--border-subtle);
            color: var(--text-secondary);
            font-size: 13px;
        }

        @media(max-width: 900px) {
            .templates {
                grid-template-columns: repeat(2, 1fr);
            }

            .hero {
                flex-direction: column;
            }

            .hero-image {
                width: 100%;
            }
        }

        @media(max-width: 600px) {
            nav, .menu {
                flex-wrap: wrap;
                justify-content: center;
            }

            .hero h1 {
                font-size: 35px;
            }

            .templates, .feature-list {
                grid-template-columns: 1fr;
            }

            .trial {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        html.lenis, html.lenis body {
            height: auto;
        }

        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }

        .lenis.lenis-stopped {
            overflow: hidden;
        }
    </style>
</head>

<body>

<nav>
    <div class="logo">Certify.</div>

    <div class="menu">
        <a href="/">Beranda</a>
        <a href="#templates">Template</a>
        <a href="#fitur">Fitur</a>

        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="#templates">Buat Sertifikat</a>
            <a href="{{ route('user.settings.edit') }}">Pengaturan & Instansi</a>
            <a href="{{ route('user.subscription.index') }}">Beli Kuota</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn" type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn">Daftar</a>
        @endauth
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        @auth
            <p class="hero-greeting">Halo, {{ Auth::user()->name }}</p>
        @endauth

        <h1 class="scroll-title">
            <span class="title-word">Buat</span>
            <span class="title-word">Sertifikat</span>
            <span class="title-word">Digital</span>
            <span class="title-word title-accent">Lebih Mudah.</span>
        </h1>

        <p>
            Kelola dan terbitkan sertifikat digital secara praktis.
            Pilih template, masukkan data peserta, dan hasilkan
            sertifikat dalam format PDF yang dilengkapi QR Code.
        </p>

        <a href="#templates" class="btn">Jelajahi Template →</a>
    </div>

    @php
        $featuredTemplate = $templates->first(fn ($tpl) => !empty($tpl->image_path)) ?? $templates->first();
    @endphp

    <div class="hero-image">
        <div class="hero-template-frame">
            @if ($featuredTemplate && !empty($featuredTemplate->image_path))
                <img src="{{ asset('storage/' . ltrim($featuredTemplate->image_path, '/')) }}"
                     alt="{{ $featuredTemplate->name }}">
            @else
                <div class="certificate-sample">
                    <div class="certificate-sample-inner">
                        <div class="certificate-sample-layout">
                            <span class="sample-corner sample-corner--tl"></span>
                            <span class="sample-corner sample-corner--tr"></span>
                            <span class="sample-corner sample-corner--bl"></span>
                            <span class="sample-corner sample-corner--br"></span>

                            <div class="sample-brand">
                                <span class="sample-brand-mark">C</span>
                                <span>CERTIFY</span>
                            </div>
                            <p class="sample-eyebrow">SERTIFIKAT PENGHARGAAN</p>
                            <h3 class="sample-title">Seminar Nasional Digital</h3>
                            <p class="sample-presented">Dengan bangga diberikan kepada</p>
                            <div class="sample-recipient">Ahmad Fauzi</div>
                            <div class="sample-divider"><span></span></div>
                            <p class="sample-desc">Atas partisipasi aktif sebagai peserta dalam kegiatan yang diselenggarakan.</p>

                            <div class="sample-footer">
                                <div class="sample-sign">
                                    <span class="sample-sign-line"></span>
                                    <span class="sample-sign-name">Budi Santoso, M.T.</span>
                                    <span class="sample-sign-role">Ketua Pelaksana</span>
                                </div>
                                <div class="sample-qr">
                                    <div class="sample-qr-box" aria-hidden="true"></div>
                                    <span>VERIFIKASI</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="hero-template-meta">
            <div class="hero-template-title">
                {{ $featuredTemplate->name ?? 'Preview Sertifikat Siap Pakai' }}
            </div>
            @if ($featuredTemplate)
                @auth
                    <a href="{{ route('certificates.create', $featuredTemplate->slug ?? $featuredTemplate->id) }}" class="hero-template-badge">
                        {{ $featuredTemplate->category ?: 'Pakai Template' }} →
                    </a>
                @else
                    <a href="#templates" class="hero-template-badge">
                        {{ $featuredTemplate->category ?: 'Lihat Template' }}
                    </a>
                @endauth
            @else
                <a href="#templates" class="hero-template-badge">Siap Cetak PDF</a>
            @endif
        </div>
    </div>
</section>

@auth
<section class="trial">
    <div>
        <h3>Selamat datang, {{ Auth::user()->name }}!</h3>
        <p>
            Kamu memiliki
            <strong>{{ $remaining }} sertifikat gratis</strong>
            yang tersedia.
        </p>
    </div>

    <a href="#templates" class="btn">Mulai Buat Sertifikat</a>
</section>
@else
<section class="trial">
    <div>
        <h3>Mulai dengan 5 Sertifikat Gratis!</h3>
        <p>Daftar sekarang dan coba layanan Certify.</p>
    </div>

    <a href="{{ route('register') }}" class="btn">
        Daftar Gratis
    </a>
</section>
@endauth

<section class="template-section" id="templates">
    <h2>Pilih Template Sertifikat</h2>

    <p class="subtitle">
        Temukan desain sertifikat yang sesuai dengan kebutuhan kegiatanmu.
    </p>

    <div class="templates">

        @forelse($templates as $template)
        <div class="template-card">

            <div class="template-preview" style="background: #F6F0E8; padding: 0; overflow: hidden;">
                @if(!empty($template->image_path))
                    <img src="{{ asset('storage/' . ltrim($template->image_path, '/')) }}"
                         alt="{{ $template->name }}"
                         style="width: 100%; height: 100%; object-fit: cover; display: block;">
                @else
                    <div class="preview-inner">
                        <strong>CERTIFICATE</strong>
                        <small>OF APPRECIATION</small>
                        <br>
                        <small>Participant Name</small>
                    </div>
                @endif
            </div>

            <h3>{{ $template->name }}</h3>

            <p>{{ $template->description ?? 'Deskripsi template belum tersedia.' }}</p>

            @auth
                <a class="choose"
                   href="{{ route('certificates.create', $template->slug ?? $template->id) }}">
                    Pilih Template
                </a>
            @else
                <a class="choose" href="{{ route('login') }}">
                    Login untuk Memilih
                </a>
            @endauth

        </div>
        @empty
            <p style="grid-column: 1 / -1; color: #6F5B4D;">
                Belum ada template aktif. Aktifkan template melalui dashboard admin.
            </p>
        @endforelse

    </div>
</section>

<section class="features" id="fitur">
    <h2>Fitur Certify</h2>

    <div class="feature-list">

        <div class="feature-card">
            <h3>Template Sertifikat</h3>
            <p>
                Berbagai desain sertifikat yang bisa dipilih
                sesuai kebutuhan kegiatan.
            </p>
        </div>

        <div class="feature-card">
            <h3>Generate Massal</h3>
            <p>
                Buat sertifikat untuk banyak peserta
                dalam satu proses.
            </p>
        </div>

        <div class="feature-card">
            <h3>QR Code Verification</h3>
            <p>
                Memudahkan pemeriksaan data sertifikat
                melalui QR Code.
            </p>
        </div>

    </div>
</section>

<footer>
    © 2026 Certify. Digital Certificate Platform.
</footer>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.13.0/dist/ScrollTrigger.min.js"></script>
<script type="module">
    import Lenis from 'https://cdn.jsdelivr.net/npm/lenis@1.3.19/dist/lenis.mjs';
    import { animate, hover, inView } from 'https://cdn.jsdelivr.net/npm/motion@12.23.24/+esm';

    gsap.registerPlugin(ScrollTrigger);

    const lenis = new Lenis({
        duration: 1.15,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        smoothWheel: true,
        wheelMultiplier: 0.9,
    });

    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (event) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (!target) return;
            event.preventDefault();
            lenis.scrollTo(target, { offset: -20, duration: 1.2 });
        });
    });

    gsap.from('.scroll-title .title-word', {
        scrollTrigger: {
            trigger: '.scroll-title',
            start: 'top 78%',
            end: 'top 28%',
            scrub: 1,
        },
        opacity: 0,
        y: 45,
        rotateX: 35,
        transformOrigin: 'bottom center',
        stagger: 0.14,
    });

    gsap.from('.hero-image', {
        scrollTrigger: {
            trigger: '.hero',
            start: 'top 80%',
        },
        opacity: 0,
        x: 50,
        scale: 0.96,
        duration: 0.9,
        ease: 'power3.out',
    });

    inView('.template-card, .feature-card', (element) => {
        animate(element,
            { opacity: [0, 1], y: [36, 0], scale: [0.97, 1] },
            { duration: 0.65, ease: [0.22, 1, 0.36, 1] }
        );
    }, { amount: 0.22 });

    document.querySelectorAll('.template-card, .feature-card').forEach((card) => {
        hover(card, (element) => {
            animate(element, { y: -8, scale: 1.018 }, { duration: 0.28, ease: 'easeOut' });
            return () => animate(element, { y: 0, scale: 1 }, { duration: 0.28, ease: 'easeOut' });
        });
    });
</script>
</body>
</html>

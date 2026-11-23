<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certify - Digital Certificate Platform</title>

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

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 8%;
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #2563eb;
        }

        .menu {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .menu a {
            text-decoration: none;
            color: #334155;
            font-size: 14px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 7px;
            background: #2563eb;
            color: white !important;
        }

        .btn-outline {
            border: 1px solid #2563eb;
            padding: 11px 19px;
            border-radius: 7px;
            color: #2563eb !important;
        }

        .hero-greeting {
        margin: 0 0 8px;
        font-size: 40px;
        font-weight: 700;
        color: #2563eb;
        }

        .hero {
            padding: 90px 8%;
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
        }

        .hero h1 .title-word {
            display: inline-block;
            color: #172554;
            will-change: transform, opacity;
        }

        .hero h1 .title-accent {
            color: #2563eb;
        }

        .hero p {
            color: #64748b;
            line-height: 1.8;
            margin-bottom: 28px;
        }

        .hero-image {
            width: 380px;
            padding: 35px;
            background: #dbeafe;
            border-radius: 18px;
        }

        .certificate {
            background: white;
            padding: 45px 20px;
            border: 5px double #c5a253;
            text-align: center;
            color: #1e3a8a;
        }

        .certificate h2 {
            margin: 20px 0;
        }

        .trial {
            background: #eff6ff;
            padding: 25px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .trial h3 {
            margin-bottom: 8px;
        }

        .trial p {
            color: #64748b;
            font-size: 14px;
        }

        .template-section {
            padding: 75px 8%;
            text-align: center;
        }

        .template-section h2 {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 40px;
        }

        .templates {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 22px;
        }

        .template-card {
            background: white;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            text-align: left;
        }

        .template-preview {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 6px;
        }

        .preview-inner {
            background: white;
            width: 100%;
            height: 100%;
            border: 4px double #c5a253;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #1e3a8a;
        }

        .preview-inner strong {
            font-size: 12px;
            margin-bottom: 8px;
        }

        .preview-inner small {
            font-size: 8px;
        }

        .template-card h3 {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .template-card p {
            color: #64748b;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .choose {
            display: block;
            text-align: center;
            padding: 11px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
        }

        .choose:hover {
            background: #1d4ed8;
        }

        .features {
            padding: 70px 8%;
            background: white;
            text-align: center;
        }

        .feature-list {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 35px;
        }

        .feature-card {
            padding: 25px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            text-align: left;
        }

        .feature-card p {
            color: #64748b;
            line-height: 1.7;
            font-size: 14px;
            margin-top: 12px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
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

    <div class="hero-image">
        <div class="certificate">
            <h3>CERTIFICATE</h3>
            <small>OF APPRECIATION</small>
            <br><br>
            <small>Presented to</small>
            <h2>Participant Name</h2>
            <small>For participating in the event</small>
            <br><br>
            <small>Authorized Signature</small>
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

        @php
            $templates = [
                [
                    'slug' => 'elegant-gold',
                    'name' => 'Elegant Gold',
                    'description' => 'Desain elegan dengan sentuhan emas.',
                    'background' => '#fef3c7',
                    'border' => '#c5a253'
                ],
                [
                    'slug' => 'modern-blue',
                    'name' => 'Modern Blue',
                    'description' => 'Desain modern dan profesional.',
                    'background' => '#dbeafe',
                    'border' => '#2563eb'
                ],
                [
                    'slug' => 'academic-green',
                    'name' => 'Academic Green',
                    'description' => 'Cocok untuk pendidikan dan pelatihan.',
                    'background' => '#dcfce7',
                    'border' => '#15803d'
                ],
                [
                    'slug' => 'classic-black',
                    'name' => 'Classic Black',
                    'description' => 'Tampilan sederhana dan formal.',
                    'background' => '#e5e7eb',
                    'border' => '#374151'
                ]
            ];
        @endphp

        @foreach($templates as $template)
        <div class="template-card">

            <div class="template-preview"
                 style="background: {{ $template['background'] }}">

                <div class="preview-inner"
                     style="border-color: {{ $template['border'] }}">

                    <strong>CERTIFICATE</strong>
                    <small>OF APPRECIATION</small>
                    <br>
                    <small>Participant Name</small>
                </div>

            </div>

            <h3>{{ $template['name'] }}</h3>

            <p>{{ $template['description'] }}</p>

            @auth
                <a class="choose"
                   href="{{ route('certificates.create', $template['slug']) }}">
                    Pilih Template
                </a>
            @else
                <a class="choose" href="{{ route('login') }}">
                    Login untuk Memilih
                </a>
            @endauth

        </div>
        @endforeach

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

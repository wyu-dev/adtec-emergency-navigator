<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EvacNav ADTEC — Muat turun aplikasi amaran kebakaran asrama</title>
    <meta name="description" content="Aplikasi Android untuk penghuni asrama ADTEC JTM Kampus Kuantan. Siren amaran walaupun mod senyap, pemasa berkumpul dan kompas ke zon berkumpul.">
    <meta name="theme-color" content="#0F1A24">
    <meta property="og:title" content="EvacNav ADTEC — Aplikasi amaran kebakaran asrama">
    <meta property="og:description" content="Siren amaran, pemasa berkumpul dan kompas ke zon berkumpul untuk penghuni asrama ADTEC Kuantan.">
    <meta property="og:image" content="{{ asset('images/landing/screen-drill.jpg') }}">
    <link rel="icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --night: #0F1A24;
            --panel: #16243A;
            --line: #24364F;
            --exit: #00A651;
            --exit-deep: #007A3D;
            --glow: #C8F169;
            --alarm: #E3262B;
            --paper: #EEF2F5;
            --muted: #8FA3B5;
            --radius-lg: 18px;
            --radius-sm: 8px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--night);
            color: var(--paper);
            font-family: 'Barlow', system-ui, sans-serif;
            font-size: 1.0625rem;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        img { max-width: 100%; display: block; }
        a { color: inherit; }
        :focus-visible { outline: 3px solid var(--glow); outline-offset: 3px; border-radius: 4px; }

        h1, h2, h3 {
            font-family: 'Barlow Condensed', 'Barlow', sans-serif;
            line-height: 1.05;
            letter-spacing: 0.005em;
        }
        h1 { font-size: clamp(2.4rem, 5.4vw, 4.1rem); font-weight: 800; }
        h2 { font-size: clamp(1.9rem, 3.6vw, 2.6rem); font-weight: 700; }
        h3 { font-size: 1.35rem; font-weight: 700; }
        p { max-width: 62ch; }

        .wrap { width: min(1120px, 100% - 40px); margin-inline: auto; }

        /* ── Header ─────────────────────────────── */
        .site-header { border-bottom: 1px solid var(--line); }
        .site-header .wrap {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; padding-block: 14px;
        }
        .brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .brand img { width: 36px; height: 36px; border-radius: 9px; }
        .brand strong { font-family: 'Barlow Condensed', sans-serif; font-size: 1.35rem; font-weight: 700; }
        .nav { display: flex; gap: 22px; font-size: 0.95rem; }
        .nav a { text-decoration: none; color: var(--muted); }
        .nav a:hover { color: var(--paper); }

        /* ── Hero ───────────────────────────────── */
        .hero { padding-block: 56px 40px; }
        .hero-grid {
            display: grid; grid-template-columns: 1.15fr 0.85fr;
            gap: 48px; align-items: center;
        }
        .hero h1 { margin-bottom: 18px; }
        .hero .lead { color: #C9D5E0; font-size: 1.15rem; margin-bottom: 30px; }

        /* Signature: exit-sign panel */
        .exit-sign {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: stretch;
            background: var(--exit);
            border-radius: var(--radius-sm);
            box-shadow: 0 0 0 4px var(--night), 0 0 0 6px var(--exit-deep), 0 18px 50px rgba(0, 166, 81, 0.28);
            overflow: hidden;
            max-width: 560px;
        }
        .exit-sign .pictogram {
            background: var(--exit-deep);
            display: grid; place-items: center;
            padding: 16px 18px;
        }
        .exit-sign .pictogram svg { width: 64px; height: 64px; }
        .exit-sign .body { padding: 18px 20px; display: flex; flex-direction: column; gap: 12px; }
        .exit-sign .label { font-family: 'Barlow Condensed', sans-serif; font-weight: 700; font-size: 1.15rem; color: #fff; }
        .btn-download {
            display: inline-flex; align-items: center; justify-content: center; gap: 12px;
            background: #fff; color: var(--exit-deep);
            font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 1.45rem;
            text-decoration: none; padding: 14px 22px; border-radius: var(--radius-sm);
            transition: transform 0.12s ease, background 0.2s;
        }
        .btn-download:hover { background: var(--glow); color: #0A3D20; }
        .btn-download:active { transform: scale(0.98); }
        .btn-download svg { width: 26px; height: 26px; flex-shrink: 0; }
        .btn-download .arrow { animation: nudge 1.6s ease-in-out infinite; }
        @keyframes nudge { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(3px); } }
        .exit-sign .meta { font-size: 0.9rem; color: #E7FFF1; }

        .qr-row { display: flex; align-items: center; gap: 18px; margin-top: 26px; }
        .qr-row img {
            width: 112px; height: 112px; background: #fff;
            border-radius: var(--radius-sm); padding: 6px; flex-shrink: 0;
        }
        .qr-row p { color: var(--muted); font-size: 0.98rem; }
        .qr-row strong { color: var(--paper); display: block; font-weight: 600; }

        .phone {
            justify-self: center;
            width: min(320px, 100%);
            border-radius: 34px;
            padding: 10px;
            background: #0A121B;
            border: 1px solid #2B3F5C;
            box-shadow: 0 30px 80px rgba(227, 38, 43, 0.22), 0 10px 30px rgba(0, 0, 0, 0.5);
        }
        .phone img { border-radius: 26px; width: 100%; aspect-ratio: 786 / 1600; object-fit: cover; object-position: top; }

        /* ── Drill sequence ─────────────────────── */
        section { padding-block: 64px; }
        .section-intro { margin-bottom: 36px; }
        .section-intro p { color: var(--muted); margin-top: 10px; }

        .drill {
            display: grid; grid-template-columns: 0.8fr 1.2fr; gap: 48px; align-items: start;
        }
        .drill .shot {
            border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--line);
            position: sticky; top: 24px;
        }
        .timeline { list-style: none; counter-reset: step; display: grid; gap: 0; }
        .timeline li {
            counter-increment: step;
            display: grid; grid-template-columns: 56px 1fr; gap: 18px;
            padding-bottom: 30px; position: relative;
        }
        .timeline li::before {
            content: counter(step);
            width: 44px; height: 44px; border-radius: 50%;
            display: grid; place-items: center;
            font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 1.35rem;
            background: var(--panel); border: 2px solid var(--line); color: var(--paper);
        }
        .timeline li:first-child::before { background: var(--alarm); border-color: var(--alarm); color: #fff; }
        .timeline li:last-child::before { background: var(--exit); border-color: var(--exit); color: #fff; }
        .timeline li:not(:last-child)::after {
            content: ''; position: absolute; left: 21px; top: 50px; bottom: 6px;
            width: 2px; background: var(--line);
        }
        .timeline h3 { margin-bottom: 6px; margin-top: 8px; }
        .timeline p { color: #C2CFDB; }

        /* ── Install guide ──────────────────────── */
        .install { background: #132131; border-block: 1px solid var(--line); }
        .install-grid { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 48px; align-items: start; }
        .steps { list-style: none; counter-reset: inst; display: grid; gap: 14px; }
        .steps li {
            counter-increment: inst;
            background: var(--panel); border: 1px solid var(--line); border-radius: 12px;
            padding: 18px 20px 18px 70px; position: relative;
        }
        .steps li::before {
            content: counter(inst);
            position: absolute; left: 20px; top: 18px;
            width: 34px; height: 34px; border-radius: 8px;
            background: var(--exit); color: #fff;
            display: grid; place-items: center;
            font-family: 'Barlow Condensed', sans-serif; font-weight: 800; font-size: 1.2rem;
        }
        .steps h3 { font-size: 1.2rem; margin-bottom: 4px; }
        .steps p { color: #C2CFDB; font-size: 1rem; }
        .steps ul { margin: 8px 0 0 18px; color: #C2CFDB; font-size: 1rem; }
        .steps ul li { all: unset; display: list-item; margin-bottom: 2px; }
        .steps ul li::before { content: none; }
        .quote {
            display: inline-block; background: #0F1A24; border: 1px solid var(--line);
            border-radius: 5px; padding: 0 6px; font-weight: 600; color: var(--paper);
        }
        .install aside figure {
            border-radius: var(--radius-lg); overflow: hidden; border: 1px solid var(--line);
        }
        .install aside figcaption { color: var(--muted); font-size: 0.92rem; margin-top: 10px; }

        /* ── Phone brand tips ───────────────────── */
        .brands { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
        .brands div { padding: 18px 20px; border-bottom: 1px solid var(--line); }
        .brands div:nth-child(odd) { border-right: 1px solid var(--line); }
        .brands div:nth-last-child(-n+2) { border-bottom: none; }
        .brands strong { display: block; font-family: 'Barlow Condensed', sans-serif; font-size: 1.2rem; margin-bottom: 2px; }
        .brands span { color: #C2CFDB; font-size: 0.98rem; }

        /* ── FAQ ────────────────────────────────── */
        .faq { display: grid; gap: 10px; max-width: 820px; }
        .faq details { background: var(--panel); border: 1px solid var(--line); border-radius: 12px; }
        .faq summary {
            cursor: pointer; list-style: none; padding: 16px 20px;
            font-weight: 600; display: flex; justify-content: space-between; gap: 16px;
        }
        .faq summary::-webkit-details-marker { display: none; }
        .faq summary::after { content: '+'; font-size: 1.4rem; line-height: 1; color: var(--glow); }
        .faq details[open] summary::after { content: '–'; }
        .faq details p { padding: 0 20px 18px; color: #C2CFDB; }

        /* ── Closing CTA & footer ───────────────── */
        .closing { text-align: center; }
        .closing p { margin: 12px auto 26px; color: var(--muted); }
        .closing .btn-download { background: var(--exit); color: #fff; }
        .closing .btn-download:hover { background: var(--glow); color: #0A3D20; }

        footer { border-top: 1px solid var(--line); padding-block: 28px; color: var(--muted); font-size: 0.95rem; }
        footer .wrap { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 14px; }
        footer nav { display: flex; gap: 20px; flex-wrap: wrap; }
        footer a { text-decoration: none; }
        footer a:hover { color: var(--paper); }

        /* ── Responsive ─────────────────────────── */
        @media (max-width: 900px) {
            .hero-grid, .drill, .install-grid { grid-template-columns: 1fr; }
            .phone { order: -1; width: min(260px, 80%); }
            .drill .shot { position: static; max-width: 320px; }
            .nav { display: none; }
        }
        @media (max-width: 560px) {
            .brands { grid-template-columns: 1fr; }
            .brands div { border-right: none !important; border-bottom: 1px solid var(--line) !important; }
            .brands div:last-child { border-bottom: none !important; }
            .exit-sign { grid-template-columns: 1fr; }
            .exit-sign .pictogram { justify-content: start; padding: 12px 20px; }
            .exit-sign .pictogram svg { width: 44px; height: 44px; }
            .qr-row img { width: 96px; height: 96px; }
            .steps li { padding-left: 62px; }
        }
        @media (prefers-reduced-motion: reduce) {
            .btn-download .arrow { animation: none; }
            html { scroll-behavior: auto; }
        }
    </style>
</head>
<body>

<header class="site-header">
    <div class="wrap">
        <a class="brand" href="{{ route('app.download') }}">
            <img src="{{ asset('icons/icon-192.png') }}" alt="">
            <strong>EvacNav ADTEC</strong>
        </a>
        <nav class="nav" aria-label="Navigasi halaman">
            <a href="#latihan">Cara ia berfungsi</a>
            <a href="#pasang">Cara memasang</a>
            <a href="#soalan">Soalan lazim</a>
        </nav>
    </div>
</header>

<main>
    <!-- Hero -->
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <h1>Bila penggera berbunyi, telefon anda tunjuk jalan ke padang.</h1>
                <p class="lead">
                    Aplikasi Android untuk penghuni asrama ADTEC JTM Kampus Kuantan. Siren berbunyi walaupun telefon dalam mod senyap,
                    pemasa mengira masa berkumpul, dan anak panah membawa anda ke zon berkumpul.
                </p>

                <div class="exit-sign">
                    <div class="pictogram" aria-hidden="true">
                        <svg viewBox="0 0 64 64" fill="#fff" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="38" cy="9" r="6"/>
                            <path d="M30 18l10 3 6 9 7 2-1.6 5-9-2.6-3.2-4.6-3.4 9.2 7.2 6.4V58h-5.6V49l-8.4-7.2-4 9.6L12 49l2.4-5.2 7.2 3 6.4-17.2-4.2 1.8-3.2 7.6-5.2-2.2 4.4-10.2z"/>
                        </svg>
                    </div>
                    <div class="body">
                        <span class="label">Laluan keluar anda bermula di sini</span>
                        <a class="btn-download" href="{{ $apkUrl }}" rel="noopener">
                            <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 3v13M6 11l6 6 6-6M4 21h16"/>
                            </svg>
                            Muat turun APK
                        </a>
                        <span class="meta">Untuk Android 7.0 ke atas, saiz {{ $apkSize }}. Percuma.</span>
                    </div>
                </div>

                <div class="qr-row">
                    <img src="{{ asset('images/landing/qr-apk.png') }}" alt="Kod QR untuk memuat turun aplikasi EvacNav ADTEC">
                    <p>
                        <strong>Buka halaman ini di komputer?</strong>
                        Imbas kod QR dengan kamera telefon Android anda untuk terus memuat turun.
                    </p>
                </div>
            </div>

            <div class="phone">
                <img src="{{ asset('images/landing/screen-drill.jpg') }}"
                     alt="Skrin EvacNav semasa latihan kebakaran: siren berbunyi, pemasa 02:48 dan anak panah ke zon berkumpul">
            </div>
        </div>
    </section>

    <!-- Drill sequence -->
    <section id="latihan">
        <div class="wrap">
            <div class="section-intro">
                <h2>Apa yang berlaku semasa latihan kebakaran</h2>
                <p>Warden mencetuskan amaran dari pusat kawalan. Dalam beberapa saat, setiap telefon yang memasang EvacNav melalui empat langkah ini.</p>
            </div>

            <div class="drill">
                <figure class="shot">
                    <img src="{{ asset('images/landing/screen-standby.jpg') }}"
                         alt="Skrin utama EvacNav: kompas, jarak 1.4 km ke Padang ADTEC Kuantan dan butang sahkan keselamatan">
                </figure>

                <ol class="timeline">
                    <li>
                        <div>
                            <h3>Siren berbunyi kuat</h3>
                            <p>Telefon berbunyi dan bergetar walaupun dalam mod senyap, skrin terkunci atau aplikasi ditutup. Skrin menyala dengan amaran penuh.</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Pemasa berkumpul bermula</h3>
                            <p>Kiraan detik (biasanya 3 minit) dipaparkan. Semua telefon memaparkan baki masa yang sama kerana masa diambil terus dari pelayan.</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Ikut anak panah merah</h3>
                            <p>Kompas telefon menghala ke zon berkumpul dan menunjukkan jarak. Jika anda dalam bangunan, buka pelan tangga kecemasan.</p>
                        </div>
                    </li>
                    <li>
                        <div>
                            <h3>Sahkan anda selamat</h3>
                            <p>Sebaik tiba, tekan <span class="quote">Sahkan keselamatan</span>. Nama anda terus masuk ke senarai kehadiran warden, jadi tiada siapa perlu mencari anda.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <!-- Install guide -->
    <section id="pasang" class="install">
        <div class="wrap">
            <div class="section-intro">
                <h2>Cara memasang</h2>
                <p>EvacNav diedarkan terus oleh ADTEC Kuantan, bukan melalui Play Store. Android akan meminta kebenaran tambahan sekali sahaja.</p>
            </div>

            <div class="install-grid">
                <ol class="steps">
                    <li>
                        <h3>Muat turun fail APK</h3>
                        <p>Tekan butang muat turun di atas atau imbas kod QR. Google Drive akan dibuka; tekan ikon muat turun di bahagian atas. Jika Chrome bertanya sama ada mahu menyimpan fail, pilih <span class="quote">Muat turun juga</span>.</p>
                    </li>
                    <li>
                        <h3>Benarkan pemasangan dari pelayar</h3>
                        <p>Buka fail <span class="quote">evacnav-adtec.apk</span> dari notifikasi muat turun. Bila diminta, tekan <span class="quote">Tetapan</span> dan hidupkan <span class="quote">Benarkan dari sumber ini</span>, kemudian kembali.</p>
                    </li>
                    <li>
                        <h3>Pasang aplikasi</h3>
                        <p>Tekan <span class="quote">Pasang</span>. Jika Google Play Protect memaparkan amaran aplikasi tidak dikenali, pilih <span class="quote">Butiran lanjut</span> dan <span class="quote">Pasang juga</span>.</p>
                    </li>
                    <li>
                        <h3>Buka dan berikan kebenaran</h3>
                        <p>Kali pertama dibuka, terima semua permintaan berikut supaya siren boleh berbunyi tanpa gagal:</p>
                        <ul>
                            <li><strong>Lokasi</strong>: pilih "Semasa menggunakan apl" untuk kompas dan jarak.</li>
                            <li><strong>Notifikasi</strong>: benarkan untuk menerima amaran.</li>
                            <li><strong>Pengoptimuman bateri</strong>: pilih "Benarkan" supaya siren tidak disekat semasa telefon tidur.</li>
                            <li><strong>Paparan skrin penuh</strong> (Android 14 ke atas): hidupkan untuk EvacNav.</li>
                        </ul>
                    </li>
                    <li>
                        <h3>Pastikan telefon sudah berdaftar</h3>
                        <p>Butang hijau <span class="quote">Siren kecemasan aktif</span> muncul di skrin utama. Itu tandanya telefon anda akan menerima amaran seterusnya.</p>
                    </li>
                </ol>

                <aside>
                    <figure>
                        <img src="{{ asset('images/landing/screen-appinfo.jpg') }}"
                             alt="Maklumat aplikasi EvacNav ADTEC: notifikasi dibenarkan, kebenaran lokasi dan notifikasi">
                    </figure>
                    <figcaption>Semak di Tetapan &gt; Aplikasi &gt; EvacNav ADTEC. Notifikasi perlu "Dibenarkan" dan kebenaran perlu merangkumi Lokasi serta Notifikasi.</figcaption>
                </aside>
            </div>
        </div>
    </section>

    <!-- Phone brand tips -->
    <section>
        <div class="wrap">
            <div class="section-intro">
                <h2>Telefon tidak berbunyi semasa ujian?</h2>
                <p>Sesetengah jenama menutup aplikasi di latar belakang untuk menjimatkan bateri. Ubah tetapan ini sekali sahaja.</p>
            </div>
            <div class="brands">
                <div><strong>Samsung</strong><span>Tetapan &gt; Aplikasi &gt; EvacNav ADTEC &gt; Bateri &gt; pilih Tanpa had.</span></div>
                <div><strong>Xiaomi, Redmi, POCO</strong><span>Tetapan &gt; Aplikasi &gt; EvacNav ADTEC &gt; hidupkan Autostart, dan Penjimat bateri &gt; Tiada sekatan.</span></div>
                <div><strong>Oppo, realme, OnePlus</strong><span>Tetapan &gt; Bateri &gt; Penggunaan bateri apl &gt; EvacNav ADTEC &gt; benarkan aktiviti latar belakang dan auto-lancar.</span></div>
                <div><strong>Vivo, Huawei, Honor</strong><span>Tetapan &gt; Bateri &gt; Pelancaran apl &gt; EvacNav ADTEC &gt; urus secara manual dan hidupkan semua pilihan.</span></div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="soalan">
        <div class="wrap">
            <div class="section-intro">
                <h2>Soalan lazim</h2>
            </div>
            <div class="faq">
                <details>
                    <summary>Kenapa tidak ada di Play Store? Selamatkah fail ini?</summary>
                    <p>Aplikasi ini khusus untuk penghuni asrama ADTEC Kuantan, jadi ia diedarkan terus oleh pihak kolej dan ditandatangani secara digital. Ia hanya mengumpul data yang perlu untuk keselamatan anda. Butiran penuh ada dalam <a href="{{ route('privacy.policy') }}">dasar privasi</a>.</p>
                </details>
                <details>
                    <summary>Perlukah internet untuk menerima amaran?</summary>
                    <p>Ya. Telefon perlu disambung ke Wi-Fi asrama atau data mudah alih untuk menerima amaran. Kompas dan anak panah masih berfungsi tanpa internet selepas amaran diterima.</p>
                </details>
                <details>
                    <summary>Bagaimana untuk menghentikan siren?</summary>
                    <p>Tekan <span class="quote">Senyapkan siren</span> pada notifikasi atau <span class="quote">Bisukan audio</span> dalam aplikasi. Siren juga berhenti sendiri bila warden menamatkan amaran.</p>
                </details>
                <details>
                    <summary>Saya guna iPhone. Boleh guna juga?</summary>
                    <p>Aplikasi ini untuk Android sahaja. Pengguna iPhone boleh membuka <a href="{{ route('evacuation.client') }}">navigator web</a> di Safari untuk kompas dan pemasa, tetapi siren kuat semasa telefon terkunci hanya ada dalam aplikasi Android.</p>
                </details>
                <details>
                    <summary>Perlukah saya kemas kini aplikasi?</summary>
                    <p>Paparan dan kandungan dikemas kini secara automatik setiap kali aplikasi dibuka. Anda hanya perlu memuat turun APK baharu jika warden mengumumkannya.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- Closing -->
    <section class="closing">
        <div class="wrap">
            <h2>Pasang sebelum latihan seterusnya</h2>
            <p>Ambil masa dua minit sekarang supaya telefon anda bersedia bila penggera berbunyi.</p>
            <a class="btn-download" href="{{ $apkUrl }}" rel="noopener">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 3v13M6 11l6 6 6-6M4 21h16"/>
                </svg>
                Muat turun APK
            </a>
        </div>
    </section>
</main>

<footer>
    <div class="wrap">
        <span>EvacNav ADTEC, Unit Keselamatan ADTEC JTM Kampus Kuantan</span>
        <nav aria-label="Pautan kaki">
            <a href="{{ route('evacuation.client') }}">Navigator web</a>
            <a href="{{ route('privacy.policy') }}">Dasar privasi</a>
            <a href="{{ route('login') }}">Log masuk warden</a>
        </nav>
    </div>
</footer>

</body>
</html>

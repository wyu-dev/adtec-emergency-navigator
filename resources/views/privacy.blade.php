<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasar Privasi — EvacNav ADTEC Kuantan</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            background: #070a0f;
            color: #e2e8f0;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.65;
            padding: 24px 16px 48px;
        }
        .container {
            max-width: 720px;
            margin: 0 auto;
            background: #0f172a;
            border: 1px solid #1e293b;
            border-radius: 12px;
            padding: 24px 22px;
        }
        .back-link {
            display: inline-block;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }
        .back-link:hover { color: #f8fafc; }
        h1 { font-size: 1.4rem; color: #f8fafc; margin-bottom: 6px; }
        .updated { font-size: 0.8rem; color: #64748b; margin-bottom: 20px; }
        h2 { font-size: 1.05rem; color: #38bdf8; margin: 20px 0 8px; }
        p, li { font-size: 0.92rem; color: #cbd5e1; margin-bottom: 8px; }
        ul { padding-left: 20px; margin-bottom: 10px; }
        strong { color: #f8fafc; }
        code { background: #1e293b; padding: 2px 5px; border-radius: 4px; font-size: 0.85em; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('evacuation.client') }}" class="back-link">← Kembali ke Navigator</a>
        <h1>Dasar Privasi — EvacNav ADTEC Kuantan</h1>
        <div class="updated">Tarikh Kemas Kini Terakhir: 18 Disember 2026</div>

        <p>
            Aplikasi <strong>EvacNav ADTEC</strong> dibangunkan untuk kegunaan warga dan penghuni asrama
            <strong>ADTEC JTM Kampus Kuantan</strong> bagi tujuan navigasi pengungsian kecemasan dan latihan kebakaran (<em>fire drill</em>).
        </p>

        <h2>1. Maklumat Yang Dikumpul</h2>
        <ul>
            <li><strong>Lokasi (GPS):</strong> Digunakan secara masa nyata di dalam peranti untuk mengira jarak dan arah ke Zon Berkumpul. Koordinat lokasi hanya dihantar ke server apabila anda menekan butang <strong>Sahkan Keselamatan (Check-In)</strong>.</li>
            <li><strong>Maklumat Check-In Keselamatan:</strong> Nama, No. Kad Pengenalan/Matrik (pilihan), status keselamatan (<em>Selamat</em>, <em>Cedera Ringan</em>, atau <em>Perlu Bantuan</em>), dan ID peranti rawak (<code>device_id</code>) untuk rekod bancian warden keselamatan.</li>
            <li><strong>Token Notifikasi (FCM / Web Push):</strong> Token peranti daripada Google Firebase Cloud Messaging disimpan bagi membolehkan amaran kecemasan dan siren dihantar walaupun aplikasi ditutup.</li>
            <li><strong>Sensor Peranti (Kompas):</strong> Diproses sepenuhnya di dalam telefon dan tidak dihantar ke server.</li>
        </ul>

        <h2>2. Kebenaran Peranti</h2>
        <ul>
            <li><strong>Lokasi:</strong> Untuk navigasi arah ke zon berkumpul.</li>
            <li><strong>Notifikasi &amp; Full-Screen Intent:</strong> Untuk memaparkan amaran kecemasan segera.</li>
            <li><strong>Pengecualian Bateri &amp; Audio/Getaran:</strong> Untuk memastikan siren dapat berbunyi kuat walaupun telefon dalam mod senyap.</li>
        </ul>

        <h2>3. Perkongsian &amp; Penyimpanan Data</h2>
        <p>
            Data check-in dan token notifikasi disimpan di server sistem EvacNav ADTEC Kuantan. Kami <strong>tidak menjual atau berkongsi</strong> data anda kepada pihak ketiga untuk tujuan pengiklanan. Perkhidmatan pihak ketiga yang digunakan hanyalah <strong>Google Firebase Cloud Messaging (FCM)</strong> untuk penghantaran notifikasi.
        </p>

        <h2>4. Hubungi Kami</h2>
        <p>
            Sekiranya terdapat pertanyaan mengenai dasar privasi ini atau permintaan pemadaman rekod, sila hubungi pihak pengurusan keselamatan / pentadbir sistem <strong>ADTEC JTM Kampus Kuantan</strong>.
        </p>
    </div>
</body>
</html>

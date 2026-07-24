<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kebijakan Privasi dan Disclaimer {{ $appName }} untuk aplikasi pendamping kesehatan mental siswa.">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#ec4899">

    <title>Kebijakan Privasi & Disclaimer - {{ $appName }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">

    <style>
        :root {
            color-scheme: light;
            --bg: #f8fafc;
            --panel: #ffffff;
            --ink: #0f172a;
            --muted: #475569;
            --soft: #e2e8f0;
            --pink: #ec4899;
            --indigo: #4f46e5;
            --blue: #2563eb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                linear-gradient(135deg, rgba(236, 72, 153, 0.08), transparent 32rem),
                linear-gradient(315deg, rgba(37, 99, 235, 0.08), transparent 34rem),
                var(--bg);
            color: var(--ink);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            line-height: 1.7;
        }

        a {
            color: var(--indigo);
            font-weight: 700;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .shell {
            width: min(100% - 2rem, 960px);
            margin: 0 auto;
        }

        .topbar {
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(12px);
        }

        .topbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 0;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            color: var(--ink);
            font-weight: 900;
            letter-spacing: 0;
        }

        .brand-mark {
            display: inline-flex;
            width: 2.25rem;
            height: 2.25rem;
            align-items: center;
            justify-content: center;
            border-radius: 0.65rem;
            background: linear-gradient(135deg, var(--pink), var(--indigo));
            color: white;
            font-weight: 900;
        }

        .nav-link {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .hero {
            padding: 4.5rem 0 2.25rem;
        }

        .eyebrow {
            margin: 0 0 0.75rem;
            color: var(--pink);
            font-size: 0.78rem;
            font-weight: 900;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        h1 {
            max-width: 760px;
            margin: 0;
            font-size: clamp(2.35rem, 8vw, 4.6rem);
            line-height: 1.05;
            letter-spacing: 0;
        }

        .lead {
            max-width: 760px;
            margin: 1.25rem 0 0;
            color: var(--muted);
            font-size: 1.08rem;
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
            margin: 2rem 0 0;
        }

        .summary-item {
            border: 1px solid var(--soft);
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.78);
            padding: 1rem;
        }

        .summary-label {
            margin: 0;
            color: var(--muted);
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .summary-value {
            margin: 0.2rem 0 0;
            font-weight: 800;
        }

        .content {
            margin: 2rem 0 4rem;
            border: 1px solid var(--soft);
            border-radius: 0.75rem;
            background: var(--panel);
            box-shadow: 0 24px 80px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        section {
            padding: 2rem;
            border-top: 1px solid var(--soft);
        }

        section:first-child {
            border-top: 0;
        }

        h2 {
            margin: 0 0 0.75rem;
            font-size: 1.35rem;
            line-height: 1.25;
            letter-spacing: 0;
        }

        p {
            margin: 0.6rem 0 0;
            color: var(--muted);
        }

        ul {
            margin: 0.75rem 0 0;
            padding-left: 1.25rem;
            color: var(--muted);
        }

        li + li {
            margin-top: 0.4rem;
        }

        .notice {
            border-left: 4px solid var(--pink);
            background: #fff1f7;
            padding: 1rem 1.1rem;
            color: #831843;
        }

        .notice p {
            color: #831843;
        }

        .footer {
            padding: 2rem 0 3rem;
            color: #64748b;
            font-size: 0.92rem;
        }

        @media (max-width: 720px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .hero {
                padding-top: 3rem;
            }

            section {
                padding: 1.35rem;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="shell topbar-inner">
            <a class="brand" href="{{ url('/') }}" aria-label="Kembali ke beranda {{ $appName }}">
                <span class="brand-mark">M</span>
                <span>{{ $appName }}</span>
            </a>
            <a class="nav-link" href="{{ url('/') }}">Beranda</a>
        </div>
    </header>

    <main class="shell">
        <div class="hero">
            <p class="eyebrow">Kebijakan Privasi & Disclaimer</p>
            <h1>Perlindungan data pengguna {{ $appName }}</h1>
            <p class="lead">
                Halaman ini menjelaskan bagaimana {{ $appName }} mengakses, mengumpulkan, menggunakan, menyimpan, dan membagikan data pengguna pada aplikasi pendamping kesehatan mental siswa.
            </p>

            <div class="summary" aria-label="Ringkasan kebijakan">
                <div class="summary-item">
                    <p class="summary-label">Terakhir diperbarui</p>
                    <p class="summary-value">{{ $lastUpdated }}</p>
                </div>
                <div class="summary-item">
                    <p class="summary-label">Cakupan</p>
                    <p class="summary-value">Aplikasi Android, API, dan dashboard admin</p>
                </div>
                <div class="summary-item">
                    <p class="summary-label">Kontak Support</p>
                    <p class="summary-value">
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a><br>
                        <span style="font-size: 0.85rem; color: var(--muted); font-weight: 500;">Telp: {{ $contactPhone }}</span>
                    </p>
                </div>
            </div>
        </div>

        <article class="content">
            <section>
                <h2>1. Informasi yang kami kumpulkan</h2>
                <p>{{ $appName }} hanya mengumpulkan data yang diperlukan untuk menjalankan fitur pendampingan kesehatan mental siswa dan administrasi sekolah. Kami berkomitmen untuk melindungi data pribadi dan sensitif Anda sesuai dengan standar keamanan Google Play Store.</p>
                <ul>
                    <li><strong>Data Akun & Identitas:</strong> Nama lengkap, email, sekolah, kelas, peran pengguna (siswa/guru), dan inisial avatar.</li>
                    <li><strong>Data Kesehatan Mental (Sensitif):</strong> Pilihan mood harian, tingkat energi, tingkat stres, catatan jurnal pribadi, dan hasil screening DASS-21 (skor depresi, kecemasan, dan stres).</li>
                    <li><strong>Data Aktivitas:</strong> Riwayat penggunaan fitur, streak aktivitas, dan interaksi dalam komunitas (postingan dan like).</li>
                    <li><strong>Informasi Perangkat & Teknis:</strong> Alamat IP, jenis perangkat, sistem operasi, token autentikasi (untuk keamanan login), dan log aplikasi untuk perbaikan bug.</li>
                </ul>
            </section>

            <section>
                <h2>2. Cara kami menggunakan data</h2>
                <p>Data yang dikumpulkan digunakan untuk:</p>
                <ul>
                    <li>Menyediakan layanan inti aplikasi (jurnal mood, screening, edukasi).</li>
                    <li>Memberikan rekomendasi kesehatan mental yang dipersonalisasi.</li>
                    <li>Memungkinkan guru BK/Konselor sekolah melakukan pemantauan dan intervensi dini bagi siswa yang membutuhkan bantuan.</li>
                    <li>Mengirimkan notifikasi penting terkait aktivitas akun.</li>
                    <li>Meningkatkan fungsionalitas aplikasi dan menjaga keamanan sistem dari akses tidak sah.</li>
                </ul>
            </section>

            <section>
                <h2>3. Pembagian dan Keamanan Data</h2>
                <p>Kami <strong>tidak menjual</strong> data pribadi Anda kepada pihak ketiga. Data Anda hanya dibagikan secara terbatas kepada:</p>
                <ul>
                    <li><strong>Sekolah (Guru BK/Konselor):</strong> Hanya untuk tujuan pendampingan kesehatan mental siswa.</li>
                    <li><strong>Penyedia Layanan Teknis:</strong> Layanan hosting (Cloud) dan database yang kami gunakan untuk menyimpan data secara aman.</li>
                    <li><strong>Kepatuhan Hukum:</strong> Jika diwajibkan oleh undang-undang atau perintah pengadilan yang sah.</li>
                </ul>
                <p>Kami menerapkan enkripsi data, mekanisme hashing untuk kata sandi, dan protokol keamanan API (Laravel Sanctum) untuk memastikan data Anda tetap aman.</p>
            </section>

            <section>
                <h2>4. Hak Pengguna & Penghapusan Data</h2>
                <p>Sesuai dengan kebijakan Google Play, kami memberikan kontrol penuh kepada Anda atas data Anda:</p>
                <ul>
                    <li><strong>Akses & Koreksi:</strong> Anda dapat melihat dan mengubah profil Anda langsung melalui aplikasi.</li>
                    <li><strong>Penghapusan Konten:</strong> Anda dapat menghapus catatan mood atau postingan komunitas kapan saja.</li>
                    <li><strong>Penghapusan Akun:</strong> Anda berhak meminta penghapusan akun secara permanen beserta seluruh data terkait.</li>
                </ul>
                <div class="notice">
                    <p><strong>Permintaan Penghapusan Data:</strong> Untuk menghapus akun dan data Anda, silakan hubungi kami melalui email <strong><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></strong> atau WhatsApp ke <strong>{{ $contactPhone }}</strong> dengan subjek "Permintaan Penghapusan Akun {{ $appName }}". Data akan dihapus dalam waktu maksimal 7 hari kerja setelah verifikasi.</p>
                </div>
            </section>

            <section>
                <h2>5. Disclaimer & Batasan Layanan</h2>
                <p>{{ $appName }} adalah alat bantu pendampingan, <strong>bukan pengganti</strong> bantuan profesional medis atau psikologis. Hasil screening DASS-21 bersifat indikasi awal dan tidak boleh dijadikan sebagai diagnosis klinis tunggal.</p>
                <p>Jika Anda atau seseorang yang Anda kenal sedang dalam krisis atau bahaya, segera hubungi layanan darurat setempat atau pihak sekolah.</p>
            </section>

            <section>
                <h2>6. Hubungi Kami</h2>
                <p>Jika Anda memiliki pertanyaan mengenai Kebijakan Privasi ini, silakan hubungi tim dukungan kami:</p>
                <p style="background: var(--bg); padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--soft);">
                    <strong>Email:</strong> <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a><br>
                    <strong>WhatsApp/Telp:</strong> {{ $contactPhone }}<br>
                    <strong>Alamat:</strong> Layanan Operasional Mentari Mental Health
                </p>
            </section>
        </article>
    </main>

    <footer class="shell footer">
        <p>&copy; {{ date('Y') }} {{ $appName }}. Kebijakan ini berlaku untuk layanan {{ $appName }} yang disediakan melalui aplikasi mobile, API, dan dashboard admin.</p>
    </footer>
</body>
</html>

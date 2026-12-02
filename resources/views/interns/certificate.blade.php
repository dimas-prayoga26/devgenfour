@use('App\Models\Intern')
{{--
    Sertifikat Magang DEVGENFOUR, A4 landscape.

    The certificate keeps the template's own stylesheet: its layout is drawn at a fixed 1123 × 794 px (A4 landscape
    at 96 dpi) and printed without margins, so it fits exactly one page when saved as a PDF from Chromium.
    Tailwind only styles the toolbar, which is hidden when printing.
--}}
@php
    $displayName = mb_strtoupper(trim($intern->name));
    $nameLength = mb_strlen($displayName);
    $nameFontSize = match (true) {
        $nameLength <= 20 => 41.7,
        $nameLength <= 26 => 36,
        $nameLength <= 32 => 30,
        default => 25,
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Sertifikat Magang {{ $intern->number }} - {{ $intern->name }}</title>
<link rel="icon" type="image/png" href="{{ asset('Logo/logo_icon.png') }}">
@vite('resources/css/app.css')
<style>
    @font-face { font-family: 'Plus Jakarta Sans'; font-weight: 400; src: url('{{ asset('sertifikat/fonts/PlusJakartaSans-Regular.ttf') }}') format('truetype'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-weight: 500; src: url('{{ asset('sertifikat/fonts/PlusJakartaSans-Medium.ttf') }}') format('truetype'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-weight: 600; src: url('{{ asset('sertifikat/fonts/PlusJakartaSans-SemiBold.ttf') }}') format('truetype'); }
    @font-face { font-family: 'Plus Jakarta Sans'; font-weight: 700; src: url('{{ asset('sertifikat/fonts/PlusJakartaSans-Bold.ttf') }}') format('truetype'); }

    @page { size: A4 landscape; margin: 0; }

    html, body {
        background: #E9ECEF;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .sertifikat {
        position: relative;
        width: 1123px;
        height: 794px;
        margin: 24px auto;
        overflow: hidden;
        background: #FFFFFF;
        font-family: 'Plus Jakarta Sans', 'Segoe UI', Arial, sans-serif;
        color: #1E2226;
        box-shadow: 0 4px 24px rgba(0, 0, 0, .12);
    }

    .abs { position: absolute; white-space: nowrap; line-height: 1; }
    .center { left: 0; width: 100%; text-align: center; }
    .dekorasi { position: absolute; left: 0; top: 0; width: 1123px; height: 794px; }

    /* ===== Header ===== */
    .logo { position: absolute; left: 82px; top: 67px; width: 195px; }

    .perusahaan { right: 72px; text-align: right; }
    .perusahaan.nama-cv {
        top: 88px; font-size: 11.7px; font-weight: 700;
        letter-spacing: .24em; margin-right: -.24em;
    }
    .perusahaan.tagline {
        top: 106.4px; font-size: 12px; font-weight: 400; color: #5B656F;
        letter-spacing: .02em;
    }
    .perusahaan.garis {
        position: absolute; right: 72px; top: 127.5px;
        width: 36px; height: 2px; background: #36C0E8;
    }

    /* ===== Judul ===== */
    .judul {
        top: 200px; font-size: 39.9px; font-weight: 700;
        letter-spacing: .15em; color: #1E2226;
    }
    .sub-judul {
        top: 251px; font-size: 12px; font-weight: 500; color: #1A8FDC;
        letter-spacing: .263em;
    }
    .nomor {
        top: 279px; font-size: 10.3px; color: #5B656F;
        letter-spacing: .1em;
    }
    .selamat {
        top: 317.4px; font-size: 13.2px; font-weight: 600; color: #36C0E8;
        letter-spacing: .2em;
    }
    .pengantar { top: 340.6px; font-size: 13.1px; color: #1E2226; }

    /* ===== Nama penerima ===== */
    .penerima { top: 385.8px; }
    .penerima span {
        display: inline-block;
        min-width: 316px;
        padding: 0 26px 12.9px;
        border-bottom: 2px solid #1A8FDC;
        font-weight: 700;
        letter-spacing: .03em;
        line-height: 1;
        color: #1E2226;
    }

    /* ===== Isi ===== */
    .isi {
        position: absolute; top: 468.4px; left: 50%; margin-left: -395px;
        width: 790px; text-align: center;
        font-size: 13px; line-height: 21.5px; color: #3A424B;
    }
    .isi p + p { margin-top: 9.9px; }
    .isi strong { font-weight: 700; color: #1E2226; }

    /* ===== Tanda tangan ===== */
    .ttd { position: absolute; top: 0; left: 791px; width: 220px; text-align: center; }
    .ttd .abs { left: 0; width: 100%; }
    .ttd .kota     { top: 589.4px; font-size: 11.7px; color: #484D51; }
    .ttd .jabatan  { top: 607.9px; font-size: 12.25px; font-weight: 600; }
    .ttd-img       { position: absolute; left: 766.8px; top: 625.7px; width: 264.6px; }
    .ttd .garis-ttd {
        position: absolute; left: 0; top: 693.6px; width: 100%;
        height: 0; border-top: 1.3px solid #1E2226;
    }
    .ttd .nama-ttd { top: 704.8px; font-size: 13.1px; font-weight: 700; }
    .ttd .jabatan-ttd {
        top: 726px; font-size: 10.4px; font-weight: 500; color: #1A8FDC;
        letter-spacing: .11em; text-indent: .11em;
    }

    /* ===== QR verifikasi ===== */
    .qr-box {
        position: absolute; left: 72.6px; top: 670.8px;
        width: 67.4px; height: 67.4px; padding: 5px;
        background: #FFFFFF; border: 1.2px solid #D7DCE0;
    }
    .qr-box img { display: block; width: 100%; height: 100%; }
    .verifikasi { left: 152.6px; }
    .verifikasi.label {
        top: 687.4px; font-size: 10.2px; font-weight: 700;
        letter-spacing: .18em; color: #1E2226;
    }
    .verifikasi.ket { top: 704px; font-size: 10.5px; color: #5B656F; }
    .verifikasi.garis {
        position: absolute; top: 720.8px;
        width: 24px; height: 2px; background: #36C0E8;
    }

    @media print {
        html, body { background: #FFFFFF; }
        .sertifikat { margin: 0; box-shadow: none; }
    }
</style>
</head>
<body>
<div class="sticky top-0 z-10 flex flex-wrap items-center justify-between gap-3 border-b border-line bg-white px-4 py-3 font-sans text-navy print:hidden">
    <a href="{{ route('interns.verify', $intern) }}" class="text-[13px] font-semibold text-muted transition-colors hover:text-brand">← Halaman verifikasi</a>
    <div class="flex items-center gap-4">
        <p class="hidden text-[12px] text-muted md:block">Pilih tujuan "Simpan sebagai PDF" untuk mengunduh sertifikat.</p>
        <button type="button" onclick="window.print()" class="cursor-pointer rounded-md bg-brand px-4 py-2.5 text-[13px] font-bold text-white transition hover:bg-[#096b96]">Cetak / Simpan PDF</button>
    </div>
</div>

<div class="overflow-x-auto print:overflow-visible">
<div class="sertifikat">
    <img class="dekorasi" src="{{ asset('sertifikat/img/dekorasi.svg') }}" alt="">

    {{-- Header --}}
    <img class="logo" src="{{ asset('sertifikat/img/logo-devgenfour.png') }}" alt="DEVGENFOUR">
    <div class="abs perusahaan nama-cv">CV DEVGENFOUR</div>
    <div class="abs perusahaan tagline">Smart, Fast and Innovative</div>
    <div class="perusahaan garis"></div>

    {{-- Judul --}}
    <div class="abs center judul">SERTIFIKAT MAGANG</div>
    <div class="abs center sub-judul">CERTIFICATE OF INTERNSHIP COMPLETION</div>
    <div class="abs center nomor">No. Sertifikat: {{ $intern->number }}</div>

    <div class="abs center selamat">SELAMAT DAN SUKSES!</div>
    <div class="abs center pengantar">Dengan bangga, CV DEVGENFOUR memberikan sertifikat ini kepada:</div>

    {{-- Nama penerima --}}
    <div class="abs center penerima">
        <span style="font-size: {{ $nameFontSize }}px;">{{ $displayName }}</span>
    </div>

    {{-- Isi --}}
    <div class="isi">
        <p>
            Atas keberhasilan menyelesaikan program magang di DEVGENFOUR pada divisi
            <strong>{{ mb_strtoupper(trim($intern->division)) }}</strong>, selama periode<br>
            <strong>{{ Intern::formatDate($intern->start_date) }}</strong> hingga <strong>{{ Intern::formatDate($intern->end_date) }}</strong>.
        </p>
        <p>
            Sebagai bentuk apresiasi atas dedikasi, kontribusi, profesionalisme, dan semangat belajar yang telah ditunjukkan selama<br>
            program magang berlangsung.
        </p>
    </div>

    {{-- QR verifikasi --}}
    <div class="qr-box">
        <img src="{{ $qrCode }}" alt="QR verifikasi sertifikat">
    </div>
    <div class="abs verifikasi label">VERIFIKASI SERTIFIKAT</div>
    <div class="abs verifikasi ket">Pindai kode QR untuk memverifikasi keaslian sertifikat ini.</div>
    <div class="verifikasi garis"></div>

    {{-- Tanda tangan --}}
    <img class="ttd-img" src="{{ asset('sertifikat/img/ttd-direktur.png') }}" alt="Tanda tangan Direktur">
    <div class="ttd">
        <div class="abs kota">Indramayu, {{ Intern::formatDate($intern->issue_date) }}</div>
        <div class="abs jabatan">Direktur DEVGENFOUR</div>
        <div class="garis-ttd"></div>
        <div class="abs nama-ttd">SOFYAN MAULANA</div>
        <div class="abs jabatan-ttd">DIREKTUR</div>
    </div>
</div>
</div>
</body>
</html>

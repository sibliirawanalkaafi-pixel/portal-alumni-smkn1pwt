<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>SKL Digital - {{ $student->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; line-height: 1.5; margin: 28px; }
        .header { border-bottom: 3px double #111827; padding-bottom: 10px; margin-bottom: 20px; }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: middle; }
        .header-logo-left { width: 90px; text-align: left; }
        .header-logo-right { width: 90px; text-align: right; }
        .header-center { text-align: center; padding: 0 8px; }
        .header h1 { font-size: 16px; margin: 0; text-transform: uppercase; }
        .header p { margin: 2px 0; font-size: 11px; color: #374151; }
        .title { text-align: center; margin: 18px 0; }
        .title h2 { font-size: 14px; text-decoration: underline; margin: 0; }
        .title p { margin: 4px 0 0; font-size: 11px; }
        table.info { width: 100%; border-collapse: collapse; margin: 16px 0; }
        table.info td { padding: 4px 6px; vertical-align: top; }
        .status-box { border: 2px solid #047857; background: #ecfdf5; color: #065f46; text-align: center; padding: 10px; font-size: 15px; font-weight: bold; margin: 18px 0; }
        .footer { width: 100%; margin-top: 28px; }
        .footer td { vertical-align: top; }
        .qr-wrap { text-align: left; }
        .sign-wrap { text-align: right; position: relative; }
        .verify-note { font-size: 9px; color: #4b5563; margin-top: 6px; }
    </style>
</head>
<body>
@php
    $siteSettings = \App\Models\SchoolSetting::allMap();
    $schoolLogoPath = public_path('images/logo-smkn1-purwokerto-kop.png');
    $jatengLogoPath = public_path('images/logo-jateng.png');
    $schoolLogoBase64 = file_exists($schoolLogoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($schoolLogoPath)) : null;
    $jatengLogoBase64 = file_exists($jatengLogoPath) ? 'data:image/png;base64,'.base64_encode(file_get_contents($jatengLogoPath)) : null;
@endphp
    <div class="header">
        <table class="header-table">
            <tr>
                <td class="header-logo-left">
                    @if ($schoolLogoBase64)
                        <img src="{{ $schoolLogoBase64 }}" height="76" style="width: auto; height: 76px;" alt="Logo {{ $siteSettings['school_name'] }}">
                    @endif
                </td>
                <td class="header-center">
                    <h1>{{ $siteSettings['school_name'] }}</h1>
                    <p>{{ $siteSettings['school_tagline'] }}</p>
                    <p>Surat Keterangan Lulus Resmi &mdash; Terverifikasi QR Digital</p>
                </td>
                <td class="header-logo-right">
                    @if ($jatengLogoBase64)
                        <img src="{{ $jatengLogoBase64 }}" height="84" style="width: auto; height: 84px;" alt="Lambang Provinsi Jawa Tengah">
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="title">
        <h2>SURAT KETERANGAN LULUS</h2>
        <p>Nomor: {{ $record->skl_number ?? 'SKL/'.$record->graduation_year.'/'.$record->id }}</p>
    </div>

    <p>Kepala SMK Negeri 1 Purwokerto menerangkan bahwa peserta didik berikut:</p>

    <table class="info">
        <tr><td width="32%">Nama Lengkap</td><td width="3%">:</td><td><strong>{{ $student->name }}</strong></td></tr>
        <tr><td>NISN</td><td>:</td><td>{{ $student->nisn ?? '-' }}</td></tr>
        <tr><td>Kompetensi Keahlian</td><td>:</td><td>{{ $major->name }} ({{ $major->code }})</td></tr>
        <tr><td>Tahun Kelulusan</td><td>:</td><td>{{ $record->graduation_year }}</td></tr>
        @if ($record->predicate)
            <tr><td>Predikat</td><td>:</td><td>{{ $record->predicate }}</td></tr>
        @endif
    </table>

    <div class="status-box">
        DINYATAKAN: {{ strtoupper($record->graduation_status->label()) }}
    </div>

    <p>Surat Keterangan Lulus ini berlaku sebagai pengganti sementara ijazah resmi dan keabsahannya dapat diverifikasi langsung melalui pemindaian QR Code di bawah ini.</p>

    <table class="footer">
        <tr>
            <td width="55%" class="qr-wrap">
                <img src="{{ $qrSvgBase64 }}" width="110" height="110" alt="QR Verifikasi SKL">
                <div class="verify-note">
                    Kode Verifikasi: <strong>{{ $record->verification_code }}</strong><br>
                    URL Verifikasi: {{ $verifyUrl }}
                </div>
            </td>
            <td width="45%" class="sign-wrap">
                <p>Ditetapkan pada {{ ($record->published_at ?? now())->format('d M Y') }}<br>Kepala Sekolah,</p>
                @if ($stampBase64)
                    <img src="{{ $stampBase64 }}" height="55" alt="Stempel">
                @endif
                @if ($signatureBase64)
                    <img src="{{ $signatureBase64 }}" height="55" alt="TTD">
                @else
                    <br><br>
                @endif
                <p><strong>{{ $siteSettings['principal_name'] }}</strong></p>
            </td>
        </tr>
    </table>
</body>
</html>

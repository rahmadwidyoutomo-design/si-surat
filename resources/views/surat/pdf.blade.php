<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $surat->nomor_surat }}</title>
    <style>
        @page { margin: 2.5cm 3cm 2.5cm 3cm; }
        body {
            font-family: 'Times New Roman', serif;
            font-size: 12pt;
            line-height: 1.5;
            color: #000;
            margin: 0;
            padding: 0;
        }

        /* KOP SURAT */
        .kop-wrapper {
            width: 100%;
            border-bottom: 4px solid #000;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }
        .kop-table td {
            vertical-align: middle;
            padding: 0;
        }
        .kop-logo {
            width: 75px;
            text-align: center;
        }
        .kop-logo img {
            width: 65px;
            height: 65px;
        }
        .kop-text {
            text-align: center;
            padding-left: 10px;
        }
        .kop-text .kabupaten {
            font-size: 13pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 0.5px;
        }
        .kop-text .kecamatan {
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }
        .kop-text .desa {
            font-size: 16pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            letter-spacing: 1px;
        }
        .kop-text .alamat {
            font-size: 9pt;
            margin: 2px 0 0 0;
        }
        .kop-text .kontak {
            font-size: 9pt;
            margin: 0;
        }

        /* JUDUL SURAT */
        .judul-surat {
            text-align: center;
            margin: 20px 0 25px 0;
        }
        .judul-surat .judul {
            font-size: 12pt;
            font-weight: bold;
            text-decoration: underline;
            text-transform: uppercase;
            margin: 0;
        }
        .judul-surat .nomor {
            font-size: 11pt;
            margin: 3px 0 0 0;
        }

        /* BODY SURAT */
        .body-surat {
            text-align: justify;
            margin: 0;
        }
        .body-surat p {
            margin: 0 0 10px 0;
            text-indent: 40px;
        }
        .body-surat .no-indent {
            text-indent: 0;
        }

        /* DATA TABLE */
        .data-table {
            margin: 10px 0 10px 40px;
            border-collapse: collapse;
        }
        .data-table td {
            padding: 2px 8px 2px 0;
            vertical-align: top;
            font-size: 12pt;
        }
        .data-table .label {
            width: 140px;
        }
        .data-table .separator {
            width: 15px;
            text-align: center;
        }

        /* PENUTUP */
        .penutup {
            text-align: justify;
            text-indent: 40px;
            margin: 15px 0 0 0;
        }

        /* TTD */
        .ttd-wrapper {
            margin-top: 30px;
            width: 100%;
        }
        .ttd-content {
            float: right;
            text-align: center;
            width: 220px;
        }
        .ttd-content .tempat-tgl {
            margin: 0 0 5px 0;
            font-size: 11pt;
        }
        .ttd-content .jabatan {
            margin: 0 0 70px 0;
            font-size: 11pt;
        }
        .ttd-content .nama {
            font-weight: bold;
            text-decoration: underline;
            margin: 0;
            font-size: 11pt;
        }
        .ttd-content .nip {
            font-size: 10pt;
            margin: 2px 0 0 0;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

    {{-- KOP SURAT --}}
    <div class="kop-wrapper">
        <table class="kop-table">
            <tr>
                @if($setting->logo)
                <td class="kop-logo">
                    <img src="{{ public_path('storage/' . $setting->logo) }}" alt="Logo">
                </td>
                @endif
                <td class="kop-text">
                    <p class="kabupaten">Pemerintah {{ $setting->nama_kabupaten }}</p>
                    <p class="kecamatan">Kecamatan {{ $setting->nama_kecamatan }}</p>
                    <p class="desa">Desa {{ $setting->nama_desa }}</p>
                    <p class="alamat">{{ $setting->alamat_desa }}@if($setting->kode_pos) Kode Pos {{ $setting->kode_pos }}@endif</p>
                    @if($setting->telepon || $setting->email_desa)
                    <p class="kontak">@if($setting->telepon)Telepon: {{ $setting->telepon }}@endif @if($setting->telepon && $setting->email_desa) | @endif @if($setting->email_desa)Email: {{ $setting->email_desa }}@endif</p>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    {{-- JUDUL SURAT --}}
    <div class="judul-surat">
        <p class="judul">{{ $surat->category->nama_kategori ?? 'Surat Keterangan' }}</p>
        <p class="nomor">Nomor: {{ $surat->nomor_surat }}</p>
    </div>

    {{-- BODY SURAT --}}
    <div class="body-surat">
        @foreach($bodyParagraphs as $paragraph)
            @if(str_contains($paragraph, ':') && (str_contains($paragraph, 'Nama') || str_contains($paragraph, 'NIK') || str_contains($paragraph, 'Alamat') || str_contains($paragraph, 'Jenis') || str_contains($paragraph, 'Tempat') || str_contains($paragraph, 'Bangsa') || str_contains($paragraph, 'Pekerjaan') || str_contains($paragraph, 'NIM')))
                @php
                    $parts = explode(':', $paragraph, 2);
                @endphp
                <table class="data-table">
                    <tr>
                        <td class="label">{{ trim($parts[0]) }}</td>
                        <td class="separator">:</td>
                        <td>{{ trim($parts[1] ?? '') }}</td>
                    </tr>
                </table>
            @elseif(trim($paragraph) !== '')
                <p>{{ $paragraph }}</p>
            @endif
        @endforeach
    </div>

    {{-- PENUTUP --}}
    @if($penutup)
    <p class="penutup">{{ $penutup }}</p>
    @endif

    {{-- TANDA TANGAN --}}
    <div class="ttd-wrapper clearfix">
        <div class="ttd-content">
            <p class="tempat-tgl">{{ $setting->nama_desa }}, {{ $tanggalSurat }}</p>
            <p class="jabatan">{{ $setting->jabatan_ttd }}</p>
            <p class="nama">{{ $setting->nama_kepala_desa }}</p>
            @if($setting->nip_kepala_desa)
            <p class="nip">NIP. {{ $setting->nip_kepala_desa }}</p>
            @endif
        </div>
    </div>

</body>
</html>

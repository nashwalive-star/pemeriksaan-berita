<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Berita Acara Pemeriksaan Barang</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12px;
            line-height: 1.6;
        }

        .header {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .form-code {
            text-align: right;
            font-size: 10px;
        }

        .text-justify {
            text-align: justify;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid #000;
        }

        th,
        td {
            padding: 6px;
            font-size: 11px;
        }

        .no-border {
            border: none !important;
        }

        .signature {
            margin-top: 40px;
            width: 100%;
        }

        .signature img {
            width: 140px;
        }
    </style>
</head>
<body>

    <div class="form-code">FR-SAP-09</div>

    <div class="header">
        BERITA ACARA PEMERIKSAAN BARANG<br>
        Nomor : {{ $beritaAcara->nomor_berita_acara }}
    </div>

    <p class="text-justify">
        @php
            use Carbon\Carbon;

            Carbon::setLocale('id');

            $hari = Carbon::parse($beritaAcara->tanggal_penyelesaian)->translatedFormat('l');
            $tanggal = Carbon::parse($beritaAcara->tanggal_penyelesaian)->translatedFormat('d F Y');

            Carbon::setLocale('id');
            $tanggalTtd = $signature
                ? Carbon::parse($signature->created_at)->translatedFormat('d F Y')
                : '-';
        @endphp
        Pada hari ini <strong>{{ $hari }}</strong> tanggal <strong>{{ $tanggal }}</strong>,
        kami yang bertandatangan di bawah ini selaku
        Tim/Panitia Pemeriksa Pengadaan Barang dan Jasa
        telah melaksanakan pemeriksaan barang dan jasa
        berdasarkan SPK Nomor {{ $beritaAcara->nomor_kontrak }}
        dengan rincian sebagai berikut:
    </p>

    <p class="text-justify">
        Nama Pekerjaan : <strong>{{ $beritaAcara->nama_pekerjaan }}</strong><br>
        Nilai Kontrak : <strong>Rp {{ number_format($beritaAcara->nominal_pembayaran, 0, ',', '.') }}</strong>
    </p>
    <p><strong>NAMA BARANG YANG DIPERIKSA</strong></p>
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Barang</th>
                <th width="20%">Volume / Jumlah</th>
                <th width="30%">Kondisi (Baik / Lengkap / Kurang)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($beritaAcara->productLists as $product)
                <tr>
                    <td align="center">{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td align="center">{{ $product->quantity }}</td>
                    <td>{{ $product->condition }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p class="text-justify" style="margin-top:10px;">
        Kesimpulan dari hasil pemeriksaan tersebut adalah bahwa
        barang dan jasa yang dipesan telah diterima dalam kondisi
        <strong>baik, lengkap, dan sesuai</strong> dengan persyaratan
        yang ditetapkan dalam SPK Nomor {{ $beritaAcara->nomor_kontrak }}.
    </p>
    <p class="text-justify">
        Demikian Berita Acara Pemeriksaan Barang ini dibuat
        untuk dipergunakan sebagaimana mestinya.
    </p>
    <div class="signature">
        <table class="no-border">
            <tr class="no-border">
                <td class="no-border" width="60%"></td>
                <td class="no-border" align="center">
                    <p>Disetujui Oleh,</p>
                    @if($signature && $signature->signature_path)
                        <img src="{{ public_path('storage/' . $signature->signature_path) }}">
                    @endif
                    <p>
                        <strong>{{ $signature->user->name ?? '-' }}</strong><br>
                        {{ $tanggalTtd }}
                    </p>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
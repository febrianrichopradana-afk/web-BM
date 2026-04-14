<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Surat Permohonan Sewa Alat Berat</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            margin: 40px;
        }

        .text-end {
            text-align: right;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th {
            background-color: #ffff99;
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .signature {
            margin-top: 60px;
            text-align: left;
        }

        @page {
            size: 210mm 330mm;
            margin: 2cm;
        }

        @media print {
            body {
                margin: 2cm;
            }

            table,
            p,
            div {
                page-break-inside: avoid;
            }

            .table tr {
                page-break-inside: avoid;
                page-break-after: auto;
            }

            .signature {
                page-break-before: avoid;
            }
        }
    </style>
</head>

<body>

    <div class="text-end">
        Pasuruan, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
    </div>

    <table>
        <tr>
            <td>Nomor</td>
            <td>: -</td>
        </tr>
        <tr>
            <td>Sifat</td>
            <td>: Biasa</td>
        </tr>
        <tr>
            <td>Perihal</td>
            <td>: Permohonan Sewa Alat Berat</td>
        </tr>
    </table>

    <br>
    <p>Yth. Kepala Dinas Bina Marga dan Bina Konstruksi<br>
        Kabupaten Pasuruan<br>
        di<br>
        Tempat</p>

    <p>Dengan hormat,</p>

    <p>
        <strong>Nama</strong> : {{ $data->nama }}<br>
        <strong>Alamat</strong> : {{ $data->alamat }}<br>
        <strong>No. HP</strong> : {{ $data->NoHp }}<br>
    </p>

    <p>Sehubungan dengan adanya pekerjaan konstruksi di {{ $data->alamat_pekerjaan }}, Jenis Pekerjaan :<strong>{{ $data->tujuan }}</strong>.</p>

    <p>dengan ini kami mengajukan permohonan
    <strong>SEWA ALAT BERAT</strong> dengan rincian sebagai berikut:</p>

    @php
        $alat = is_array($data->alat_berat) ? $data->alat_berat : json_decode($data->alat_berat, true);
    @endphp

    <table class="table">
        <thead>
            <tr>
                <th>Jenis</th>
                <th>Merk / Type</th>
                <th>Kapasitas</th>
                <th>Jumlah</th>
                <th>Satuan</th>
            </tr>
        </thead>
        <tbody>
            @if (!empty($alat) && is_array($alat))
                @foreach ($alat as $item)
                    <tr>
                        <td>{{ $item['unit'] ?? '-' }}</td>
                        <td>{{ $item['merek'] ?? '-' }}</td>
                        <td>{{ $item['kapasitas'] ?? '-' }}</td>
                        <td>{{ $item['jumlah'] ?? '-' }}</td>
                        <td>Unit</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5">Tidak ada data peralatan.</td>
                </tr>
            @endif
        </tbody>
    </table>

    <p>
        Rencana peminjaman akan dilakukan mulai tanggal
        <strong>{{ \Carbon\Carbon::parse($data->tanggal_mulai)->translatedFormat('d F Y') }}</strong>
        sampai dengan
        <strong>{{ \Carbon\Carbon::parse($data->tanggal_selesai)->translatedFormat('d F Y') }}</strong>.
    </p>

    <p>Demikian permohonan ini kami sampaikan, atas perhatian dan kerjasamanya diucapkan terima kasih.</p>

    <div class="signature">
        Hormat kami,<br><br><br><br>
        ({{ $data->nama }})
    </div>

    <div style="page-break-before: always;"></div>

    <h4>Foto KTP:</h4>

    @if ($data->foto_ktp)
        <img src="{{ public_path('storage/' . $data->foto_ktp) }}" alt="Foto KTP" style="width: 400px;">
    @else
        <p>Tidak ada foto KTP.</p>
    @endif

</body>

</html>

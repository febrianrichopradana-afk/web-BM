<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman Alat Berat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h3 {
            color: #343a40;
        }

        .alat-item {
            border-bottom: 1px dashed #ccc;
            padding: 5px 0;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h3 class="mb-4">Riwayat Peminjaman Alat Berat</h3>

        <table class="table table-bordered table-striped mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Tujuan</th>
                    <th>Tanggal</th>
                    <th>Alat Berat</th>
                    <th>Waktu Pendaftaran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $row)
                    @php
                        $alat = $row->alat_berat;
                    @endphp
                    <tr>
                        <td>{{ $row->nama }}</td>
                        <td>{{ $row->NoHp }}</td>
                        <td>
                            <strong>Rumah:</strong> {{ $row->alamat }}<br>
                            <strong>Pekerjaan:</strong> {{ $row->alamat_pekerjaan }}
                        </td>
                        <td>{{ $row->tujuan }}</td>
                        <td>
                            Mulai: {{ $row->tanggal_mulai }} <br>
                            Selesai: {{ $row->tanggal_selesai }}
                        </td>
                        <td>
                            @if (!empty($alat) && is_array($alat))
                                @foreach ($alat as $item)
                                    <div class="alat-item">
                                        {{ $item['unit'] ?? '-' }} -
                                        {{ $item['merek'] ?? '-' }} -
                                        {{ $item['kapasitas'] ?? '-' }} -
                                        {{ $item['jumlah'] ?? '-' }} Unit
                                    </div>
                                @endforeach
                            @else
                                <span class="text-muted">Tidak ada data peralatan.</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}</td>
                        <td>
                            @if (auth()->user()->role == 'admin')
                                <form action="{{ route('peminjaman.destroy', $row->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data peminjaman.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            <a href="/home" class="btn btn-secondary">← Kembali ke Halaman Utama</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>

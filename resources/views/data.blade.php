<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Dokumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .container-filter,
        .container-tabel {
            background-color: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .form-control,
        .form-select {
            border: 1px solid #0d6efd;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, .25);
        }

        .table thead {
            background-color: #0d6efd;
            color: white;
        }

        .modal-backdrop {
            z-index: 1050 !important;
        }

        .modal {
            z-index: 1060 !important;
        }

        iframe {
            width: 100%;
            min-height: 80vh;
            border: none;
        }
    </style>
</head>

<body class="bg-light py-4">

    <!-- Filter -->
    <div class="container container-filter">
        <h4 class="mb-3">Filter Dokumen</h4>
        <form method="GET" action="{{ route('data') }}">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <input type="text" name="kode" class="form-control" placeholder="Cari Kode" id="filterKode"
                        value="{{ request('kode') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <input type="text" name="nama" class="form-control" placeholder="Cari Nama" id="filterNama"
                        value="{{ request('nama') }}">
                </div>
                <div class="col-md-4 mb-3">
                    <input type="text" class="form-control" placeholder="Cari Isi" id="filterIsi">
                </div>
                <div class="col-md-4 mb-3">
                    <select name="kategori" class="form-select" id="filterKategori">
                        <option value="">Semua Kategori</option>
                        <option value="Sp2d" {{ request('kategori') == 'Sp2d' ? 'selected' : '' }}>Sp2d</option>
                        <option value="Lap.Kosul" {{ request('kategori') == 'Lap.Kosul' ? 'selected' : '' }}>Lap.Kosul</option>
                        <option value="Laporan Proyek" {{ request('kategori') == 'Laporan Proyek' ? 'selected' : '' }}>Laporan Proyek</option>
                        <option value="Surat" {{ request('kategori') == 'Surat' ? 'selected' : '' }}>Surat</option>
                    </select>
                </div>
                <div class="col-md-4 mb-3">
                    <button type="submit" class="btn btn-primary">Terapkan Filter</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel -->
    <div class="container container-tabel">
        <h4 class="mb-3">Daftar Dokumen</h4>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle" id="dokumenTable">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Isi Singkat</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dokumen as $doc)
                        <tr>
                            <td>{{ $doc->kode }}</td>
                            <td>{{ $doc->nama }}</td>
                            <td>{{ Str::limit($doc->isi, 50) }}</td>
                            <td>{{ $doc->kategori }}</td>
                            <td>{{ $doc->tanggal }}</td>
                            <td>
                                <button class="btn btn-sm btn-primary me-1"
                                    onclick="lihatDokumen('{{ asset('storage/' . $doc->file_path) }}')">Lihat</button>
                                <a href="{{ asset('storage/' . $doc->file_path) }}" class="btn btn-sm btn-success me-1"
                                    download>Download</a>

                                @if (auth()->user()->role == 'admin')
                                    <form method="POST" action="{{ route('dokumen.destroy', $doc->id) }}" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada dokumen ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Preview (Fullscreen & Responsive) -->
    <div class="modal fade" id="modalPreview" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Pratinjau Dokumen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="iframePreview" src="" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script -->
    <script>
        const filterKode = document.getElementById('filterKode');
        const filterNama = document.getElementById('filterNama');
        const filterIsi = document.getElementById('filterIsi');
        const filterKategori = document.getElementById('filterKategori');
        const table = document.getElementById('dokumenTable');
        const tbody = table.querySelector('tbody');

        [filterKode, filterNama, filterIsi, filterKategori].forEach(input => {
            input.addEventListener('input', filterTable);
        });

        function filterTable() {
            const kodeVal = filterKode.value.toLowerCase();
            const namaVal = filterNama.value.toLowerCase();
            const isiVal = filterIsi.value.toLowerCase();
            const kategoriVal = filterKategori.value.toLowerCase();

            const rows = tbody.querySelectorAll('tr');

            rows.forEach(row => {
                const cols = row.querySelectorAll('td');
                if (cols.length < 4) return;
                const kode = cols[0].textContent.toLowerCase();
                const nama = cols[1].textContent.toLowerCase();
                const isi = cols[2].textContent.toLowerCase();
                const kategori = cols[3].textContent.toLowerCase();

                const cocok =
                    kode.includes(kodeVal) &&
                    nama.includes(namaVal) &&
                    isi.includes(isiVal) &&
                    (kategoriVal === '' || kategori === kategoriVal);

                row.style.display = cocok ? '' : 'none';
            });
        }

        function lihatDokumen(fileUrl) {
            const iframe = document.getElementById('iframePreview');
            iframe.src = fileUrl;

            const modal = new bootstrap.Modal(document.getElementById('modalPreview'));
            modal.show();

            // Fallback: buka tab baru jika iframe gagal (khusus mobile atau iOS)
            setTimeout(() => {
                if (!iframe.contentDocument && !iframe.contentWindow) {
                    window.open(fileUrl, '_blank');
                }
            }, 1500);
        }
    </script>
</body>

</html>

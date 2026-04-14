<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Dokumen</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h2 class="mb-4">Upload Dokumen</h2>

        @if (session('success'))
            <div class="card mt-4 shadow-sm">
                <div class="card-header bg-success text-white">
                    Dokumen Berhasil Disimpan
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-warning">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="card p-4 shadow-sm mb-5" method="POST" action="{{ route('documents.store') }}"
            enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kodeDokumen" class="form-label">Kode Dokumen</label>
                    <input type="text" name="kode" class="form-control" id="kodeDokumen" required>
                </div>
                <div class="col-md-6">
                    <label for="namaDokumen" class="form-label">Nama Dokumen</label>
                    <input type="text" name="nama" class="form-control" id="namaDokumen" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="isiDokumen" class="form-label">Isi Singkat</label>
                <textarea name="isi" class="form-control" id="isiDokumen" rows="2" required></textarea>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" id="kategori">
                        <option value="">Pilih Kategori</option>
                        <option>Sp2d</option>
                        <option>Lap.Kosul</option>
                        <option>Laporan Proyek</option>
                        <option>Surat</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="tglDokumen" class="form-label">Tanggal Dokumen</label>
                    <input type="date" name="tanggal" class="form-control" id="tglDokumen" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="fileDokumen" class="form-label">Upload File</label>
                <input class="form-control" type="file" name="file" id="fileDokumen" required>
            </div>

            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
</body>

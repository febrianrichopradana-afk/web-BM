<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Peminjaman Alat Berat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .section {
            padding: 60px 0;
        }

        .form-label {
            font-weight: 500;
        }

        .equipment-group {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f9f9f9;
        }

        .remove-btn {
            margin-top: 31px;
        }
    </style>
</head>

<body>

    <section class="section" id="peminjaman">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="border rounded shadow-sm bg-white p-4" data-aos="fade-up">

                        <h3 class="mb-4 text-center">Form Surat Peminjaman Alat Berat</h3>

                        {{-- Error Validation --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('peminjaman.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Upload Foto KTP</label>
                                <input type="file" class="form-control" name="foto_ktp" accept="image/*" required>
                                <small class="text-muted">* Format: JPG, PNG. Maksimal 2MB.</small>
                            </div>


                            <!-- Data Pemohon -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama"
                                        value="{{ old('nama') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">No. HP</label>
                                    <input type="text" class="form-control" name="NoHp"
                                        value="{{ old('NoHp') }}" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <p style="color: gray;">*Samakan dengan Alamat KTP penyewa</p>
                                <input type="text" class="form-control" name="alamat" value="{{ old('alamat') }}"
                                    required>
                            </div>

                            <div class="col-md-6">
                                <label for="tujuan" class="form-label">Jenis Pekerjaan</label>
                                <select name="tujuan" value="{{ old('tujuan') }}" class="form-select">
                                    <option value="">Pilih Kategori</option>
                                    <option>Hotmix</option>
                                    <option>Lapen</option>
                                    <option>Pemadatan</option>
                                    <option>Perataan tanah</option>
                                    <option>Mobilisasi</option>
                                </select>
                            </div>`

                            <div class="mb-3">
                                <label class="form-label">Alamat Pekerjaan</label>
                                <input type="text" class="form-control" name="alamat_pekerjaan"
                                    value="{{ old('alamat_pekerjaan') }}" required>
                            </div>

                            <!-- Dynamic Alat -->
                            <label class="form-label">Data Alat Berat</label>
                            <div id="equipment-list">
                                <p style="color: gray;">*jika tidak ada alat sedang dipakai, dipinjam dll</p>
                                @if (old('unit'))
                                    @foreach (old('unit') as $i => $unit)
                                        <div class="equipment-group">
                                            <div class="row mb-3">
                                                <div class="col-md-4">
                                                    <label class="form-label">Pilih Alat</label>
                                                    <select class="form-control alat-select" required>
                                                        <option value="" disabled>-- Pilih Alat Berat --</option>
                                                        @foreach ($alatBeratList as $alat)
                                                            <option value="{{ $alat->id }}"
                                                                data-nama="{{ $alat->nama_alat }}"
                                                                data-merek="{{ $alat->merk }} {{ $alat->model }}"
                                                                data-kapasitas="{{ $alat->deskripsi }}"
                                                                {{ $alat->nama_alat == $unit ? 'selected' : '' }}>
                                                                {{ $alat->nama_alat }} - {{ $alat->merk }}
                                                                {{ $alat->model }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label">Jumlah</label>
                                                    <input type="number" class="form-control" name="jumlah_alat[]"
                                                        value="{{ old('jumlah_alat')[$i] ?? 1 }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="hidden" name="unit[]" class="unit-field"
                                                        value="{{ $unit }}">
                                                    <input type="hidden" name="merek[]" class="merek-field"
                                                        value="{{ old('merek')[$i] }}">
                                                    <input type="hidden" name="kapasitas[]" class="kapasitas-field"
                                                        value="{{ old('kapasitas')[$i] }}">
                                                    <div class="mt-4 pt-1 text-muted small">* Data otomatis akan terisi
                                                        saat memilih alat</div>
                                                </div>
                                            </div>
                                            <div class="text-end">
                                                <button type="button" class="btn btn-danger remove-btn"
                                                    onclick="removeEquipment(this)">Hapus</button>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    {{-- Default satu kosong --}}
                                    <div class="equipment-group">
                                        <div class="row mb-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Pilih Alat</label>
                                                <select class="form-control alat-select" required>
                                                    <option value="" disabled selected>-- Pilih Alat Berat --
                                                    </option>
                                                    @foreach ($alatBeratList as $alat)
                                                        <option value="{{ $alat->id }}"
                                                            data-nama="{{ $alat->nama_alat }}"
                                                            data-merek="{{ $alat->merk }} {{ $alat->model }}"
                                                            data-kapasitas="{{ $alat->deskripsi }}">
                                                            {{ $alat->nama_alat }} - {{ $alat->merk }}
                                                            {{ $alat->deskripsi }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label">Jumlah</label>
                                                <input type="number" class="form-control" name="jumlah_alat[]"
                                                    required>
                                            </div>
                                            <div class="col-md-6">
                                                <input type="hidden" name="unit[]" class="unit-field">
                                                <input type="hidden" name="merek[]" class="merek-field">
                                                <input type="hidden" name="kapasitas[]" class="kapasitas-field">
                                                <div class="mt-4 pt-1 text-muted small">* Data otomatis akan terisi
                                                    saat memilih alat</div>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <button type="button" class="btn btn-danger remove-btn"
                                                onclick="removeEquipment(this)">Hapus</button>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="mb-3">
                                <button type="button" class="btn btn-secondary" onclick="addEquipment()">+ Tambah
                                    Alat</button>
                            </div>

                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control" name="tanggal_mulai"
                                        value="{{ old('tanggal_mulai') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Selesai</label>
                                    <input type="date" class="form-control" name="tanggal_selesai"
                                        value="{{ old('tanggal_selesai') }}" required>
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init();

        function addEquipment() {
            const container = document.getElementById('equipment-list');
            const group = container.querySelector('.equipment-group').cloneNode(true);

            group.querySelectorAll('input').forEach(input => input.value = '');
            group.querySelector('select').selectedIndex = 0;

            container.appendChild(group);
        }

        function removeEquipment(button) {
            const group = button.closest('.equipment-group');
            const container = document.getElementById('equipment-list');
            if (container.children.length > 1) {
                container.removeChild(group);
            } else {
                alert('Minimal satu alat harus diisi.');
            }
        }

        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('alat-select')) {
                const option = e.target.selectedOptions[0];
                const group = e.target.closest('.equipment-group');
                group.querySelector('.unit-field').value = option.dataset.nama || '';
                group.querySelector('.merek-field').value = option.dataset.merek || '';
                group.querySelector('.kapasitas-field').value = option.dataset.kapasitas || '';
            }
        });
    </script>

</body>

</html>

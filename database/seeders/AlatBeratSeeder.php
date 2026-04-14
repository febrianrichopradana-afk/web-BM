<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AlatBerat;

class AlatBeratSeeder extends Seeder
{
    public function run(): void
    {
        AlatBerat::insert([
            // 1. THREE WHEEL ROLLER
            [
                'nama_alat' => 'THREE WHEEL ROLLER',    
                'jumlah_unit' => 3,
                'merk' => 'SAKAI',
                'model' => 'R2-1',
                'tahun_produksi' => '2019',
                'nomor_seri' => 'CAT320D-001',
                'status' => 'tersedia',
                'deskripsi' => '12 ton',
                'lokasi' => 'Proyek A',
                'foto' => '3 WEEL ROLLER SAKAI R2-1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 2. THREE WHEEL ROLLER
            [
                'nama_alat' => 'THREE WHEEL ROLLER',
                'jumlah_unit' => 5,
                'merk' => 'BARATA',
                'model' => 'MV6P',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '6 ton',
                'lokasi' => 'Gudang',
                'foto' => 'THREE WHELL ROLLER BARATA MV6P.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 3. THREE WHEEL ROLLER
            [
                'nama_alat' => 'THREE WHEEL ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'BITELI',
                'model' => 'BITELI',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '10 ton',
                'lokasi' => 'Gudang',
                'foto' => 'THREE WHELL ROLLER BITELI.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 4. TANDEM VIBRO ROLLER
            [
                'nama_alat' => 'TANDEM VIBRO ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'DYNAPAC',
                'model' => 'CC222',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '8 ton',
                'lokasi' => 'Gudang',
                'foto' => 'TANDEM VIBRO ROLLER DYNAPAC CC222.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 5. TANDEM VIBRO ROLLER
            [
                'nama_alat' => 'TANDEM VIBRO ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'SAKAI',
                'model' => 'SW502S-1',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '4 ton',
                'lokasi' => 'Gudang',
                'foto' => 'TANDEM VIBRO ROLLER SAKAI SW502S-1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 6. TANDEM VIBRO ROLLER
            [
                'nama_alat' => 'TANDEM VIBRO ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'SAKAI',
                'model' => 'SW350',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '3 ton',
                'lokasi' => 'Gudang',
                'foto' => 'TANDEM VIBRO ROLLER SAKAI SW350.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 7. BULLDOZER
            [
                'nama_alat' => 'TANDEM VIBRO ROLLER',
                'jumlah_unit' => 3,
                'merk' => 'BARATA',
                'model' => 'MGB-1',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '2.5 ton',
                'lokasi' => 'Gudang',
                'foto' => 'TANDEM VIBRO ROLLER BARATA MGB-1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 8. VIBRO ROLLER / BABY ROLLER
            [
                'nama_alat' => 'VIBRO ROLLER / BABY ROLLER',
                'jumlah_unit' => 2,
                'merk' => 'MIKASA',
                'model' => 'MR60B',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '0.75 ton',
                'lokasi' => 'Gudang',
                'foto' => 'babyroller.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 9. ASPHALT FINISHER
            [
                'nama_alat' => 'ASPHALT FINISHER',
                'jumlah_unit' => 1,
                'merk' => 'HANTA',
                'model' => 'BP40C',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '4 meter',
                'lokasi' => 'Gudang',
                'foto' => 'ASPHALT FINISHER HANTA BP40C.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 10. ASPHALT SPRAYER
            [
                'nama_alat' => 'ASPHALT SPRAYER',
                'jumlah_unit' => 1,
                'merk' => 'TF65R',
                'model' => 'TF65R',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '600 liter',
                'lokasi' => 'Gudang',
                'foto' => 'sprayer.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 11. COMPRESSOR
            [
                'nama_alat' => 'COMPRESSOR',
                'jumlah_unit' => 1,
                'merk' => 'ATLAS COPCO',
                'model' => 'XA67',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '11 BAR',
                'lokasi' => 'Gudang',
                'foto' => 'COMPRESOR ATLAS COPCO XA67.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 12. TYRE ROLLER
            [
                'nama_alat' => 'TYRE ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'SAKAI',
                'model' => 'TS 150',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '14 ton',
                'lokasi' => 'Gudang',
                'foto' => 'TYRE ROLLER SAKAI TS 150.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 13. LOADER BACKHOE
            [
                'nama_alat' => 'LOADER BACKHOE',
                'jumlah_unit' => 2,
                'merk' => 'CAT',
                'model' => '434F-428F2',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '-',
                'lokasi' => 'Gudang',
                'foto' => 'LOADER BACKHOE CAT 434F-428F2.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 14. THREE WHEEL ROLLER
            [
                'nama_alat' => 'THREE WHEEL ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'BARATA',
                'model' => 'MG 6',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '6 ton',
                'lokasi' => 'Gudang',
                'foto' => 'THREE WHELL ROLLER BARATA MG 6.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 15. VIBRATOR / VIBRO ROLLER
            [
                'nama_alat' => 'VIBRATOR / VIBRO ROLLER',
                'jumlah_unit' => 1,
                'merk' => 'SAKAI',
                'model' => 'SV 525 D',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '10 ton',
                'lokasi' => 'Gudang',
                'foto' => 'VIBRATOR  VIBRO ROLLER SAKAI SV 525 D.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 16. STAMPER KUDA
            [
                'nama_alat' => 'STAMPER KUDA',
                'jumlah_unit' => 1,
                'merk' => 'MIKASA',
                'model' => 'MT-80F',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => '100–500 kg',
                'lokasi' => 'Gudang',
                'foto' => 'STAMPER KUDA MIKASA MT-80F.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 17. TRONTON
            [
                'nama_alat' => 'TRONTON',
                'jumlah_unit' => 1,
                'merk' => 'NISSAN DIESEL',
                'model' => 'CW 260N',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => 'CC3000',
                'lokasi' => 'Gudang',
                'foto' => 'Tronton.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            // 18. LUBRICATION TRUCK
            [
                'nama_alat' => 'LUBRICATION TRUCK',
                'jumlah_unit' => 1,
                'merk' => 'ISUZU',
                'model' => 'JCR',
                'tahun_produksi' => '2018',
                'nomor_seri' => 'KM-D85-002',
                'status' => 'tersedia',
                'deskripsi' => 'CC2500',
                'lokasi' => 'Gudang',
                'foto' => 'lubrikan .jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\AlatBerat;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Routing\Controller;

class PeminjamanController extends Controller
{
    // Tampilkan form peminjaman
    public function create()
    {
        // Ambil hanya alat yang tersedia
        $alatBeratList = AlatBerat::where('status', 'tersedia')->get(['id', 'nama_alat', 'merk', 'model', 'deskripsi']);
        return view('PinjamAlat', compact('alatBeratList'));
    }

    // Simpan data peminjaman
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'NoHp' => 'required|string',
            'alamat' => 'required|string',
            'alamat_pekerjaan' => 'required|string',
            'tujuan' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'unit' => 'required|array',
            'merek' => 'required|array',
            'kapasitas' => 'required|array',
            'jumlah_alat' => 'required|array',
            'foto_ktp' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = $request->file('foto_ktp')->store('foto_ktp', 'public');

        $alat = [];
        foreach ($request->unit as $i => $unit) {
            $alat[] = [
                'unit' => $unit,
                'merek' => $request->merek[$i] ?? '',
                'kapasitas' => $request->kapasitas[$i] ?? '',
                'jumlah' => $request->jumlah_alat[$i] ?? 1,
            ];
        }

        $peminjaman = Peminjaman::create([
            'nama' => $request->nama,
            'NoHp' => $request->NoHp,
            'alamat' => $request->alamat,
            'alamat_pekerjaan' => $request->alamat_pekerjaan,
            'tujuan' => $request->tujuan,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alat_berat' => $alat,
            'foto_ktp' => $fotoPath,
        ]);

        return redirect()->route('peminjaman.pdf', $peminjaman->id);
    }

    // Generate PDF
    public function generatePdf($id)
    {
        $data = Peminjaman::findOrFail($id);

        $pdf = PDF::loadView('pdf.peminjaman_pdf', compact('data'))
            ->setPaper('F4', 'portrait');

        return $pdf->download('surat_peminjaman.pdf');
    }

    // app/Http/Controllers/PeminjamanController.php
    public function riwayat()
    {
        // Kalau ingin semua peminjaman
        $data = \App\Models\Peminjaman::orderBy('created_at', 'desc')->get();

        return view('histori', compact('data'));
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $peminjaman->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}

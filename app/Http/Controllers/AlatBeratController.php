<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\AlatBerat; // Impor model AlatBerat
use Illuminate\Routing\Controller;
use Illuminate\Validation\ValidationException; // Untuk penanganan error validasi

class AlatBeratController extends Controller
{
    /**
     * Menampilkan daftar semua alat berat.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $alatBerats = AlatBerat::all(); // Mengambil semua data alat berat
        return response()->json($alatBerats);
    }

    public function tampilkanPortfolio()
    {
        $alatBerats = AlatBerat::all();
        return view('home', compact('alatBerats'));
    }

    public function tampilkanPortfolioUser()
    {
        $alatBerats = AlatBerat::all();
        return view('pengguna', compact('alatBerats'));
    }



    /**
     * Menyimpan alat berat baru.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // Validasi input termasuk file gambar
            $validatedData = $request->validate([
                'nama_alat' => 'required|string|max:255',
                'merk' => 'nullable|string|max:255',
                'model' => 'nullable|string|max:255',
                'tahun_produksi' => 'nullable|string|max:4',
                'nomor_seri' => 'required|string|unique:alat_berat,nomor_seri|max:255',
                'status' => 'required|in:tersedia,dipakai,perbaikan,rusak',
                'deskripsi' => 'nullable|string',
                'lokasi' => 'nullable|string|max:255',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi gambar
            ]);

            // Simpan gambar jika ada
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/alat_berat', $filename);
                $validatedData['foto'] = $filename;
            }

            $alatBerat = AlatBerat::create($validatedData);

            return response()->json([
                'message' => 'Alat berat berhasil disimpan.',
                'data' => $alatBerat
            ], 201);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Data tidak valid.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat menyimpan alat berat.',
                'error' => $e->getMessage()
            ], 500);
        }
    }


       
    /**
     * Menampilkan detail satu alat berat berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        // Mencari alat berat berdasarkan ID atau mengembalikan 404 jika tidak ditemukan
        $alatBerat = AlatBerat::findOrFail($id);
        return response()->json($alatBerat);
    }

    /**
     * Memperbarui alat berat yang ada.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $alatBerat = AlatBerat::findOrFail($id);

            $validatedData = $request->validate([
                'nama_alat' => 'required|string|max:255',
                'merk' => 'nullable|string|max:255',
                'model' => 'nullable|string|max:255',
                'tahun_produksi' => 'nullable|string|max:4',
                'nomor_seri' => 'required|string|unique:alat_berat,nomor_seri,' . $id . '|max:255',
                'status' => 'required|in:tersedia,TidakTersedia',
                'deskripsi' => 'nullable|string',
                'lokasi' => 'nullable|string|max:255',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Validasi gambar
            ]);

            // Update gambar jika ada file baru
            if ($request->hasFile('foto')) {
                // Hapus gambar lama jika ada
                if ($alatBerat->foto && Storage::exists('public/alat_berat/' . $alatBerat->foto)) {
                    Storage::delete('public/alat_berat/' . $alatBerat->foto);
                }

                $file = $request->file('foto');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('public/alat_berat', $filename);
                $validatedData['foto'] = $filename;
            }

            $alatBerat->update($validatedData);

            return response()->json([
                'message' => 'Alat berat berhasil diperbarui.',
                'data' => $alatBerat
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Data tidak valid.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan saat memperbarui alat berat.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateJumlahUnit(Request $request, $id)
    {
        $request->validate([
            'jumlah_unit' => 'required|integer|min:1|max:100',
        ]);

        $alat = AlatBerat::findOrFail($id);
        $alat->jumlah_unit = $request->jumlah_unit;
        $alat->save();

        return redirect()->to(url()->previous() . '#portfolio')->with('success', 'Jumlah unit diperbarui.');

    }


    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:tersedia,TidakTersedia',
        ]);

        $alatBerat = AlatBerat::findOrFail($id);
        $alatBerat->status = $request->status;
        $alatBerat->save();

        return redirect()->back()->with('success', 'Status berhasil diperbarui.');
    }


    /**
     * Menghapus alat berat.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            // Mencari alat berat berdasarkan ID atau mengembalikan 404 jika tidak ditemukan
            $alatBerat = AlatBerat::findOrFail($id);

            // Menghapus record alat berat dari database
            $alatBerat->delete();

            // Mengembalikan respons sukses bahwa alat berat telah dihapus
            return response()->json([
                'message' => 'Alat berat berhasil dihapus.'
            ]);

        } catch (\Exception $e) {
            // Menangani error jika tidak ditemukan atau error lainnya
            return response()->json([
                'message' => 'Terjadi kesalahan saat menghapus alat berat.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
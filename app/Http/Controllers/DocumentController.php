<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document; // Menggunakan model 'Document' (singular)
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage; // Digunakan untuk mengelola file di storage
use Illuminate\Validation\ValidationException; // Untuk penanganan validasi yang lebih baik

class DocumentController extends Controller
{
    /**
     * Menampilkan daftar semua dokumen.
     *
     * @return \Illuminate\Http\JsonResponse
     */
   public function index(Request $request)
   {
        $query = Document::query();

        if ($request->filled('kode')) {
            $query->where('kode', 'like', '%' . $request->kode . '%');
        }

        if ($request->filled('nama')) {
            $query->where('nama', 'like', '%' . $request->nama . '%');
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', 'like', '%' . $request->kategori . '%');
        }

        $dokumen = $query->orderBy('tanggal', 'desc')->paginate(10)->withQueryString();

        return view('data', compact('dokumen'));
    }


    /**
     * Menyimpan dokumen baru ke dalam storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // Memvalidasi data yang masuk dari request
            $validatedData = $request->validate([
                'kode' => 'required|string|max:255|unique:documents,kode', // Pastikan 'kode' unik di tabel 'documents'
                'nama' => 'required|string|max:255',
                'isi' => 'required|string',
                'kategori' => 'required|string|max:255',
                'tanggal' => 'required|date_format:Y-m-d', // Format tanggal YYYY-MM-DD
                'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048', // Ukuran maks 2MB
            ]);

            // Mengunggah file ke direktori 'document_files' dalam disk 'public'
            $file = $request->file('file');
            $path = $file->store('document_files', 'public'); // Path relatif dari file yang diunggah

            // Membuat entri baru di database menggunakan model Document
            $document = Document::create([
                'kode' => $validatedData['kode'],
                'nama' => $validatedData['nama'],
                'isi' => $validatedData['isi'],
                'kategori' => $validatedData['kategori'],
                'tanggal' => $validatedData['tanggal'],
                'file_path' => $path, // Menyimpan path file di database
            ]);

            // Tambahkan ini setelah pembuatan dokumen
            session()->flash('success', $document->toArray());


            // Mengembalikan respons sukses dengan data dokumen yang baru dibuat
           return redirect('/upload')->with('success', $document->toArray());
 // Kode status 201 menandakan 'Created'
        } catch (ValidationException $e) {
            // Tangani error validasi: redirect kembali ke halaman form dengan error dan input sebelumnya
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            // Tangani error umum: redirect dengan pesan error flash
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan dokumen: ' . $e->getMessage())
                ->withInput();
        }

    }

    /**
     * Menampilkan detail satu dokumen berdasarkan ID.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        // Mencari dokumen berdasarkan ID atau mengembalikan 404 Not Found jika tidak ditemukan
        $document = Document::findOrFail($id);

        // Mengembalikan respons JSON berisi data dokumen
        return response()->json($document);
    }

    /**
     * Memperbarui dokumen yang ada di storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            // Mencari dokumen berdasarkan ID atau mengembalikan 404 Not Found jika tidak ditemukan
            $document = Document::findOrFail($id);

            // Memvalidasi data yang masuk. 'unique' rule diabaikan untuk dokumen yang sedang diperbarui
            $validatedData = $request->validate([
                'kode' => 'required|string|max:255|unique:documents,kode,' . $id,
                'nama' => 'required|string|max:255',
                'isi' => 'required|string',
                'kategori' => 'required|string|max:255',
                'tanggal' => 'required|date_format:Y-m-d',
                'file' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:2048', // 'nullable' karena file tidak wajib diupdate
            ]);

            // Memperbarui path file jika ada file baru diunggah
            if ($request->hasFile('file')) {
                // Hapus file lama dari storage jika ada
                if ($document->file_path && Storage::disk('public')->exists($document->file_path)) {
                    Storage::disk('public')->delete($document->file_path);
                }

                // Simpan file baru
                $file = $request->file('file');
                $path = $file->store('document_files', 'public');
                $document->file_path = $path; // Perbarui path file di model
            }

            // Memperbarui atribut-atribut dokumen lainnya
            $document->update([
                'kode' => $validatedData['kode'],
                'nama' => $validatedData['nama'],
                'isi' => $validatedData['isi'],
                'kategori' => $validatedData['kategori'],
                'tanggal' => $validatedData['tanggal'],
                // 'file_path' tidak perlu di sini karena sudah dihandle secara terpisah di atas
            ]);

            // Mengembalikan respons sukses dengan data dokumen yang diperbarui
            return response()->json([
                'message' => 'Dokumen berhasil diperbarui.',
                'data' => $document
            ]);

        } catch (ValidationException $e) {
            // Menangani error validasi
            return response()->json([
                'message' => 'Data yang diberikan tidak valid.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // Menangani error umum lainnya
            return response()->json([
                'message' => 'Terjadi kesalahan saat memperbarui dokumen.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus dokumen dari storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $dokumen = Document::findOrFail($id);

        // Hapus file dari storage jika ada
        if ($dokumen->file_path && Storage::exists('public/' . $dokumen->file_path)) {
            Storage::delete('public/' . $dokumen->file_path);
        }

        // Hapus dari database
        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus.');
    }
}
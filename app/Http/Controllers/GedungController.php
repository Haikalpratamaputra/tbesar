<?php

namespace App\Http\Controllers;

use App\Models\Gedung; // Impor model Gedung
use App\Models\Fasilitas; // Impor model Fasilitas untuk relasi Many-to-Many
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Digunakan untuk mengelola penyimpanan file gambar

class GedungController extends Controller
{
    /**
     * Menampilkan daftar semua gedung.
     */
    public function index()
    {
        // Mengambil semua data gedung dari database
        $gedung = Gedung::all();
        // Mengirim data gedung ke view untuk ditampilkan
        return view('gedung.index', compact('gedung'));
    }

    /**
     * Menampilkan form untuk membuat gedung baru.
     */
    public function create()
    {
        // Mengambil semua fasilitas yang tersedia untuk dipilih di form
        $fasilitas = Fasilitas::all();
        // Menampilkan view form pembuatan gedung dengan daftar fasilitas
        return view('gedung.create', compact('fasilitas'));
    }

    /**
     * Menyimpan gedung baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Melakukan validasi data yang masuk dari form
        $request->validate([
            'nama_gedung' => 'required|string|max:255|unique:gedung',
            'deskripsi' => 'nullable|string',
            'alamat' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_hari' => 'required|numeric|min:0',
            'gambar_utama' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Maks 2MB
            'status_ketersediaan' => 'required|in:tersedia,tidak_tersedia,dalam_perbaikan',
            'fasilitas_ids' => 'nullable|array', // Array ID fasilitas yang dipilih
            'fasilitas_ids.*' => 'exists:fasilitas,id', // Setiap ID fasilitas harus ada di tabel fasilitas
        ]);

        $gambar_utama_path = null;
        // Memeriksa apakah ada file gambar yang diunggah
        if ($request->hasFile('gambar_utama')) {
            // Menyimpan gambar ke folder 'public/gedung_gambar'
            $path = $request->file('gambar_utama')->store('public/gedung_gambar');
            // Menyimpan path yang bisa diakses publik
            $gambar_utama_path = Storage::url($path);
        }

        // Membuat entri gedung baru di database
        $gedung = Gedung::create([
            'nama_gedung' => $request->nama_gedung,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'kapasitas' => $request->kapasitas,
            'harga_per_hari' => $request->harga_per_hari,
            'gambar_utama' => $gambar_utama_path,
            'status_ketersediaan' => $request->status_ketersediaan,
        ]);

        // Melampirkan fasilitas yang dipilih ke gedung (relasi many-to-many)
        if ($request->has('fasilitas_ids')) {
            $gedung->fasilitas()->attach($request->fasilitas_ids);
        }

        // Mengarahkan kembali ke halaman daftar gedung dengan pesan sukses
        return redirect()->route('gedung.index')->with('success', 'Gedung berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail gedung tertentu.
     *
     * @param  \App\Models\Gedung  $gedung
     * @return \Illuminate\Http\Response
     */
    public function show(Gedung $gedung)
    {
        // Mengirim data gedung ke view untuk ditampilkan detailnya
        return view('gedung.show', compact('gedung'));
    }

    /**
     * Menampilkan form untuk mengedit gedung tertentu.
     *
     * @param  \App\Models\Gedung  $gedung
     * @return \Illuminate\Http\Response
     */
    public function edit(Gedung $gedung)
    {
        // Mengambil semua fasilitas yang tersedia
        $fasilitas = Fasilitas::all();
        // Mengirim data gedung dan fasilitas ke view form pengeditan
        return view('gedung.edit', compact('gedung', 'fasilitas'));
    }

    /**
     * Memperbarui gedung tertentu di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Gedung  $gedung
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Gedung $gedung)
    {
        // Melakukan validasi data yang masuk dari form
        $request->validate([
            'nama_gedung' => 'required|string|max:255|unique:gedung,nama_gedung,' . $gedung->id,
            'deskripsi' => 'nullable|string',
            'alamat' => 'required|string|max:255',
            'kapasitas' => 'required|integer|min:1',
            'harga_per_hari' => 'required|numeric|min:0',
            'gambar_utama' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_ketersediaan' => 'required|in:tersedia,tidak_tersedia,dalam_perbaikan',
            'fasilitas_ids' => 'nullable|array',
            'fasilitas_ids.*' => 'exists:fasilitas,id',
        ]);

        $gambar_utama_path = $gedung->gambar_utama; // Ambil path gambar lama

        // Memeriksa apakah ada file gambar baru yang diunggah
        if ($request->hasFile('gambar_utama')) {
            // Hapus gambar lama jika ada dan bukan gambar default
            if ($gedung->gambar_utama && Storage::exists(str_replace('/storage/', 'public/', $gedung->gambar_utama))) {
                Storage::delete(str_replace('/storage/', 'public/', $gedung->gambar_utama));
            }
            // Simpan gambar baru
            $path = $request->file('gambar_utama')->store('public/gedung_gambar');
            $gambar_utama_path = Storage::url($path);
        }

        // Memperbarui data gedung di database
        $gedung->update([
            'nama_gedung' => $request->nama_gedung,
            'deskripsi' => $request->deskripsi,
            'alamat' => $request->alamat,
            'kapasitas' => $request->kapasitas,
            'harga_per_hari' => $request->harga_per_hari,
            'gambar_utama' => $gambar_utama_path,
            'status_ketersediaan' => $request->status_ketersediaan,
        ]);

        // Sinkronisasi fasilitas yang dipilih ke gedung (update relasi many-to-many)
        // Metode sync akan melampirkan fasilitas yang ada di array dan melepaskan yang tidak ada
        $gedung->fasilitas()->sync($request->fasilitas_ids);

        // Mengarahkan kembali ke halaman detail gedung dengan pesan sukses
        return redirect()->route('gedung.show', $gedung)->with('success', 'Gedung berhasil diperbarui.');
    }

    /**
     * Menghapus gedung tertentu dari database.
     *
     * @param  \App\Models\Gedung  $gedung
     * @return \Illuminate\Http\Response
     */
    public function destroy(Gedung $gedung)
    {
        // Hapus gambar utama terkait jika ada
        if ($gedung->gambar_utama && Storage::exists(str_replace('/storage/', 'public/', $gedung->gambar_utama))) {
            Storage::delete(str_replace('/storage/', 'public/', $gedung->gambar_utama));
        }

        // Melepaskan semua fasilitas terkait sebelum menghapus gedung (opsional, karena onDelete('cascade') di pivot)
        $gedung->fasilitas()->detach();

        // Menghapus entri gedung dari database
        $gedung->delete();

        // Mengarahkan kembali ke halaman daftar gedung dengan pesan sukses
        return redirect()->route('gedung.index')->with('success', 'Gedung berhasil dihapus.');
    }
}

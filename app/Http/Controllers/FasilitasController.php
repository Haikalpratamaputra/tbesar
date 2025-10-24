<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas; // Impor model Fasilitas
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Digunakan untuk mengelola penyimpanan file (jika ada ikon yang diupload)

class FasilitasController extends Controller
{
    /**
     * Menampilkan daftar semua fasilitas.
     */
    public function index()
    {
        // Mengambil semua data fasilitas dari database
        $fasilitas = Fasilitas::all();
        // Mengirim data fasilitas ke view untuk ditampilkan
        return view('fasilitas.index', compact('fasilitas'));
    }

    /**
     * Menampilkan form untuk membuat fasilitas baru.
     */
    public function create()
    {
        // Menampilkan view form pembuatan fasilitas
        return view('fasilitas.create');
    }

    /**
     * Menyimpan fasilitas baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Melakukan validasi data yang masuk dari form
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255|unique:fasilitas', // Nama fasilitas harus unik
            'ikon' => 'nullable|string|max:255', // Ikon bisa berupa nama kelas ikon atau path, bisa kosong
            // Jika ikon adalah upload file: 'ikon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Jika Anda ingin mengupload file untuk ikon:
        // if ($request->hasFile('ikon')) {
        //     $path = $request->file('ikon')->store('public/fasilitas_ikon');
        //     $request->merge(['ikon' => Storage::url($path)]);
        // }

        // Membuat entri fasilitas baru di database
        Fasilitas::create($request->all());

        // Mengarahkan kembali ke halaman daftar fasilitas dengan pesan sukses
        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail fasilitas tertentu.
     *
     * @param  \App\Models\Fasilitas  $fasilitas
     * @return \Illuminate\Http\Response
     */
    public function show(Fasilitas $fasilitas)
    {
        // Mengirim data fasilitas ke view untuk ditampilkan detailnya
        return view('fasilitas.show', compact('fasilitas'));
    }

    /**
     * Menampilkan form untuk mengedit fasilitas tertentu.
     *
     * @param  \App\Models\Fasilitas  $fasilitas
     * @return \Illuminate\Http\Response
     */
    public function edit(Fasilitas $fasilitas)
    {
        // Mengirim data fasilitas ke view form pengeditan
        return view('fasilitas.edit', compact('fasilitas'));
    }

    /**
     * Memperbarui fasilitas tertentu di database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Fasilitas  $fasilitas
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Fasilitas $fasilitas)
    {
        // Melakukan validasi data yang masuk dari form
        $request->validate([
            'nama_fasilitas' => 'required|string|max:255|unique:fasilitas,nama_fasilitas,' . $fasilitas->id, // Nama fasilitas harus unik kecuali untuk ID sendiri
            'ikon' => 'nullable|string|max:255',
            // Jika ikon adalah upload file: 'ikon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Jika Anda ingin mengupload file baru untuk ikon:
        // if ($request->hasFile('ikon')) {
        //     // Hapus ikon lama jika ada
        //     if ($fasilitas->ikon && Storage::exists(str_replace('/storage/', 'public/', $fasilitas->ikon))) {
        //         Storage::delete(str_replace('/storage/', 'public/', $fasilitas->ikon));
        //     }
        //     $path = $request->file('ikon')->store('public/fasilitas_ikon');
        //     $request->merge(['ikon' => Storage::url($path)]);
        // }

        // Memperbarui data fasilitas di database
        $fasilitas->update($request->all());

        // Mengarahkan kembali ke halaman detail fasilitas dengan pesan sukses
        return redirect()->route('fasilitas.show', $fasilitas)->with('success', 'Fasilitas berhasil diperbarui.');
    }

    /**
     * Menghapus fasilitas tertentu dari database.
     *
     * @param  \App\Models\Fasilitas  $fasilitas
     * @return \Illuminate\Http\Response
     */
    public function destroy(Fasilitas $fasilitas)
    {
        // Hapus ikon terkait jika ada (jika ikon adalah file upload)
        // if ($fasilitas->ikon && Storage::exists(str_replace('/storage/', 'public/', $fasilitas->ikon))) {
        //     Storage::delete(str_replace('/storage/', 'public/', $fasilitas->ikon));
        // }

        // Menghapus entri fasilitas dari database
        $fasilitas->delete();

        // Mengarahkan kembali ke halaman daftar fasilitas dengan pesan sukses
        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}

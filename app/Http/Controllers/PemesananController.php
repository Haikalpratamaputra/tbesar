<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan; // Impor model Pemesanan
use App\Models\User; // Impor model User
use App\Models\Gedung; // Impor model Gedung
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Digunakan untuk mendapatkan ID pengguna yang sedang login
use Illuminate\Support\Facades\Storage; // Digunakan untuk mengelola penyimpanan file bukti pembayaran

class PemesananController extends Controller
{
    /**
     * Menampilkan daftar semua pemesanan.
     * Admin akan melihat semua, klien akan melihat pemesanan mereka sendiri.
     */
    public function index()
    {
        // Memeriksa peran pengguna yang sedang login
        if (Auth::user()->role === 'admin') {
            // Admin melihat semua pemesanan dengan relasi user dan gedung dimuat
            $pemesanan = Pemesanan::with(['user', 'gedung'])->orderBy('created_at', 'desc')->get();
        } else {
            // Klien hanya melihat pemesanan mereka sendiri
            $pemesanan = Pemesanan::where('user_id', Auth::id())
                                ->with(['gedung'])
                                ->orderBy('created_at', 'desc')
                                ->get();
        }
        // Mengirim data pemesanan ke view untuk ditampilkan
        return view('pemesanan.index', compact('pemesanan'));
    }

    /**
     * Menampilkan form untuk membuat pemesanan baru.
     */
    public function create()
    {
        // Hanya admin yang bisa membuat pemesanan untuk user lain
        // Jika klien, user_id akan otomatis dari Auth::id()
        $users = User::all(); // Untuk dropdown user jika admin yang membuat pemesanan
        $gedung = Gedung::all(); // Daftar gedung yang tersedia
        return view('pemesanan.create', compact('users', 'gedung'));
    }

    /**
     * Menyimpan pemesanan baru ke database.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Melakukan validasi data yang masuk dari form
        $request->validate([
            'gedung_id' => 'required|exists:gedung,id',
            'tanggal_pemesanan' => 'required|date|after_or_equal:today', // Tanggal tidak boleh di masa lalu
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'catatan_klien' => 'nullable|string',
            'user_id' => 'sometimes|exists:users,id', // Hanya diperlukan jika admin yang membuat pemesanan
            // Bukti pembayaran bersifat opsional saat pertama kali membuat pemesanan
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        // Mendapatkan ID pengguna yang melakukan pemesanan
        // Jika admin yang membuat pemesanan untuk user lain, gunakan user_id dari request.
        // Jika klien yang membuat, gunakan Auth::id().
        $userId = Auth::user()->role === 'admin' && $request->has('user_id') ? $request->user_id : Auth::id();

        // Mengambil data gedung untuk menghitung total harga
        $gedung = Gedung::findOrFail($request->gedung_id);
        // Perhitungan harga sederhana (bisa diperumit dengan durasi, diskon, dll.)
        $totalHarga = $gedung->harga_per_hari;

        $bukti_pembayaran_path = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('public/bukti_pembayaran');
            $bukti_pembayaran_path = Storage::url($path);
        }

        // Membuat entri pemesanan baru di database
        Pemesanan::create([
            'user_id' => $userId,
            'gedung_id' => $request->gedung_id,
            'tanggal_pemesanan' => $request->tanggal_pemesanan,
            'waktu_mulai' => $request->waktu_mulai,
            'waktu_selesai' => $request->waktu_selesai,
            'total_harga' => $totalHarga,
            'status' => 'pending', // Status awal selalu 'pending'
            'bukti_pembayaran' => $bukti_pembayaran_path,
            'catatan_klien' => $request->catatan_klien,
            'catatan_admin' => null, // Catatan admin kosong saat awal
        ]);

        // Mengarahkan kembali dengan pesan sukses
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil diajukan dan sedang menunggu konfirmasi.');
    }

    /**
     * Menampilkan detail pemesanan tertentu.
     *
     * @param  \App\Models\Pemesanan  $pemesanan
     * @return \Illuminate\Http\Response
     */
    public function show(Pemesanan $pemesanan)
    {
        // Pastikan hanya admin atau user yang memiliki pemesanan ini yang bisa melihat
        if (Auth::user()->role !== 'admin' && Auth::id() !== $pemesanan->user_id) {
            abort(403, 'Akses Ditolak.'); // Jika tidak berhak, tolak akses
        }
        // Mengirim data pemesanan ke view untuk ditampilkan detailnya
        return view('pemesanan.show', compact('pemesanan'));
    }

    /**
     * Menampilkan form untuk mengedit pemesanan tertentu.
     *
     * @param  \App\Models\Pemesanan  $pemesanan
     * @return \Illuminate\Http\Response
     */
    public function edit(Pemesanan $pemesanan)
    {
        // Hanya admin yang diizinkan mengedit pemesanan
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak. Hanya admin yang dapat mengedit pemesanan.');
        }

        $users = User::all();
        $gedung = Gedung::all();
        // Mengirim data pemesanan, user, dan gedung ke view form pengeditan
        return view('pemesanan.edit', compact('pemesanan', 'users', 'gedung'));
    }

    /**
     * Memperbarui pemesanan tertentu di database.
     * Hanya admin yang dapat memperbarui status dan catatan admin.
     * Klien mungkin hanya diizinkan untuk mengunggah bukti pembayaran.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pemesanan  $pemesanan
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Pemesanan $pemesanan)
    {
        // Validasi dasar
        $validationRules = [
            'tanggal_pemesanan' => 'required|date',
            'waktu_mulai' => 'required|date_format:H:i',
            'waktu_selesai' => 'required|date_format:H:i|after:waktu_mulai',
            'catatan_klien' => 'nullable|string',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        // Aturan validasi tambahan khusus untuk admin
        if (Auth::user()->role === 'admin') {
            $validationRules['user_id'] = 'required|exists:users,id';
            $validationRules['gedung_id'] = 'required|exists:gedung,id';
            $validationRules['total_harga'] = 'required|numeric|min:0';
            $validationRules['status'] = 'required|in:pending,dikonfirmasi,ditolak,selesai,dibatalkan';
            $validationRules['catatan_admin'] = 'nullable|string';
        }

        $request->validate($validationRules);

        $dataToUpdate = $request->only([
            'tanggal_pemesanan',
            'waktu_mulai',
            'waktu_selesai',
            'catatan_klien',
        ]);

        // Perbarui data khusus admin jika admin yang melakukan update
        if (Auth::user()->role === 'admin') {
            $dataToUpdate['user_id'] = $request->user_id;
            $dataToUpdate['gedung_id'] = $request->gedung_id;
            $dataToUpdate['total_harga'] = $request->total_harga;
            $dataToUpdate['status'] = $request->status;
            $dataToUpdate['catatan_admin'] = $request->catatan_admin;
        }

        // Logika upload bukti pembayaran (bisa oleh klien atau admin)
        $bukti_pembayaran_path = $pemesanan->bukti_pembayaran;
        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus bukti pembayaran lama jika ada
            if ($pemesanan->bukti_pembayaran && Storage::exists(str_replace('/storage/', 'public/', $pemesanan->bukti_pembayaran))) {
                Storage::delete(str_replace('/storage/', 'public/', $pemesanan->bukti_pembayaran));
            }
            $path = $request->file('bukti_pembayaran')->store('public/bukti_pembayaran');
            $bukti_pembayaran_path = Storage::url($path);
        }
        $dataToUpdate['bukti_pembayaran'] = $bukti_pembayaran_path;


        // Memperbarui data pemesanan di database
        $pemesanan->update($dataToUpdate);

        // Mengarahkan kembali ke halaman detail pemesanan dengan pesan sukses
        return redirect()->route('pemesanan.show', $pemesanan)->with('success', 'Pemesanan berhasil diperbarui.');
    }

    /**
     * Menghapus pemesanan tertentu dari database.
     * Hanya admin yang dapat menghapus pemesanan.
     *
     * @param  \App\Models\Pemesanan  $pemesanan
     * @return \Illuminate\Http\Response
     */
    public function destroy(Pemesanan $pemesanan)
    {
        // Hanya admin yang diizinkan menghapus pemesanan
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Akses Ditolak. Hanya admin yang dapat menghapus pemesanan.');
        }

        // Hapus bukti pembayaran terkait jika ada
        if ($pemesanan->bukti_pembayaran && Storage::exists(str_replace('/storage/', 'public/', $pemesanan->bukti_pembayaran))) {
            Storage::delete(str_replace('/storage/', 'public/', $pemesanan->bukti_pembayaran));
        }

        // Menghapus entri pemesanan dari database
        $pemesanan->delete();

        // Mengarahkan kembali ke halaman daftar pemesanan dengan pesan sukses
        return redirect()->route('pemesanan.index')->with('success', 'Pemesanan berhasil dihapus.');
    }
}

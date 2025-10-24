<?php

namespace App\Http\Controllers;

use App\Models\User; // Impor model User
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Untuk meng-hash password jika admin mengedit password
use Illuminate\Validation\Rule; // Untuk validasi unique pada update

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua pengguna.
     * Hanya admin yang bisa mengakses ini.
     */
    public function index()
    {
        // Mengambil semua pengguna kecuali yang sedang login (opsional) atau semua pengguna
        $users = User::all(); // Mengambil semua user
        // Jika ingin mengecualikan admin yang sedang login:
        // $users = User::where('id', '!=', auth()->id())->get();
        return view('users.index', compact('users'));
    }

    /**
     * Menampilkan detail pengguna tertentu.
     * Hanya admin yang bisa mengakses ini.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * Menampilkan form untuk mengedit pengguna tertentu.
     * Hanya admin yang bisa mengakses ini.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(User $user)
    {
        // Pastikan admin tidak mengedit dirinya sendiri (opsional)
        // if ($user->id === auth()->id()) {
        //     return redirect()->route('dashboard')->with('error', 'Anda tidak bisa mengedit profil Anda sendiri dari sini.');
        // }
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui informasi pengguna tertentu di database.
     * Hanya admin yang bisa mengakses ini.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            // Email harus unik kecuali untuk pengguna yang sedang diedit
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed', // Password bisa kosong jika tidak ingin diubah
            'role' => 'required|in:admin,client', // Validasi role
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;

        // Jika password diisi, hash dan perbarui
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna tertentu dari database.
     * Hanya admin yang bisa mengakses ini.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Http\Response
     */
    public function destroy(User $user)
    {
        // Mencegah admin menghapus dirinya sendiri (sangat penting!)
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }
        
        $user->delete();

        return redirect()->route('users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}

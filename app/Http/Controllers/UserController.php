<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar semua user
     */
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    /**
     * Tampilkan form tambah user
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Simpan user baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:admin,user,dapur',
        ], [
            'username.unique' => 'Username sudah terdaftar',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect('/user')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Tampilkan form edit user
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }

    /**
     * Update data user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'role' => 'required|in:admin,user,dapur',
        ]);

        $user->update($validated);

        return redirect('/user')->with('success', 'User berhasil diperbarui');
    }

    /**
     * Hapus user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Cegah penghapusan user yang dibuat oleh seeder (superAdmin)
        if ($user->is_protected) {
            return redirect('/user')->with('error', 'User ini tidak dapat dihapus karena merupakan akun sistem yang dilindungi.');
        }

        // Cegah user menghapus diri sendiri
        if (auth()->user()->id == $id) {
            return redirect('/user')->with('error', 'Anda tidak bisa menghapus akun sendiri');
        }

        $user->delete();
        return redirect('/user')->with('success', 'User berhasil dihapus');
    }

    /**
     * Reset password user
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|min:6|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect('/user')->with('success', 'Password user berhasil direset');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Daftar semua user - Admin
     */
    public function index()
    {
        $users = User::latest()->get();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan profil user yang sedang login
     */
    public function profile()
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(401);
        }

        return view('user.profil', compact('user'));
    }

    /**
     * Update profil user yang sedang login
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        if (!$user instanceof User) {
            abort(401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'unique:users,email,' . $user->id,
            ],

            'phone' => 'nullable|string|max:20',

            'password' => 'nullable|string|min:6',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->phone = $validated['phone'] ?? null;

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    /**
     * Detail user - Admin
     */
    public function show(int $id)
    {
        $user = User::with('laporans')->findOrFail($id);

        return view('admin.users.detail', compact('user'));
    }

    /**
     * Hapus user - Admin
     */
    public function destroy(int $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return back()->with(
            'success',
            'User berhasil dihapus.'
        );
    }
}
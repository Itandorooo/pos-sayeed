<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        confirmDelete('Hapus User', 'Apakah anda yakin ingin menghapus user ini?');
        return view('users.index', compact('users'));
    }

    public function updateProfile(Request $request)
    {
        $userId = Auth::id();
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $userId,
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
        ]);

        $user = User::findOrFail($userId);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);
        toast()->success('Profil berhasil diperbarui');
        return redirect()->route('dashboard');
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,petugas,pelanggan',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'role.required' => 'Role wajib diisi',
            'role.in' => 'Role tidak valid',
        ]);

        $newRequest = $request->all();

        if (!$id) {
            $newRequest['password'] = Hash::make('12345678');
        }
        User::updateOrCreate(
            ['id' => $id],
            $newRequest
        );
        toast()->success('User berhasil disimpan');
        return redirect()->route('users.index');
    }

    public function gantiPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'old_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ], [
            'old_password.required' => 'Password lama wajib diisi',
            'password.required' => 'Password baru wajib diisi',
            'password.min' => 'Password baru minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sesuai',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                toast()->error($error);
            }
            return redirect()->back()->withInput();
        }

        $user = User::find(Auth::id());

        if (!Hash::check($request->old_password, $user->password)) {
            toast()->error('Password lama tidak sesuai');
            return redirect()->back();
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        toast()->success('Password berhasil diubah');
        return redirect()->route('dashboard');
    }

    public function destroy(String $id)
    {
        $user = User::find($id);

        if (Auth::id() == $user->id) {
            toast()->error('Anda tidak dapat menghapus akun yang sedang login');
            return redirect()->route('users.index');
        }

        $user->delete();
        toast()->success('User berhasil dihapus');
        return redirect()->route('users.index');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);

        $user = User::find($request->id);
        $user->update([
            'password' => Hash::make('12345678'),
        ]);
        toast()->success('Password berhasil direset');
        return redirect()->route('users.index');
    }
}

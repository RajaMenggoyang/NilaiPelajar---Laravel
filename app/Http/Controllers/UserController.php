<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        $targetRole = $request->role;
        $pageTitle = 'Management Semua User';

        if ($targetRole === 'guru') {
            $pageTitle = 'Data Guru';
        } elseif ($targetRole === 'kepsek') {
            $pageTitle = 'Data Kepsek';
        } elseif ($targetRole === 'siswa') {
            $pageTitle = 'Data Murid';
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%");
            });
        }

        // Role filter
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(10)->withQueryString();
        $roles = ['superadmin', 'admin', 'user', 'siswa', 'kepsek', 'guru', 'wakil'];
        $roleLabels = [
            'siswa' => 'NIS',
            'guru' => 'NIP',
            'kepsek' => 'NRKS',
            'wakil' => 'NIP',
            'admin' => 'ID',
            'superadmin' => 'ID',
            'user' => 'ID',
        ];

        return view('users.index', compact('users', 'roles', 'roleLabels', 'pageTitle', 'targetRole'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['superadmin', 'admin', 'user', 'siswa', 'kepsek', 'guru', 'wakil'])],
            'nis' => ['nullable', 'string', 'max:20', 'unique:users'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'nis' => $request->nis,
            'jurusan' => $request->jurusan,
            'kelas' => $request->kelas,
        ]);

        return response()->json(['success' => 'User berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return response()->json($user);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'role' => ['required', Rule::in(['superadmin', 'admin', 'user', 'siswa', 'kepsek', 'guru', 'wakil'])],
            'nis' => ['nullable', 'string', 'max:20', Rule::unique('users')->ignore($id)],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
        ]);

        $data = $request->only(['name', 'email', 'role', 'nis', 'jurusan', 'kelas']);
        
        if ($request->filled('password')) {
            $request->validate(['password' => ['string', 'min:8']]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json(['success' => 'Data user berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return response()->json(['error' => 'Anda tidak bisa menghapus akun sendiri.'], 403);
        }

        $user->delete();

        return response()->json(['success' => 'User berhasil dihapus.']);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Rombel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash; // Added this use statement for Hash

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'siswa');

        if ($request->filled('rombel')) {
            $query->where('kelas', $request->rombel);
        }

        $students = $query->latest()->paginate(10)->withQueryString();
        $rombels = Rombel::all();
        $rombelName = $request->rombel;
        $jurusans = ['RPL', 'AKL', 'BDP'];

        return view('students.index', compact('students', 'rombels', 'jurusans', 'rombelName'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
        ]);

        // Auto-generate email from NIS if not provided (keeping it consistent with User model requirements)
        // Using a dummy domain for internal tracking
        $email = $request->nis . '@siswa.akademika.id';

        User::create([
            'name' => $request->name,
            'email' => $email,
            'nis' => $request->nis,
            'password' => Hash::make('password123'), // Default password
            'role' => 'siswa',
            'jurusan' => $request->jurusan,
            'kelas' => $request->kelas,
        ]);

        return response()->json(['success' => 'Data murid berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);
        return response()->json($student);
    }

    public function update(Request $request, $id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);

        $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:users,nis,' . $id],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $id],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:255'],
        ]);

        $student->update($request->only(['nis', 'name', 'email', 'jurusan', 'kelas']));

        return response()->json(['success' => 'Data murid berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $student = User::where('role', 'siswa')->findOrFail($id);
        $student->delete();

        return response()->json(['success' => 'Data murid berhasil dihapus.']);
    }
}

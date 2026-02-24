<?php

namespace App\Http\Controllers;

use App\Models\Nilai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $query = Nilai::with('user');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $nilais = $query->latest()->paginate(10)->withQueryString();
        $students = User::where('role', 'siswa')->orderBy('name')->get();
        
        // Predefined subjects (common in schools)
        $subjects = [
            'Matematika', 
            'Bahasa Indonesia', 
            'Bahasa Inggris', 
            'IPA', 
            'IPS', 
            'RPL', 
            'AKL', 
            'BDP',
            'PJOK',
            'PAI'
        ];

        return view('nilais.index', compact('nilais', 'students', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $student = User::findOrFail($request->user_id);

        Nilai::create([
            'user_id' => $request->user_id,
            'student_name' => $student->name,
            'subject' => $request->subject,
            'score' => $request->score,
        ]);

        return response()->json(['success' => 'Nilai berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $nilai = Nilai::findOrFail($id);
        return response()->json($nilai);
    }

    public function update(Request $request, $id)
    {
        $nilai = Nilai::findOrFail($id);

        $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $student = User::findOrFail($request->user_id);

        $nilai->update([
            'user_id' => $request->user_id,
            'student_name' => $student->name,
            'subject' => $request->subject,
            'score' => $request->score,
        ]);

        return response()->json(['success' => 'Nilai berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $nilai = Nilai::findOrFail($id);
        $nilai->delete();

        return response()->json(['success' => 'Nilai berhasil dihapus.']);
    }

    public function matrix(Request $request)
    {
        $students = User::where('role', 'siswa')
            ->when($request->filled('jurusan'), function($q) use ($request) {
                $q->where('jurusan', $request->jurusan);
            })
            ->get();

        $subjects = [
            'Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS', 
            'RPL', 'AKL', 'BDP', 'PJOK', 'PAI'
        ];

        // Fetch all grades for these students
        $nilais = Nilai::whereIn('user_id', $students->pluck('id'))->get();

        // Map data to [student_id][subject] = ['id' => id, 'score' => score]
        $matrix = [];
        foreach ($nilais as $n) {
            $matrix[$n->user_id][$n->subject] = [
                'id' => $n->id,
                'score' => $n->score
            ];
        }

        $jurusans = ['RPL', 'AKL', 'BDP'];

        return view('nilais.matrix', compact('students', 'subjects', 'matrix', 'jurusans'));
    }

    public function report($userId)
    {
        $student = User::where('role', 'siswa')->findOrFail($userId);
        $nilais = Nilai::where('user_id', $userId)->get();

        return view('nilais.report', compact('student', 'nilais'));
    }
}

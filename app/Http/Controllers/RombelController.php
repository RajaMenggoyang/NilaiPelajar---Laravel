<?php

namespace App\Http\Controllers;

use App\Models\Rombel;
use Illuminate\Http\Request;

class RombelController extends Controller
{
    public function index(Request $request)
    {
        $query = Rombel::query();

        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        if ($request->filled('tingkat')) {
            $query->where('tingkat', $request->tingkat);
        }

        $rombels = $query->latest()->paginate(10)->withQueryString();
        $jurusans = ['RPL', 'AKL', 'BDP'];
        return view('rombels.index', compact('rombels', 'jurusans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:rombels,name',
            'wali_kelas' => 'required|string',
            'jurusan' => 'required',
            'tingkat' => 'required',
        ]);

        Rombel::create($request->all());

        return response()->json(['success' => 'Rombel berhasil ditambahkan.']);
    }

    public function edit($id)
    {
        $rombel = Rombel::findOrFail($id);
        return response()->json($rombel);
    }

    public function update(Request $request, $id)
    {
        $rombel = Rombel::findOrFail($id);
        
        $request->validate([
            'name' => 'required|unique:rombels,name,'.$id,
            'wali_kelas' => 'required|string',
            'jurusan' => 'required',
            'tingkat' => 'required',
        ]);

        $rombel->update($request->all());

        return response()->json(['success' => 'Rombel berhasil diupdate.']);
    }

    public function destroy($id)
    {
        $rombel = Rombel::findOrFail($id);
        $rombel->delete();

        return response()->json(['success' => 'Rombel berhasil dihapus.']);
    }
}

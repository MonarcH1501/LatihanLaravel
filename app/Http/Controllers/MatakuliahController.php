<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Matakuliah;

class MatakuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Matakuliah::all();
        return view ("matakuliah",['matakuliahs' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("CreateMatakuliah");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_MK' => 'required|string|max:20',
            'nama_matakuliah' =>'required|string|max:255',
            'jurusan' => 'required|string|max:100',
            'id_dosen' => 'required|string|max:100',
            'sks' => 'required|'
        ]);

        Matakuliah::create($request->all());
        return redirect('/matakuliah')->with('success', 'matakuliah telah berhasil di tambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $matakuliah = Matakuliah::FindorFail($id);
        return view('CreateMatakuliah',compact('matakuliah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $matakuliah = Matakuliah::FindorFail($id);
        $request->validate([
            'kode_MK' => 'required|string|max:20',
            'nama_matakuliah' =>'required|string|max:255',
            'jurusan' => 'required|string|max:100',
            'id_dosen' => 'required|string|max:100',
        ]);

        $matakuliah->update($request->all());
        return redirect('/matakuliah')->with('success','matakuliah berhasil di update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $matakuliah = Matakuliah::FindorFail($id);
        $matakuliah -> delete();
        return redirect('/matakuliah')->with('success','matakuliah berhasil dihapus');
    }
}

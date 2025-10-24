<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\mahasiswa;

class MahasiswaController extends Controller
{
    public function index(){

            $data = mahasiswa::all();
            return view ("mahasiswa",['mahasiswas' => $data]);

    }

    public function create(){

        return view ("CreateMahasiswa");

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:table_mahasiswa,nim',
            'name' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|integer|digits:4',
        ]);

        Mahasiswa::create($validated);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mahasiswa = mahasiswa::FindorFail($id);
        return view('CreateMahasiswa',['mahasiswa'=>$mahasiswa]);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = mahasiswa::FindorFail($id);
        $validated = $request->validate([
            'nim' => 'required|string|max:20|unique:table_mahasiswa,nim',
            'name' => 'required|string|max:255',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jurusan' => 'required|string|max:100',
            'angkatan' => 'required|integer|digits:4',
        ]);

        $mahasiswa->update($validated);

          return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mahasiswa = mahasiswa::FindorFail($id);
        $mahasiswa->delete();

        return redirect('/mahasiswa')->with('success','Data Mahasiswa berhasil di hapus');
        
    }


    
}

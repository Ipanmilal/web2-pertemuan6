<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // versi view
    public function index(){
        $mahasiswa = Mahasiswa::with('detail_jurusan')->get();

        return view('mahasiswa.index', compact('mahasiswa'));
    }

    // FORM CREATE
    public function create()
    {
        return view('mahasiswa.create');
    }

    // STORE (CREATE)
    public function store(Request $request)
    {
        Mahasiswa::create($request->all());
        return redirect('/mahasiswa')->with('success', 'Data berhasil ditambahkan');
    }

    // GET BY ID (EDIT FORM)
    public function edit($id)
    {
        $data = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('data'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $data = Mahasiswa::findOrFail($id);
        $data->update($request->all());

        return redirect('/mahasiswa')->with('success', 'Data berhasil diupdate');
    }

    // DELETE
    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return redirect('/mahasiswa')->with('success', 'Data berhasil dihapus');
    }
}

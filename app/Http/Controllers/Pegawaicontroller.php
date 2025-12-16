<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $data = Pegawai::all();
        return view('pegawai.index', compact('data'));
    }

    public function create()
    {
        return view('pegawai.create');
    }

    public function store(Request $request)
    {
        Pegawai::create([
            'nama' => $request->nama,
            'jabatan' => $request->jabatan,
            'no_hp'   => $request->no_hp,
        ]);

        return redirect('/pegawai')->with('success', 'Data berhasil disimpan!');
    }
}

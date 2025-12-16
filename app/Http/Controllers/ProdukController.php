<?php

namespace App\Http\Controllers;

use App\Models\ProdukModel;
//use Illuminate\Container\Attributes\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $data = ProdukModel::all();
        return view('produk.index', compact('data'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => 'required|unique:produk',
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
        ]);

        ProdukModel::create([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);
        Storage::disk('public')->putFileAs('produk',$request->file('gambar'),$request->input('kode_produk'));
        return redirect('/produk')->with('success', 'Produk berhasil ditambahkan!');
    }

    
    public function edit($id)
    {
        $produk = ProdukModel::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    /* ================================
       UPDATE
    ================================= */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_produk' => 'required|unique:produk,kode_produk,' . $id,
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'deskripsi' => 'required',
        ]);

        ProdukModel::findOrFail($id)->update([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga' => $request->harga,
            'deskripsi' => $request->deskripsi,
        ]);
        Storage::disk('public')->putFileAs('produk',$request->file('gambar'),$request->input('kode_produk'));
        return redirect('/produk')->with('success', 'Produk berhasil diperbarui!');
    }

    /* ================================
       HAPUS
    ================================= */
    public function destroy($id)
    {
        ProdukModel::findOrFail($id)->delete();

        return redirect('/produk')->with('success', 'Produk berhasil dihapus!');
    }
}
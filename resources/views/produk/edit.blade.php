@extends('layouts.base')

@section('title')
    Edit Produk
@endsection

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <strong>Edit Produk</strong>
        </div>
        <div class="card-body">

            <form action="{{ url('/produk/update/'.$produk->id) }}" method="POST"enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Kode Produk</label>
                    <input type="text" name="kode_produk" class="form-control" 
                           value="{{ $produk->kode_produk }}" required>
                </div>

                <div class="mb-3">
                    <label>Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control" 
                           value="{{ $produk->nama_produk }}" required>
                </div>

                <div class="mb-3">
                    <label>Harga</label>
                    <input type="number" name="harga" class="form-control" 
                           value="{{ $produk->harga }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <input type="text" name="deskripsi" class="form-control" 
                           value="{{ $produk->deskripsi }}" required>
                </div>
                 <div class="mb-3">
                    <label>gambar</label>
                    <div>
                    <img src="{{ asset('storage/produk/' . $produk->kode_produk) }}" width="100px" alt="{{ $produk->nama_produk }}">
                    </div>
                    <input type="file"name="gambar" class="form-control"required>
               </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ url('/produk') }}" class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
@endsection
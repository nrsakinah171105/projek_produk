@extends('layouts.base')

@section('title')
    Halaman Produk
@endsection

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-betwel;en">
        <a href="{{ url('/produk/create') }}" class="btn btn-primary mb-3">Tambah Data</a>
        <form action="{{ route('auth.logout') }}" method="post">
            @csrf
            <button type="submit" class="btn btn-danger mb-3">logout</button>
        </form>
    </div>
    <div class="card">
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Kode Produk</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>gambar</th>
                        <th width="150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->kode_produk }}</td>
                        <td>{{ $d->nama_produk }}</td>
                        <td>{{ $d->harga }}</td>
                        <td>{{ $d->deskripsi }}</td>

                        <td>
                            <img src="{{ asset('storage/produk/' . $d->kode_produk) }}" width="150px" alt="{{ $d->nama_produk }}">
                        </td>

                        <td>
                            <a href="{{ url('/produk/edit/'.$d->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <a href="{{ url('/produk/hapus/'.$d->id) }}" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus produk ini?')">
                               Hapus
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Data Kosong</td>
                    </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
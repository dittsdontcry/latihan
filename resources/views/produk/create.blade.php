@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('contents')
    <h1 class="mb-0">Tambah Produk Baru</h1>
    <hr />
    <form action="{{ route('produk.store') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col">
                <label for="name" class="form-label">Nama Produk</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan Nama Produk" required>
            </div>
            <div class="col">
                <label for="price" class="form-label">Harga Produk</label>
                <input type="number" id="price" name="price" class="form-control" placeholder="Masukkan Harga Produk" step="0.01" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label for="description" class="form-label">Deskripsi Produk</label>
                <textarea id="description" name="description" class="form-control" placeholder="Masukkan Deskripsi Produk"></textarea>
            </div>
        </div>

        <div class="row">
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form>
@endsection

@extends('layouts.admin')
@section('title', 'Tambah Kategori')
@section('header', 'Tambah Kategori')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" class="form-control" required>
            <button class="btn btn-dark mt-3">Simpan</button>
        </form>
    </div>
</div>
@endsection

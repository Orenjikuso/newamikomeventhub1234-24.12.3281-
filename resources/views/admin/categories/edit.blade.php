@extends('layouts.admin')
@section('title', 'Edit Kategori')
@section('header', 'Edit Kategori')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
            <button class="btn btn-dark mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

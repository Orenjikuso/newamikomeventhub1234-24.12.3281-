@extends('layouts.admin')
@section('title', 'Edit Event')
@section('header', 'Edit Event')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Event</label>
                    <input type="text" name="title" class="form-control" value="{{ $event->title }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $category->id == $event->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4" required>{{ $event->description }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="location" class="form-control" value="{{ $event->location }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tanggal Event</label>
                    <input type="datetime-local" name="event_date" class="form-control" value="{{ \Carbon\Carbon::parse($event->event_date)->format('Y-m-d\TH:i') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga</label>
                    <input type="number" name="price" class="form-control" value="{{ $event->price }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stock" class="form-control" value="{{ $event->stock }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Poster</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
            </div>
            <button class="btn btn-dark mt-4">Update Event</button>
        </form>
    </div>
</div>
@endsection

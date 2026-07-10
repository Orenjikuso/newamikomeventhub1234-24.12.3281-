@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('header', 'Dashboard Admin')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Kategori</h5>
                <p class="text-muted">Kelola kategori event.</p>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-dark">Lihat Kategori</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title">Event</h5>
                <p class="text-muted">Kelola event dan stok tiket.</p>
                <a href="{{ route('admin.events.index') }}" class="btn btn-dark">Lihat Event</a>
            </div>
        </div>
    </div>
</div>
@endsection

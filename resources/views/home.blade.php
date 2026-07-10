@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2 class="fw-bold">Temukan event favorit Anda</h2>
            <p class="text-muted">Cari konser, seminar, dan olahraga dengan mudah.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('home') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari nama event">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" name="location" class="form-control" value="{{ request('location') }}" placeholder="Lokasi">
        </div>
        <div class="col-md-2">
            <button class="btn btn-dark w-100">Cari</button>
        </div>
    </form>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        @forelse($events as $event)
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    @if($event->image)
                        <img src="{{ asset($event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 220px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-light text-dark">{{ $event->category->name ?? 'Umum' }}</span>
                        <h5 class="card-title mt-2 fw-bold">{{ $event->title }}</h5>
                        <p class="text-muted small mb-2"><i class="bi bi-calendar3"></i> {{ 
Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}</p>
                        <p class="text-muted small mb-2"><i class="bi bi-geo-alt"></i> {{ $event->location }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div>
                                <div class="small text-muted">Mulai dari</div>
                                <div class="fw-bold">Rp {{ number_format($event->price, 0, ',', '.') }}</div>
                            </div>
                            <a href="{{ route('event.show', $event) }}" class="btn btn-outline-dark btn-sm">Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">Tidak ada event yang cocok.</div>
        @endforelse
    </div>

    <div class="mt-4">{{ $events->links() }}</div>
</div>
@endsection

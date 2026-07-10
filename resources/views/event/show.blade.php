@extends('layouts.app')
@section('title', $event->title)

@section('content')
<div class="container">
    <a href="{{ route('home') }}" class="btn btn-link ps-0">← Kembali</a>
    <div class="row g-4">
        <div class="col-lg-7">
            @if($event->image)
                <img src="{{ asset($event->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $event->title }}">
            @endif
            <h2 class="fw-bold mt-4">{{ $event->title }}</h2>
            <p class="text-muted">{{ $event->description }}</p>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold">Beli Tiket</h4>
                    <div class="mb-3 text-muted">{{ $event->category->name ?? 'Umum' }}</div>
                    <div class="mb-2"><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($event->event_date)->format('d M Y, H:i') }}</div>
                    <div class="mb-2"><i class="bi bi-geo-alt"></i> {{ $event->location }}</div>
                    <div class="mb-3"><strong>Harga:</strong> Rp {{ number_format($event->price, 0, ',', '.') }}</div>
                    <div class="mb-3"><strong>Stok:</strong> {{ $event->stock }} tiket</div>
                    @if($errors->any())
                        <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
                    @endif
                    @auth
                        @if(Auth::user()->role === 'user')
                            <form method="POST" action="{{ route('user.cart.store', $event) }}">
                                @csrf
                                <label class="form-label">Jumlah Tiket</label>
                                <select name="qty" class="form-select mb-3">
                                    @for($i = 1; $i <= min($event->stock, 5); $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                                <button class="btn btn-dark w-100">Beli Tiket</button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>Admin tidak dapat membeli</button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-dark w-100">Login untuk membeli</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

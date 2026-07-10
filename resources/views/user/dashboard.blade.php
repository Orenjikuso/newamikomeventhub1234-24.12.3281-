@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="container">
    <h2 class="fw-bold mb-4">Dashboard Tiket Saya</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Keranjang</h5>
                    @if($carts->count())
                        @foreach($carts as $cart)
                            <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                                <div>
                                    <div class="fw-semibold">{{ $cart->event->title }}</div>
                                    <div class="small text-muted">{{ $cart->qty }} tiket</div>
                                </div>
                                <div class="fw-bold">Rp {{ number_format($cart->event->price * $cart->qty, 0, ',', '.') }}</div>
                            </div>
                        @endforeach
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="fs-5">Total</div>
                            <div class="fs-5 fw-bold">Rp {{ number_format($totalCartPrice, 0, ',', '.') }}</div>
                        </div>
                        <form method="POST" action="{{ route('user.checkout') }}" class="mt-4">
                            @csrf
                            <button class="btn btn-dark w-100">Lanjutkan Pembayaran</button>
                        </form>
                    @else
                        <div class="text-muted">Keranjang Anda masih kosong.</div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Riwayat Transaksi</h5>
                    @if($transactions->count())
                        @foreach($transactions as $transaction)
                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <span class="small text-muted">{{ $transaction->order_id }}</span>
                                    <span class="badge bg-{{ $transaction->status === 'paid' ? 'success' : ($transaction->status === 'pending' ? 'warning text-dark' : 'danger') }}">{{ strtoupper($transaction->status) }}</span>
                                </div>
                                <div class="fw-bold mt-2">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</div>
                                @if($transaction->status === 'pending')
                                    <a href="{{ route('user.payment.complete', $transaction) }}" class="btn btn-sm btn-outline-dark mt-2">Selesaikan pembayaran</a>
                                @endif
                                @if($transaction->status === 'paid' && $transaction->tickets->count())
                                    <a href="{{ route('user.ticket.show', $transaction->tickets->first()) }}" class="btn btn-sm btn-dark mt-2">Lihat E-Tiket</a>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="text-muted">Belum ada transaksi.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'E-Tiket')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4 text-center">
                    <h3 class="fw-bold">E-Tiket Event</h3>
                    <div class="text-muted mb-3">{{ $ticket->ticket_code }}</div>
                    <div class="my-3">
                        {!! QrCode::size(220)->generate($ticket->ticket_code) !!}
                    </div>
                    <h5 class="fw-bold">{{ $ticket->event->title }}</h5>
                    <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($ticket->event->event_date)->format('d M Y, H:i') }}</p>
                    <p class="text-muted">{{ $ticket->event->location }}</p>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-outline-dark">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

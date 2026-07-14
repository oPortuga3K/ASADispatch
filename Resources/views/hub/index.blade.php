@extends('app')

@section('title', 'Dispatch Center - PaxStudio')

@section('content')
<style>
    :root {
        --hub-bg: #20242a;
        --hub-accent: #518ce5;
        --hub-text: #f5f6f7;
    }
    .dispatch-header { 
        background: #282c32 !important; 
        padding: 30px; 
        border-radius: 12px; 
        border: 1px solid #32363e !important; 
        margin-bottom: 30px; 
        border-left: 6px solid var(--hub-accent) !important; 
    }
    .dispatch-header h1 {
        color: #fff !important;
    }
    .booking-card { 
        background: #282c32 !important; 
        border-radius: 12px; 
        border: 1px solid #32363e !important; 
        transition: all 0.3s; 
        overflow: hidden; 
        margin-bottom: 20px; 
        color: #f5f6f7 !important;
    }
    .booking-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(0,0,0,0.2); 
    }
    .booking-card .text-muted {
        color: #8a94a6 !important;
    }
    .airport-badge { 
        background: #20242a !important; 
        color: #fff !important; 
        font-weight: 800; 
        padding: 5px 12px; 
        border-radius: 6px; 
        font-size: 1.1rem; 
    }
    .flight-divider { 
        border-top: 2px dashed #32363e !important; 
        flex-grow: 1; 
        margin: 0 15px; 
        position: relative; 
    }
    .flight-divider::after { 
        content: '\f072'; 
        font-family: 'Font Awesome 5 Free'; 
        font-weight: 900; 
        position: absolute; 
        top: -10px; 
        left: 50%; 
        background: #282c32 !important; 
        padding: 0 10px; 
        color: var(--hub-accent); 
    }
    .booking-card .bg-light {
        background-color: rgba(255, 255, 255, 0.02) !important;
        border-bottom: 1px solid #32363e !important;
    }
    .booking-card .btn-outline-primary {
        border-color: #518ce5 !important;
        color: #518ce5 !important;
    }
    .booking-card .btn-outline-primary:hover {
        background: #518ce5 !important;
        color: #fff !important;
    }
</style>

<div class="container-fluid py-4" style="background: var(--hub-bg); min-height: 100vh;">
    <div class="max-w-7xl mx-auto">
        {{-- Header --}}
        <div class="dispatch-header shadow-sm d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-bold mb-1 text-white">Dispatch Center</h1>
                <p class="text-muted mb-0">Manage your active flight bookings and prepare your loadsheets.</p>
            </div>
            <div class="text-end">
                <span class="badge bg-primary rounded-pill px-3 py-2">{{ $bids->count() }} Active Bookings</span>
            </div>
        </div>

        @if($bids->isEmpty())
            <div class="text-center py-5 bg-card rounded-3 shadow-sm border border-secondary border-opacity-25" style="background: #282c32; border-color: #32363e !important;">
                <i class="fas fa-plane-arrival fa-4x text-muted mb-3" style="opacity:0.3;"></i>
                <h4 class="text-white">No active bookings found.</h4>
                <p class="text-muted">Go to the flight schedule to book your next flight.</p>
                <a href="{{ route('frontend.flights.index') }}" class="btn btn-primary px-4">Book a Flight</a>
            </div>
        @else
            <div class="row">
                @foreach($bids as $bid)
                    <div class="col-lg-6">
                        <div class="booking-card shadow-sm">
                            <div class="p-0 border-bottom d-flex align-items-center justify-content-between bg-light px-3 py-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $bid->flight->airline->logo }}" style="height: 25px; margin-right: 10px;" alt="logo">
                                    <span class="fw-bold text-primary">{{ $bid->flight->airline->code }}{{ $bid->flight->flight_number }}</span>
                                </div>
                                <span class="badge bg-white text-dark border">{{ $bid->aircraft->registration ?? 'TBD' }}</span>
                            </div>
                            <div class="p-4">
                                {{-- Route --}}
                                <div class="d-flex align-items-center mb-4">
                                    <div class="text-center">
                                        <div class="airport-badge">{{ $bid->flight->dpt_airport_id }}</div>
                                        <div class="small text-muted mt-1">{{ $bid->flight->dpt_airport->name }}</div>
                                    </div>
                                    <div class="flight-divider"></div>
                                    <div class="text-center">
                                        <div class="airport-badge">{{ $bid->flight->arr_airport_id }}</div>
                                        <div class="small text-muted mt-1">{{ $bid->flight->arr_airport->name }}</div>
                                    </div>
                                </div>

                                {{-- Info Grid --}}
                                <div class="row g-3 mb-4 text-center">
                                    <div class="col-4">
                                        <div class="small text-muted">Flight Time</div>
                                        <div class="fw-bold">{{ $bid->flight->flight_time }}m</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="small text-muted">Distance</div>
                                        <div class="fw-bold">{{ $bid->flight->distance }}nm</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="small text-muted">Type</div>
                                        <div class="fw-bold text-uppercase">{{ $bid->flight->flight_type }}</div>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="d-grid gap-2">
                                    @if($bid->simbrief)
                                        <a href="{{ route('paxstudio.ofp', ['id' => $bid->simbrief->id]) }}" class="btn btn-primary py-2 shadow-sm">
                                            <i class="fas fa-file-invoice me-2"></i> View Briefing (OFP)
                                        </a>
                                        <a href="{{ route('paxstudio.loadsheet', ['flight_id' => $bid->id]) }}" class="btn btn-outline-primary py-2 border-dashed">
                                            <i class="fas fa-weight-hanging me-2"></i> Update Loadsheet
                                        </a>
                                    @else
                                        <a href="{{ route('paxstudio.loadsheet', ['flight_id' => $bid->id]) }}" class="btn btn-primary py-2 shadow-sm">
                                            <i class="fas fa-weight-hanging me-2"></i> Prepare Loadsheet
                                        </a>
                                    @endif

                                    <form action="{{ route('paxstudio.cancel') }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?')">
                                        @csrf
                                        <input type="hidden" name="bid_id" value="{{ $bid->id }}">
                                        <button type="submit" class="btn btn-link btn-sm text-danger mt-1 w-100 text-decoration-none">
                                            <i class="fas fa-times me-1"></i> Cancel Booking
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

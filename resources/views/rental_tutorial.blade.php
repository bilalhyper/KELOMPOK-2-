@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-white">Data Fetching Tutorial</h1>

    <!-- A. Units Listing (Filtered by 'trail') -->
    <div class="mb-5">
        <h2 class="text-white">Units (Category: Trail)</h2>
        <div class="row">
            @foreach($units as $unit)
                <div class="col-md-4 mb-3">
                    <div class="card bg-dark text-white border-secondary">
                        <div class="card-body">
                            <h5 class="card-title">{{ $unit->name }}</h5>
                            <p class="card-text">Price: Rp {{ number_format($unit->price, 0, ',', '.') }}</p>
                            <a href="{{ route('tutorial.unit.show', $unit->id) }}" class="btn btn-primary btn-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- C. Trips Listing (With Pagination) -->
    <div class="mb-5">
        <h2 class="text-white">Trips</h2>
        <div class="row">
            @forelse($trips as $trip)
                <div class="col-md-4 mb-3">
                    <div class="card bg-dark text-white border-secondary">
                        <div class="card-body">
                            <h5 class="card-title">{{ $trip->name }}</h5>
                            <p class="card-text">Destination: {{ $trip->destination }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">No trips found.</p>
            @endforelse
        </div>
        <!-- Pagination Links for Trips -->
        <div class="d-flex justify-content-center mt-3">
            {{ $trips->links() }}
        </div>
    </div>

    <!-- D. Orders Listing (With Eager-Loaded Relationships) -->
    <div class="mb-5">
        <h2 class="text-white">Orders</h2>
        <div class="table-responsive">
            <table class="table table-dark table-hover table-bordered border-secondary">
                <thead>
                    <tr>
                        <th>User Name</th>
                        <th>Unit Name</th>
                        <th>Trip Name</th>
                        <th>Booking Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <!-- Accessing Eager-Loaded Relationships -->
                            <td>{{ $order->user->name ?? 'N/A' }}</td>
                            <td>{{ $order->unit->name ?? 'N/A' }}</td>
                            <td>{{ $order->trip->name ?? 'N/A' }}</td>
                            <td>{{ $order->start_date }}</td>
                            <td>
                                <span class="badge {{ $order->status == 'completed' ? 'bg-success' : ($order->status == 'pending' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Pagination Links for Orders -->
        <div class="d-flex justify-content-center mt-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    body {
        background-color: #0A0A0A;
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-5px);
        border-color: #F1780F !important;
    }
    .pagination .page-link {
        background-color: #1a1a1a;
        border-color: #333;
        color: #fff;
    }
    .pagination .active .page-link {
        background-color: #F1780F;
        border-color: #F1780F;
    }
</style>
@endsection

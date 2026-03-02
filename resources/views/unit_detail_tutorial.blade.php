@extends('layouts.app')

@section('content')
<div class="container py-5 text-white">
    <h1 class="mb-4">Unit Details: {{ $unit->name }}</h1>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card bg-dark text-white border-secondary p-4">
                <h3>Specifications</h3>
                <ul class="list-unstyled">
                    <li><strong>Category:</strong> {{ ucfirst($unit->category) }}</li>
                    <li><strong>Price:</strong> Rp {{ number_format($unit->price, 0, ',', '.') }}</li>
                    <li><strong>Status:</strong> {{ $unit->status }}</li>
                    <li><strong>CC:</strong> {{ $unit->cc }}cc</li>
                    <li><strong>Transmission:</strong> {{ $unit->transmission }}</li>
                </ul>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card bg-dark text-white border-secondary p-4">
                <h3>Related Orders</h3>
                @if($unit->orders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-dark table-sm table-hover border-secondary">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Status</th>
                                    <th>Booking Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($unit->orders as $order)
                                    <tr>
                                        <!-- Accessing Eager-Loaded User through Order relationship -->
                                        <td>{{ $order->user->name ?? 'N/A' }}</td>
                                        <td>{{ ucfirst($order->status) }}</td>
                                        <td>{{ $order->start_date }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">No orders for this unit yet.</p>
                @endif
            </div>
        </div>
    </div>

    <a href="{{ route('tutorial.rental') }}" class="btn btn-outline-light">Back to Listing</a>
</div>
@endsection

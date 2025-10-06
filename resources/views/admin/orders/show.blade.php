@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="row">
    <div class="col-12">
        <h1>Order #{{ $order->id }} Details</h1>
        <div class="card">
            <div class="card-body">
                <p><strong>Note:</strong> {{ $order->note }}</p>
                <p><strong>Status:</strong> {{ $order->status }}</p>
                <p><strong>Provider:</strong> {{ $order->provider?->name ?? 'N/A' }}</p>
                <p><strong>Client:</strong> {{ $order->client?->name ?? 'N/A' }}</p>
                <p><strong>Service:</strong> {{ $order->service?->name ?? 'N/A' }}</p>
                <p><strong>Created At:</strong> {{ $order->created_at }}</p>
                <p><strong>Updated At:</strong> {{ $order->updated_at }}</p>
            </div>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary mt-3">Back to Orders</a>
    </div>
</div>
@endsection

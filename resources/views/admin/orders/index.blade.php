@extends('layouts.admin')

@section('title', 'Orders Management')

@section('content')
<div class="row">
    <div class="col-12">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Orders</h1>
        </div>

        <form method="GET" action="{{ route('orders.index') }}" class="mb-4">
            <div class="row g-2 align-items-end">

                <div class="col-md-3">
                    <label for="search" class="form-label">Search by Client Name</label>
                    <input type="text" name="search" id="search" class="form-control"
                        value="{{ request('search') }}" placeholder="Enter client name...">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="order_by" class="form-label">Sort by</label>
                    <select name="order_by" id="order_by" class="form-select">
                        <option value="created_at" {{ request('order_by') == 'created_at' ? 'selected' : '' }}>Created Date</option>
                        <option value="status" {{ request('order_by') == 'status' ? 'selected' : '' }}>Status</option>
                        <option value="id" {{ request('order_by') == 'id' ? 'selected' : '' }}>Order ID</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label for="order_direction" class="form-label">Direction</label>
                    <select name="order_direction" id="order_direction" class="form-select">
                        <option value="asc" {{ request('order_direction') == 'asc' ? 'selected' : '' }}>Ascending</option>
                        <option value="desc" {{ request('order_direction') == 'desc' ? 'selected' : '' }}>Descending</option>
                    </select>
                </div>

                <div class="col-md-1 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Apply</button>
                    <a href="{{ route('orders.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </div>
        </form>

        @if($orders->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Note</th>
                            <th>Status</th>
                            <th>Provider</th>
                            <th>Client</th>
                            <th>Service</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ Str::limit($order->note, 50) }}</td>
                            <td>
                                <span class="badge 
                                    @if($order->status == 'pending') bg-warning 
                                    @elseif($order->status == 'accepted') bg-info 
                                    @elseif($order->status == 'completed') bg-success 
                                    @elseif($order->status == 'cancelled') bg-danger 
                                    @else bg-secondary @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>{{ $order->provider?->name ?? 'N/A' }}</td>
                            <td>{{ $order->client?->name ?? 'N/A' }}</td>
                            <td>{{ $order->service?->name ?? 'N/A' }}</td>
                            <td>{{ $order->created_at?->format('M d, Y') ?? '-' }}</td>
                            <td>{{ $order->updated_at?->format('M d, Y') ?? '-' }}</td>
                            <td>
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $orders->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <h3 class="text-muted">No orders found</h3>
            </div>
        @endif
    </div>
</div>
@endsection

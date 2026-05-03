@extends('admin.layouts.master')

@section('title', 'Order Details - Admin')

@section('page-title', 'Order Details')

@section('content')
<div class="page-content">
    <div class="order-header">
        <h2>Order #{{ $order->order_number }}</h2>
        <div class="badges">
            <span class="badge badge-{{ $order->status_color }}">{{ ucfirst($order->status) }}</span>
            <span class="badge badge-{{ $order->payment_status_color }}">{{ ucfirst($order->payment_status) }}</span>
        </div>
    </div>
    
    <div class="order-details">
        <div class="detail-card">
            <h3>Customer Information</h3>
            <div class="detail-row">
                <span class="detail-label">Name:</span>
                <span>{{ $order->user->name }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span>{{ $order->user->email }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phone:</span>
                <span>{{ $order->user->phone ?? 'Not provided' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Shipping Address:</span>
                <span>{{ $order->shipping_address ?? 'Not provided' }}</span>
            </div>
        </div>
        
        <div class="detail-card">
            <h3>Order Information</h3>
            <div class="detail-row">
                <span class="detail-label">Order Date:</span>
                <span>{{ $order->created_at->format('F d, Y g:i A') }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Subtotal:</span>
                <span>₱{{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Shipping Fee:</span>
                <span>₱{{ number_format($order->shipping_fee, 2) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total:</span>
                <span><strong>₱{{ number_format($order->total, 2) }}</strong></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Method:</span>
                <span>{{ ucfirst($order->payment_method ?? 'Not specified') }}</span>
            </div>
        </div>
        
        @if($order->delivery)
        <div class="detail-card">
            <h3>Delivery Information</h3>
            <div class="detail-row">
                <span class="detail-label">Status:</span>
                <span class="badge badge-{{ $order->delivery->status_color }}">{{ ucfirst($order->delivery->status) }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Tracking Number:</span>
                <span>{{ $order->delivery->tracking_number ?? 'Not available' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Shipped At:</span>
                <span>{{ $order->delivery->shipped_at ? $order->delivery->shipped_at->format('F d, Y g:i A') : 'Not shipped' }}</span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Delivered At:</span>
                <span>{{ $order->delivery->delivered_at ? $order->delivery->delivered_at->format('F d, Y g:i A') : 'Not delivered' }}</span>
            </div>
        </div>
        @endif
    </div>
    
    <div class="order-items">
        <h3>Order Items</h3>
        <table class="items-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td>₱{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₱{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="form-actions">
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
        
        @if($order->canCancel())
        <form method="POST" action="{{ route('admin.orders.cancel', $order->id) }}" style="display: inline;">
            @csrf
            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this order?')">
                Cancel Order
            </button>
        </form>
        @endif
    </div>
</div>

<style>
.page-content { padding: 2rem; }
.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}
.order-header h2 { margin: 0; }
.badges { display: flex; gap: 0.5rem; }
.order-details {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}
.detail-card {
    background: var(--admin-bg-card);
    border: 1px solid var(--admin-border);
    border-radius: 8px;
    padding: 1.5rem;
}
.detail-card h3 {
    margin: 0 0 1rem;
    font-size: 1.1rem;
    color: var(--admin-primary);
}
.detail-row {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid var(--admin-border);
}
.detail-label { color: var(--admin-text-secondary); }
.order-items {
    background: var(--admin-bg-card);
    border: 1px solid var(--admin-border);
    border-radius: 8px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}
.order-items h3 { margin: 0 0 1rem; }
.items-table {
    width: 100%;
    border-collapse: collapse;
}
.items-table th,
.items-table td {
    padding: 0.75rem;
    text-align: left;
    border-bottom: 1px solid var(--admin-border);
}
.badge {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-size: 0.875rem;
    font-weight: 500;
}
.badge-success { background: #d1fae5; color: #065f46; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-error { background: #fee2e2; color: #991b1b; }
.badge-info { background: #dbeafe; color: #1e40af; }
.badge-primary { background: #d1d5db; color: #374151; }
.form-actions {
    display: flex;
    gap: 1rem;
}
</style>
@endsection
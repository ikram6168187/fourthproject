<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">📦 My Orders</h3>

    @if($orders->isEmpty())
        <div class="alert alert-info">You have no orders yet.</div>
    @else
        <div class="row">
            @foreach($orders as $order)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Order ID: {{ $order->id }}</h5>
                        <p class="card-text">
                            <strong>Status:</strong> 
                            <span class="@if($order->status=='pending') text-warning 
                                         @elseif($order->status=='verified') text-success 
                                         @elseif($order->status=='cancel') text-danger 
                                         @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>
                        <p class="card-text"><strong>Total:</strong> Rs {{ number_format($order->total_amount, 2) }}</p>
                        <a href="{{ route('orders.view', $order->id) }}" class="btn btn-primary btn-sm">View Details</a>
                    </div>
                   
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
<a href="{{ route('cart.show') }}" class="btn btn-secondary mb-3">
    ⬅ Back
</a>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

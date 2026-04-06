<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">📄 Order Details - Order #{{ $order->id }}</h3>

    <div class="card shadow-sm mb-3 p-3">
        <p><strong>Status:</strong> 
            <span class="@if($order->status=='pending') text-warning
                         @elseif($order->status=='verified') text-success
                         @elseif($order->status=='cancel') text-danger
                         @endif">
                {{ ucfirst($order->status) }}
            </span>
        </p>
        <p><strong>Total Amount:</strong> Rs {{ number_format($order->total_amount, 2) }}</p>
        <p><strong>Final Amount:</strong> Rs {{ number_format($order->final_amount, 2) }}</p>
    </div>

    <h5 class="mb-3">Items in this Order:</h5>
    <div class="table-responsive">
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Item Name</th>
                    <th>Price (Rs)</th>
                    <th>Quantity</th>
                    <th>Subtotal (Rs)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->item->name }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="4" class="text-end">Total</th>
                    <th>Rs {{ number_format($order->total_amount, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    @if(Auth::user()->role == 'admin')
    <a href="{{ route('orders.manage') }}" class="btn btn-primary mt-3">⬅ Back to Manage Orders</a>
@else
    <a href="{{ route('orders.my') }}" class="btn btn-primary mt-3">⬅ Back to My Orders</a>
@endif

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

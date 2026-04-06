<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders (Admin)</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h3 class="mb-4">📝 Manage Orders (Admin)</h3>

<div class="text-end mb-3">
    <a href="{{ route('items.index') }}" class="btn btn-secondary">
        ⬅ Back
    </a>
</div>


    @if($orders->isEmpty())
        <div class="alert alert-info">No orders found.</div>
    @else
        <div class="row">
            @foreach($orders as $order)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm p-3">
                    <div class="card-body">
                        <p><strong>User:</strong> {{ $order->user->name }}</p>
                        <p><strong>Order ID:</strong> {{ $order->id }}</p>
                        <p>
                            <strong>Status:</strong> 
                            <span class="@if($order->status=='pending') text-warning 
                                         @elseif($order->status=='verified') text-success 
                                         @elseif($order->status=='cancelled') text-danger 
                                         @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </p>

                        <form action="{{ route('orders.updateStatus', $order->id) }}" method="POST" class="d-flex gap-2 mt-2">
                            @csrf
                            <select name="status" class="form-select" style="width:200px;">
                                <option value="pending" {{ $order->status=='pending'?'selected':'' }}>Pending</option>
                                <option value="verified" {{ $order->status=='verified'?'selected':'' }}>Verified</option>
                                <option value="cancelled" {{ $order->status=='cancelled'?'selected':'' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn btn-success">Update</button>
                      <a href="{{ route('admin.order.view', $order->id) }}" class="btn btn-primary btn-sm">
                            View Details
                          </a>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>🛒 Cart Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script>
    function calculateTotal() {
        let total = 0;

        document.querySelectorAll(".item-check").forEach(ch => {
            let itemId = ch.value;
            let qtyInput = document.querySelector(`input[name='quantity[${itemId}]']`);
            let quantity = qtyInput ? parseInt(qtyInput.value) : 1;
            let price = parseFloat(ch.dataset.price);

            if (ch.checked && !isNaN(price) && !isNaN(quantity)) {
                total += price * quantity;
            }
        });

        document.getElementById("totalAmount").innerText = total.toFixed(2);
    }
    </script>

    <style>
        /* FIX: Prevent buttons from disappearing */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>
</head>

<body class="bg-light">

@if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
@endif

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white text-center">
            <h3>🛒 Items in Cart</h3>
        </div>

        <div class="card-body">
            @if($cartItems->isEmpty())
                <p class="text-center text-muted">No items added to cart yet.</p>
            @else

            <!-- ================= MAIN FORM START ================= -->
            <form action="{{ route('orders.place') }}" method="POST">
                @csrf

                <div class="row">
                    @foreach($cartItems as $item)
                    <div class="col-md-4 mb-4">
                        <div class="card shadow">

                            @if(isset($item->item->image))
                                <img src="{{ asset('storage/'.$item->item->image) }}" class="card-img-top" alt="">
                            @endif

                            <div class="card-body text-center">

                                <!-- CHECKBOX -->
                                <input type="checkbox"
                                       name="selected_items[]"
                                       value="{{ $item->id }}"
                                       class="form-check-input item-check mb-2"
                                       data-price="{{ $item->item->price ?? $item->price }}"
                                       onclick="calculateTotal()">

                                <!-- QUANTITY -->
                                <input type="number"
                                       name="quantity[{{ $item->id }}]"
                                       value="{{ $item->quantity ?? 1 }}"
                                       min="1"
                                       class="form-control quantity-input mb-2"
                                       oninput="calculateTotal()"
                                       style="width: 70px; display:inline-block;">

                                <p class="fw-bold">💰 Rs {{ number_format($item->item->price ?? $item->price, 2) }}</p>

                                <a href="#"
                                   class="btn btn-danger btn-sm"
                                   onclick="event.preventDefault(); document.getElementById('remove-form-{{ $item->id }}').submit();">
                                   🗑 Remove
                                </a>

                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- TOTAL AMOUNT -->
                <div class="alert alert-info text-end">
                    <strong>Total Selected: Rs <span id="totalAmount">0</span></strong>
                </div>

                <!-- FIXED BUTTONS (NEVER HIDE) -->
                <div class="action-buttons mt-3">
                    <button type="submit" class="btn btn-success">
                        🛒 Place Order
                    </button>

                    <a href="{{ route('orders.my') }}" class="btn btn-primary">
                        📦 Show My Orders
                    </a>
                </div>

            </form>

            @foreach($cartItems as $item)
                <form id="remove-form-{{ $item->id }}" action="{{ route('cart.destroy', $item->id) }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach

            @endif
           
<a href="{{ route('items.index') }}" class="btn btn-secondary mb-3">
    ⬅ Back
</a>

        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

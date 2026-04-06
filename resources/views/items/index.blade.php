<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>All Items view</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .item-card {
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .item-card:hover {
      transform: scale(1.02);
      box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
    }
    .item-img {
      height: 200px;
      object-fit: cover;
      border-bottom: 1px solid #ddd;
    }

  </style>
</head>

<body>
<div class="container mt-5">
  <div class="card shadow-lg">
    <div class="card-header bg-primary text-white text-center">
      <h3>📋 All Items view</h3>
    </div>

    <div class="card-body bg-light">
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      @if($items->isEmpty())
        <p class="text-center text-muted">No items found. Add some new items.</p>
      @else

      <!-- ✅ Grid Layout -->
      <div class="row">
        @foreach($items as $index => $item)
          <div class="col-md-4 mb-4">
            <div class="card item-card h-100">

              <!-- Image -->
              @if($item->image)
                <img src="{{ asset('storage/'.$item->image) }}" class="card-img-top item-img" alt="Item Image">
              @else
                <img src="{{ asset('images/no-image.png') }}" class="card-img-top item-img" alt="No Image">
              @endif

              <div class="card-body">
                <h5 class="card-title text-primary fw-bold">{{ $item->name }}</h5>
                <p class="card-text mb-1"><strong>Description:</strong> {{ $item->description }}</p>
                <p class="card-text mb-1"><strong>Purchase Rate:</strong> {{ $item->purchase_rate }}</p>
                <p class="card-text mb-1"><strong>Sale Rate:</strong> {{ $item->sale_rate }}</p>
                <p class="card-text mb-1"><strong>Tax:</strong> {{ $item->tax }}</p>
                <p class="card-text mb-1"><strong>Net Rate:</strong> {{ $item->net_rate }}</p>
                <p class="card-text mb-1"><strong>Category:</strong> {{ $item->category }}</p>
                <p class="card-text mb-1"><strong>Quantity:</strong> {{ $item->quantity }}</p>
                <p class="card-text mb-1"><strong>Unit:</strong> {{ $item->unit }}</p>
                <p class="card-text mb-1"><strong>Barcode:</strong> {{ $item->barcode }}</p>
                <p class="card-text"><strong>PCT Code:</strong> {{ $item->pct_code }}</p>
              </div>

             <!-- Buttons Section -->
<div class="mt-3 d-flex justify-content-between">
  @if(auth()->user()->role === 'admin')
              <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">Edit</a>
              <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-danger">Delete</button>
              </form>
          @endif

  <!-- 🛒 Add to Cart Button -->
 @if(auth()->check() && auth()->user()->role === 'user')
    <form action="{{ route('cart.add', $item->id) }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success btn-sm">
            🛒 Add to Cart
        </button>
    </form>
@endif


</div>

            </div>
          </div>
        @endforeach
      </div>
      @endif
    </div>

   @if(auth()->check() && auth()->user()->role === 'admin')
    <a href="{{ route('items.create') }}" class="btn btn-primary">+ Add New cart item</a>
@endif

  </div>
</div>

<div class="container mt-4 d-flex justify-content-end">
  @if(auth()->user()->role === 'user')
    <a href="{{ route('cart.show') }}" class="btn btn-success">
      🛒 View Cart
    </a>
  @endif
</div>



@if(auth()->user()->role === 'admin')
<div class="text-end mt-3">
    <a href="{{ route('admin.users') }}" class="btn btn-primary">👥 Manage Users</a>
</div>
@endif



<!-- Check if logged-in user is admin -->
@if(Auth::user()->role === 'admin')
    <div class="mb-3 text-end" style="display:flex; gap: 10px;">
        <a href="{{ route('orders.manage') }}" class="btn btn-primary">
            🧑‍💼 manage orders
        </a>
    </div>
@endif

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="button" class="btn btn-danger" onclick="confirmLogout()">🚪 Logout</button>
</form>

<script>
  function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
      document.getElementById('logout-form').submit();
    }
  }
</script>

</body>
</html>

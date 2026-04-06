<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg p-4">
    <h3 class="text-center mb-4">✏️ Edit Item</h3>

    <form action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Item Name</label>
        <input type="text" name="name" value="{{ old('name', $item->name) }}" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ old('description', $item->description) }}</textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">Sale Rate</label>
        <input type="number" name="sale_rate" value="{{ old('sale_rate', $item->sale_rate) }}" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Quantity</label>
        <input type="number" name="quantity" value="{{ old('quantity', $item->quantity) }}" class="form-control">
      </div>

     <div class="mb-3">
    <label>Category</label>
    <select name="category" class="form-control">
        <option value="Electronics" {{ $item->category == 'Electronics' ? 'selected' : '' }}>Electronics</option>
        <option value="Clothing" {{ $item->category == 'Clothing' ? 'selected' : '' }}>Clothing</option>
        <option value="Groceries" {{ $item->category == 'Groceries' ? 'selected' : '' }}>Groceries</option>
        <option value="Other" {{ $item->category == 'Other' ? 'selected' : '' }}>Other</option>
    </select>
</div>

<div class="mb-3">
    <label>Unit</label>
    <select name="unit" class="form-control">
        <option value="Piece" {{ $item->unit == 'Piece' ? 'selected' : '' }}>Piece</option>
        <option value="Kg" {{ $item->unit == 'Kg' ? 'selected' : '' }}>Kg</option>
        <option value="Liter" {{ $item->unit == 'Liter' ? 'selected' : '' }}>Liter</option>
    </select>
</div>


      <div class="mb-3">
        <label class="form-label">Change Image</label>
        <input type="file" name="image" class="form-control">
        @if($item->image)
          <img src="{{ asset('storage/'.$item->image) }}" width="100" class="mt-2 rounded shadow">
        @endif
      </div>

      <div class="text-center">
        <button type="submit" class="btn btn-primary">💾 Update</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">↩ Back</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>


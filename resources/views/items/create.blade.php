<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Cart Item</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script> <!-- for icons -->
  <style>
    body {
      background-color: #f9eef1;
    }
    .header {
      background-color: #d6a46e;
      color: white;
      padding: 15px;
      text-align: center;
      font-size: 24px;
      font-weight: bold;
      border-radius: 0 0 20px 20px;
    }
    .profile-pic-container {
      text-align: center;
      position: relative;
      margin-top: 30px;
    }
    .profile-pic {
      width: 150px;
      height: 150px;
      border-radius: 50%;
      background-color: #eee;
      border: 3px solid #d6a46e;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      overflow: hidden;
      position: relative;
    }
    .profile-pic img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    .camera-icon {
      position: absolute;
      bottom: 5px;
      right: 38%;
      background-color: #fff;
      border: 2px solid #d6a46e;
      border-radius: 50%;
      padding: 8px;
      cursor: pointer;
      transition: 0.2s;
    }
    .camera-icon:hover {
      background-color: #d6a46e;
      color: white;
    }
    label {
      font-weight: 600;
      margin-top: 10px;
    }
    .input-icon {
      position: relative;
    }
    .input-icon i {
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: gray;
    }
    .input-icon input, 
    .input-icon select,
    .input-icon textarea {
      padding-left: 35px !important;
      border-radius: 8px;
    }
  </style>
</head>

<body >
  <div class="header">Add cart Item</div>

  <div class="container mt-3" style="max-width: 700px;">

    <div class="card shadow-lg p-1 mx-auto" style="width: 90%; max-width: 700px;">

      
      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif

      <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Profile Image -->
        <div class="profile-pic-container">
          <div class="profile-pic" id="imagePreview">
            <img id="previewImage" src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="Preview">
          </div>
          
          <label for="imageUpload" class="camera-icon">
            <i data-lucide="camera"></i>
          </label>
          <input type="file" id="imageUpload" name="image" class="d-none" accept="image/*">
        </div>

        <!-- Item Name -->
        <label for="name">Item Name</label>
        <div class="input-icon mb-3">
          <i data-lucide="tag"></i>
          <input type="text" name="name" id="name" class="form-control" placeholder="Enter Item Name" required>
        </div>

        <!-- Description -->
        <label for="description">Description</label>
        <div class="input-icon mb-3">
          <i data-lucide="file-text"></i>
          <textarea name="description" id="description" class="form-control" placeholder="Write a short description..."></textarea>
        </div>

        <!-- Rates -->
        <div class="row">
          <div class="col-md-6">
            <label>Purchase Rate</label>
            <div class="input-icon mb-3">
              <i data-lucide="shopping-bag"></i>
              <input type="number" name="purchase_rate" class="form-control" placeholder="Enter purchase rate">
            </div>
          </div>
          <div class="col-md-6">
            <label>Sale Rate</label>
            <div class="input-icon mb-3">
              <i data-lucide="dollar-sign"></i>
              <input type="number" name="sale_rate" class="form-control" placeholder="Enter sale rate">
            </div>
          </div>
        </div>

        <!-- Tax & Net Rate -->
        <div class="row">
          <div class="col-md-6">
            <label>Tax (%)</label>
            <div class="input-icon mb-3">
              <i data-lucide="percent"></i>
              <input type="number" step="0.01" name="tax" id="tax" class="form-control" placeholder="Tax percentage">
            </div>
          </div>
          <div class="col-md-6">
            <label>Net Rate</label>
            <div class="input-icon mb-3">
              <i data-lucide="calculator"></i>
              <input type="text" id="net_rate" name="net_rate" class="form-control" placeholder="Auto calculated" readonly>
            </div>
          </div>
        </div>

        <!-- Category -->
        <label>Category</label>
        <div class="input-icon mb-3">
          <i data-lucide="layers"></i>
          <select name="category" class="form-select">
            <option selected disabled>Choose Category</option>
            <option>Electronics</option>
            <option>Grocery</option>
            <option>Clothing</option>
            <option>Cosmetics</option>
               <option>Other</option>
          </select>
        </div>

        <!-- Quantity & Units -->
        <div class="row">
          <div class="col-md-6">
            <label>Quantity</label>
            <div class="input-icon mb-3">
              <i data-lucide="hash"></i>
              <input type="number" name="quantity" class="form-control" placeholder="Quantity">
            </div>
          </div>
          <div class="col-md-6">
            <label>Unit</label>
            <div class="input-icon mb-3">
              <i data-lucide="package"></i>
              <select name="unit" class="form-select">
                <option selected disabled>Select Unit</option>
                <option>Piece</option>
                <option>Kg</option>
                <option>Litre</option>
                <option>Box</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Barcode & PCT Code -->
        <div class="row">
          <div class="col-md-6">
            <label>Barcode</label>
            <div class="input-icon mb-3">
              <i data-lucide="barcode"></i>
              <input type="text" name="barcode" class="form-control" placeholder="Barcode">
            </div>
          </div>
          <div class="col-md-6">
            <label>PCT Code</label>
            <div class="input-icon mb-3">
              <i data-lucide="code"></i>
              <input type="text" name="pct_code" class="form-control" placeholder="PCT Code">
            </div>
          </div>
        </div>

        <!-- Submit -->
        <button type="submit" class="btn btn-primary w-100 mt-3">register the Cart Item</button>

      </form>
    </div>
  </div>
<div class="text-center mt-3">
  <a href="{{ route('items.index') }}" class="btn btn-secondary">📋 View All carted Items</a>
</div>

  <script>
    lucide.createIcons();

    // Image preview
    document.getElementById('imageUpload').addEventListener('change', function(event) {
      const [file] = event.target.files;
      if (file) {
        document.getElementById('previewImage').src = URL.createObjectURL(file);
      }
    });

    // Auto calculate Net Rate
    const saleRate = document.querySelector('[name="sale_rate"]');
    const tax = document.querySelector('[name="tax"]');
    const netRate = document.getElementById('net_rate');

    function calcNet() {
      let sale = parseFloat(saleRate.value) || 0;
      let taxVal = parseFloat(tax.value) || 0;
      let net = sale + (sale * taxVal / 100);
      netRate.value = net.toFixed(2);
    }

    saleRate.addEventListener('input', calcNet);
    tax.addEventListener('input', calcNet);
  </script>

</body>
</html>

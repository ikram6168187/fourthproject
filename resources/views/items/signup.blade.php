<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Signup </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #d4fc79, #96e6a1);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card {
      border: none;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }
    .card-header {
      background: #28a745 !important;
    }
    .input-group-text {
      background-color: #f8f9fa;
      border-right: none;
    }
    .form-control {
      border-left: none;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #28a745;
    }
    .toggle-password {
      cursor: pointer;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="card col-md-6 col-lg-5 mx-auto">
      <div class="card-header text-white text-center py-3">
        <h3 class="mb-0"><i class="bi bi-person-plus-fill"></i> Signup</h3>
      </div>
      <div class="card-body p-4">

        {{-- Error Messages --}}
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        {{-- Signup Form --}}
        <form action="{{ route('items.signup.store') }}" method="POST">
          @csrf

          <!-- Full Name -->
          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
              <input type="text" name="name" class="form-control" placeholder="Enter your full name" required>
            </div>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
              <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
              <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
              <span class="input-group-text toggle-password" onclick="togglePassword('password', this)">
                <i class="bi bi-eye-slash-fill"></i>
              </span>
            </div>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
              <input type="password" name="password_confirmation" class="form-control" id="confirmPassword" placeholder="Re-enter password" required>
              <span class="input-group-text toggle-password" onclick="togglePassword('confirmPassword', this)">
                <i class="bi bi-eye-slash-fill"></i>
              </span>
            </div>
          </div>

          <!-- Signup Button -->
          <button type="submit" class="btn btn-success w-100 py-2 mt-2">
            <i class="bi bi-check-circle-fill"></i> Signup
          </button>
        </form>

        <!-- Login Link -->
        <p class="text-center mt-3 mb-0">
          Already have an account?
          <a href="{{ route('items.login.show') }}" class="text-decoration-none fw-bold text-success">Login</a>
        </p>
      </div>
    </div>
  </div>

  <script>
    function togglePassword(id, icon) {
      const input = document.getElementById(id);
      const eyeIcon = icon.querySelector('i');
      if (input.type === "password") {
        input.type = "text";
        eyeIcon.classList.remove("bi-eye-slash-fill");
        eyeIcon.classList.add("bi-eye-fill");
      } else {
        input.type = "password";
        eyeIcon.classList.remove("bi-eye-fill");
        eyeIcon.classList.add("bi-eye-slash-fill");
      }
    }
  </script>
</body>
</html>

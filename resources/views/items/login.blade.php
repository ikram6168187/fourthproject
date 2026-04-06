<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>

  <!-- ✅ Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- ✅ Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #2e8bff, #f9ca3c);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
      width: 400px;
      padding: 30px;
    }
    .login-card h3 {
      text-align: center;
      margin-bottom: 25px;
      color: #333;
      font-weight: bold;
    }
    .input-group-text {
      background-color: #f0f0f0;
      border-right: none;
    }
    .form-control {
      border-left: none;
    }
    .form-control:focus {
      box-shadow: none;
      border-color: #2e8bff;
    }
    .btn-login {
      background-color: #2e8bff;
      border: none;
      font-weight: 600;
    }
    .btn-login:hover {
      background-color: #1d6fe1;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3>🔐 Login</h3>

    {{-- ✅ Error Message --}}
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- ✅ Success Message --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ✅ Login Form --}}
    <form action="{{ route('items.login.store') }}" method="POST">
      @csrf

      <!-- Email Input -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Email</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
          <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
      </div>

      <!-- Password Input -->
      <div class="mb-3">
        <label class="form-label fw-semibold">Password</label>
        <div class="input-group">
          <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
          <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
          <span class="input-group-text" id="togglePassword" style="cursor: pointer;">
            <i class="bi bi-eye-fill"></i>
          </span>
        </div>
      </div>

      <button type="submit" class="btn btn-login w-100 text-white mt-3">Login</button>
    </form>

    <p class="text-center mt-3 mb-0">
      Don’t have an account? 
      <a href="{{ route('items.signup.show') }}" class="text-primary fw-bold">Sign up here</a>
    </p>
  </div>

  <!-- ✅ Password Toggle Script -->
  <script>
    const togglePassword = document.querySelector('#togglePassword');
    const password = document.querySelector('#password');
    togglePassword.addEventListener('click', () => {
      const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
      password.setAttribute('type', type);
      togglePassword.innerHTML = type === 'password' 
        ? '<i class="bi bi-eye-fill"></i>' 
        : '<i class="bi bi-eye-slash-fill"></i>';
    });
  </script>

</body>
</html>

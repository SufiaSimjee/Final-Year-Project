<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Zaw Min Mobile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
</head>

<body class="bg-light d-flex flex-column min-vh-100">

  <nav class="navbar navbar-light bg-white shadow-sm mb-5">
    <div class="container">
      <span class="navbar-brand mb-0 h4 fw-bold">Zaw Min Mobile</span>
    </div>
  </nav>

  <div class="container d-flex justify-content-center align-items-center flex-grow-1">
    <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 400px;">
      <div class="card-body p-4 p-md-5">

        <h3 class="text-center fw-bold mb-4">Login</h3>

        <x-auth-validation-errors class="mb-3 text-danger" :errors="$errors" />

        <form method="POST" action="{{ route('login') }}">
          @csrf

          <!-- Email -->
          <div class="mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-envelope"></i></span>
              <input type="email" class="form-control" name="email" placeholder="Enter email" required>
            </div>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <div class="input-group">
              <span class="input-group-text"><i class="bi bi-lock"></i></span>
              <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-4">
            <!-- Show Password -->
            <div class="form-check mb-0">
              <input class="form-check-input" type="checkbox" id="showPassword">
              <label class="form-check-label" for="showPassword">
                Show Password
              </label>
            </div>

            <a href="{{ route('password.request') }}" class="small text-decoration-none">Forgot Password?</a>
          </div>

          <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">Log In</button>
        </form>

        <p class="text-center text-muted mt-4 small mb-0">© 2025 Zaw Min Mobile Inventory System</p>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const passwordInput = document.getElementById('password');
    const showPasswordCheckbox = document.getElementById('showPassword');

    showPasswordCheckbox.addEventListener('change', () => {
      passwordInput.type = showPasswordCheckbox.checked ? 'text' : 'password';
    });
  </script>

</body>
</html>

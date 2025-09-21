<x-guest-layout>
    <!-- Reset Password Card -->
    <div class="container d-flex justify-content-center align-items-center flex-grow-1" style="min-height: 80vh;">
        <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 500px;">
            <div class="card-body p-4 p-md-5 text-center">

                <!-- Title -->
                <h3 class="fw-bold mb-4">Reset Password</h3>

                <!-- Description -->
                <p class="text-muted mb-4">
                    Enter your email and new password to reset your account password.
                </p>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4 text-danger" :errors="$errors" />

                <!-- Form -->
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input id="email" type="email" name="email" placeholder="Email"
                               value="{{ old('email', $request->email) }}" required autofocus
                               class="form-control">
                    </div>

                    <!-- Password -->
                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input id="password" type="password" name="password" placeholder="Password" required
                               class="form-control">
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Confirm Password" required class="form-control">
                    </div>

                    <!-- Show Password Checkbox -->
                    <div class="form-check text-start mb-4">
                        <input class="form-check-input" type="checkbox" id="showPassword">
                        <label class="form-check-label" for="showPassword">
                            Show Password
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary rounded-pill py-2">
                            Reset Password
                        </button>
                    </div>

                </form>

                <!-- Back to Login -->
                <p class="text-center mb-0">
                    <a href="{{ route('login') }}" class="text-primary text-decoration-none">
                        ← Back to Login
                    </a>
                </p>

            </div>
        </div>
    </div>

    <!-- Show Password Script -->
    <script>
        const password = document.getElementById('password');
        const passwordConfirm = document.getElementById('password_confirmation');
        const showPasswordCheckbox = document.getElementById('showPassword');

        showPasswordCheckbox.addEventListener('change', () => {
            const type = showPasswordCheckbox.checked ? 'text' : 'password';
            password.type = type;
            passwordConfirm.type = type;
        });
    </script>
</x-guest-layout>

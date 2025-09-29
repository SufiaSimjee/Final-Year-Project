<x-guest-layout>
    <!-- Forgot Password Card -->
    <div class="container d-flex justify-content-center align-items-center flex-grow-1" style="min-height: 80vh;">
        <div class="card shadow-lg border-0 rounded-4 w-100" style="max-width: 500px;">
            <div class="card-body p-4 p-md-5">

                <!-- Title -->
                <h3 class="text-center fw-bold mb-4">Forgot Password</h3>

                <!-- Description -->
                <p class="text-muted text-center mb-4">
                    Forgot your password? No problem. Just enter your email and we will send a password reset link.
                </p>

                <!-- Session Status -->
                @if (session('status'))
                <div class="alert alert-primary small mb-3">
                    {{ session('status') }}
                </div>
                @endif

                <!-- Validation Errors -->
                @if ($errors->any())
                <div class="alert alert-danger small mb-3">
                    <div class="mb-0">
                        @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Form -->
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-4 input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input id="email" type="email" name="email" placeholder="Enter your email" required
                            class="form-control">
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-dark rounded-pill py-2">
                            Send Password Reset Link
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
</x-guest-layout>

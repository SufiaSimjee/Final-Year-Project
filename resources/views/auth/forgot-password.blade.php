<x-guest-layout>
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-sm rounded-lg w-100 my-3" style="max-width: 450px;">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">Forgot Password</h2>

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
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="form-group mb-3">
                        <label for="email" class="sr-only">Email</label>
                        <input id="email" type="email" name="email" placeholder="Email" required
                            class="form-control form-control rounded" value="{{ old('email') }}">
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary btn-block btn rounded">
                            Send Password Reset Link
                        </button>
                    </div>

                    <p class="text-center mt-3">
                        <a href="{{ route('login') }}">Back to Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
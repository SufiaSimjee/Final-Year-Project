<x-guest-layout>
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-sm rounded-lg w-100 my-3" style="max-width: 450px;">
            <div class="card-body p-4 text-center">
                <h2 class="card-title mb-3">Reset Password</h2>

                <p class="text-muted mb-4">
                    Enter your email and new password to reset your account password.
                </p>

                <!-- Validation Errors -->
                <x-auth-validation-errors class="mb-4" :errors="$errors" />

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <!-- Password Reset Token -->
                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <!-- Email Address -->
                    <div class="form-group mb-3">
                        <label for="email" class="sr-only">Email</label>
                        <input id="email" type="email" name="email" placeholder="Email"
                               value="{{ old('email', $request->email) }}" required autofocus
                               class="form-control rounded">
                    </div>

                    <!-- Password -->
                    <div class="form-group mb-3">
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" type="password" name="password" placeholder="Password" required
                               class="form-control rounded">
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group mb-3">
                        <label for="password_confirmation" class="sr-only">Confirm Password</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               placeholder="Confirm Password" required class="form-control rounded">
                    </div>

                    <!-- Submit Button -->
                    <div class="form-group mb-3">
                        <button type="submit" class="btn btn-primary btn-block rounded">
                            Reset Password
                        </button>
                    </div>

                    <!-- Back to Login -->
                    <p class="mt-2 mb-0 small">
                        <a href="{{ route('login') }}">Back to Login</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>

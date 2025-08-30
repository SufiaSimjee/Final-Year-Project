<x-guest-layout>
    <div class="card shadow-sm w-100" style="max-width: 450px;">
        <div class="card-body p-4 text-center">
            <h2 class="card-title mb-3">Reset Password</h2>

            <p class="text-muted mb-4">
                Enter your email and new password to reset your account password.
            </p>

            {{-- Validation Errors --}}
            <x-auth-validation-errors class="mb-4" :errors="$errors" />

            <form method="POST" action="{{ route('password.update') }}">
                @csrf

                {{-- Password Reset Token --}}
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- Email Address --}}
                <div class="mb-3">
                    <label for="email"><i class="zmdi zmdi-account material-icons-name"></i></label>
                    <input id="email" type="email" name="email" placeholder="Email"
                           value="{{ old('email', $request->email) }}" required autofocus
                           class="form-control">
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password"><i class="zmdi zmdi-lock"></i></label>
                    <input id="password" type="password" name="password" placeholder="Password" required
                           class="form-control">
                </div>

                {{-- Confirm Password --}}
                <div class="mb-3">
                    <label for="password_confirmation"><i class="zmdi zmdi-lock-outline"></i></label>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           placeholder="Confirm Password" required class="form-control">
                </div>

                {{-- Submit Button --}}
                <div class="mb-3">
                    <button type="submit" class="form-submit w-100" style="border: none; margin-top: 0;">
                        Reset Password
                    </button>
                </div>

                {{-- Back to Login --}}
                <p class="mt-2 mb-0 small">
                    <a href="{{ route('login') }}">Back to Login</a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>

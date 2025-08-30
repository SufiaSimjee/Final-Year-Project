<x-guest-layout>
    <div class="main">
        <section class="sign-in">
            <div class="container">
                <div class="signin-content">
                    <div class="signin-form" style="width: 100%; max-width: 450px; margin: auto;">
                        <h2 class="form-title text-center mb-4">Forgot Password</h2>

                        <p class="text-muted text-center mb-4">
                            Forgot your password? No problem.
                             Just enter your email and we will send a password reset link.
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
                                <label for="email"><i class="zmdi zmdi-email"></i></label>
                                <input id="email" type="email" name="email" placeholder="Email" required class="form-input" value="{{ old('email') }}">
                            </div>

                            <!-- Submit Button -->
                            <div class="form-group form-button">
                                <input type="submit" class="form-submit w-100" value="Send Password Reset Link">
                            </div>

                            <p class="text-center mt-3">
                                <a href="{{ route('login') }}" class="signup-image-link">Back to Login</a>
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-guest-layout>

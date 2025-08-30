<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zaw Min Mobile - Verify Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend') }}/css/style.css">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-sm w-100" style="max-width: 450px;">
        <div class="card-body text-center p-4">
            <h2 class="card-title mb-3">Verify Your Email</h2>

            <p class="text-muted mb-4">
                Thanks for signing up! Please verify your email by clicking the link we sent.
                Didn't receive it? You can resend below.
            </p>

            {{-- Success message --}}
            @if (session('status') == 'verification-link-sent')
            <div class="alert alert-primary small">
                A new verification link has been sent to your email.
            </div>
            @endif

            {{-- Error messages --}}
            @if ($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Resend Verification Email --}}
            <form method="POST" action="{{ route('verification.send') }}" class="mb-3">
                @csrf
                <button type="submit" class="form-submit w-100" style="border: none; margin-top: 0px;">
                    Resend Verification Email
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
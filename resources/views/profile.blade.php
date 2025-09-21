@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    
                    <!-- Card Header -->
                    <div class="card-header text-center bg-light">
                        <h1 class="fw-bold my-4">My Profile</h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">

                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Profile Form -->
                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PUT')

                            <!-- Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Name</label>
                                <input class="form-control py-3" id="name" name="name" type="text" 
                                       value="{{ auth()->user()->name }}" required>
                            </div>

                            <!-- Email (readonly) -->
                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    Email <small class="text-muted">(cannot be changed)</small>
                                </label>
                                <input class="form-control py-3" id="email" type="email" 
                                       value="{{ auth()->user()->email }}" readonly>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone</label>
                                <input class="form-control py-3" id="phone" name="phone" type="text" 
                                       value="{{ auth()->user()->phone }}" required>
                            </div>

                            <!-- Password Section -->
                            <div class="border rounded p-3 mb-4 bg-light">
                                <h6 class="fw-bold mb-3">Change Password</h6>

                                <!-- New Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        New Password <small class="text-muted">(leave blank to keep current)</small>
                                    </label>
                                    <input class="form-control" id="password" name="password" type="password" placeholder="Enter new password">
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm new password">
                                </div>

                                <!-- Show Password Checkbox -->
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="showPassword">
                                    <label class="form-check-label" for="showPassword">Show Password</label>
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button class="btn btn-primary w-100 py-2 rounded-pill" type="submit">
                                Update Profile
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Show Password Script -->
    <script>
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const showPasswordCheckbox = document.getElementById('showPassword');

        showPasswordCheckbox.addEventListener('change', () => {
            passwordInput.type = showPasswordCheckbox.checked ? 'text' : 'password';
            confirmInput.type = showPasswordCheckbox.checked ? 'text' : 'password';
        });
    </script>
</main>
@endsection

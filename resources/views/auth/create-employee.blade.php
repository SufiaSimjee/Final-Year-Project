@extends('layouts.admin_master')

@section('content')
<main class="bg-light py-5">
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card shadow-lg border-0 rounded-lg mt-5">

                    <!-- Card Header -->
                    <div class="card-header bg-light">
                        <h1 class="text-center my-4">Add New User</h1>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body">
                        <!-- Display Validation Errors -->
                        <x-alert-errors class="mb-4" />

                        <!-- Add User Form -->
                        <form method="POST" action="{{ route('admin.store-employee') }}">
                            @csrf

                            <!-- Full Name -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input class="form-control " id="name" name="name" type="text" 
                                       placeholder="Enter full name" value="{{ old('name') }}" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input class="form-control " id="email" name="email" type="email" 
                                       placeholder="Enter email address" value="{{ old('email') }}" required>
                            </div>

                            <!-- Phone -->
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input class="form-control" id="phone" name="phone" type="text" 
                                       placeholder="Enter phone number" value="{{ old('phone') }}" required>
                            </div>

                            <!-- Password Section -->
                            <div class="border rounded p-3 mb-4 bg-light">
                                <h6 class="fw-bold mb-3">Set Password</h6>

                                <div class="mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input class="form-control" id="password" name="password" type="password" placeholder="Enter password" required>
                                </div>

                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                                    <input class="form-control" id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm password" required>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="show_passwords">
                                    <label class="form-check-label" for="show_passwords">Show Passwords</label>
                                </div>
                            </div>

                            <!-- Role Selection -->
                            <div class="mb-4">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role">
                                    @if(auth()->user()->role === 'admin')
                                        <option value="employee" {{ old('role', 'employee') == 'employee' ? 'selected' : '' }}>Employee</option>
                                        <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    @elseif(auth()->user()->role === 'manager')
                                        <option value="employee" {{ old('role', 'employee') == 'employee' ? 'selected' : '' }}>Employee</option>
                                    @endif
                                </select>
                            </div>

                            <!-- Submit Button -->
                            <button class="btn btn-dark w-100 py-2 rounded-pill" type="submit">Add New User</button>
                            <button type="reset" class="btn btn-secondary w-100 rounded-pill mt-3">Reset</button>
                        </form>

                        <!-- Info Text -->
                        <p class="mt-3 text-muted text-center">
                            An email verification link will be sent to the user's email.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Show/Hide Password Script -->
    <script>
        document.getElementById('show_passwords').addEventListener('change', function() {
            const type = this.checked ? 'text' : 'password';
            document.getElementById('password').type = type;
            document.getElementById('password_confirmation').type = type;
        });
    </script>
</main>
@endsection

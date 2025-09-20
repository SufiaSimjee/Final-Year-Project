@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h1 class="text-center font-weight-light my-4"><b>Add New User</b></h1>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />
                        <form method="POST" action="{{ route('admin.store-employee') }}">
                            @csrf

                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input class="form-control py-4" name="name" type="text" placeholder="Enter full name" value="{{ old('name') }}" required />
                            </div>

                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input class="form-control py-4" name="email" type="email" placeholder="Enter email address" value="{{ old('email') }}" required />
                            </div>

                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input class="form-control py-4" name="phone" type="text" placeholder="Enter phone number" value="{{ old('phone') }}" required />
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input id="password" class="form-control py-4" name="password" type="password" placeholder="Enter password" required />
                            </div>

                            <div class="form-group">
                                <label>Confirm Password</label>
                                <input id="password_confirmation" class="form-control py-4" name="password_confirmation" type="password" placeholder="Confirm password" required />
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="show_passwords">
                                <label class="form-check-label" for="show_passwords">Show Passwords</label>
                            </div>

                            {{-- Role selection --}}
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select class="form-control" name="role">
                                    @if(auth()->user()->role === 'admin')
                                    <option value="employee" {{ old('role', 'employee') == 'employee' ? 'selected' : '' }}>Employee</option>
                                    <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    @elseif(auth()->user()->role === 'manager')
                                    <option value="employee" {{ old('role', 'employee') == 'employee' ? 'selected' : '' }}>Employee</option>
                                    @endif
                                </select>
                            </div>

                            <button class="btn btn-primary btn-block" type="submit">Add New User</button>
                        </form>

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

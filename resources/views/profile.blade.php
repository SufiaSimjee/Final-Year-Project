@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg border-0 rounded-lg mt-5">
                    <div class="card-header">
                        <h1 class="text-center font-weight-light my-4"><b>My Profile</b></h1>
                    </div>
                    <div class="card-body">
                        <x-alert-errors />

                        <form method="POST" action="{{ route('profile.update') }}">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label for="name">Name</label>
                                <input class="form-control py-4" id="name" name="name" type="text" value="{{ auth()->user()->name }}" required />
                            </div>

                            <div class="form-group mb-3">
                                <label for="email">Email <small class="text-muted">(cannot be changed as it is used for login and verification)</small></label>
                                <input class="form-control py-4" id="email" type="email" value="{{ auth()->user()->email }}" readonly />
                            </div>

                            <div class="form-group mb-3">
                                <label for="phone">Phone</label>
                                <input class="form-control py-4" id="phone" name="phone" type="text" value="{{ auth()->user()->phone }}" required />
                            </div>

                            <div class="form-group mb-3">
                                <label for="password">New Password <small class="text-muted">(leave blank to keep current password)</small></label>
                                <input class="form-control py-4" id="password" name="password" type="password" placeholder="Enter new password" />
                            </div>

                            <div class="form-group mb-3">
                                <label for="password_confirmation">Confirm Password</label>
                                <input class="form-control py-4" id="password_confirmation" name="password_confirmation" type="password" placeholder="Confirm new password" />
                            </div>

                            <button class="btn btn-primary btn-block" type="submit">Update Profile</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
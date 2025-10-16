@extends('layouts.admin')

@section('title', 'Change Password - Admin')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="p-4 shadow-lg card" style="width: 100%; max-width: 500px; border-radius: 15px;">
        <h3 class="mb-4 text-center" style="color: #2575fc;">Change Password</h3>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.update.password') }}">
            @csrf
            <div class="mb-3">
                <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                <input type="password" name="current_password" class="form-control" placeholder="Enter current password" required>
            </div>

            <div class="mb-3">
                <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
            </div>

            <div class="mb-3">
                <label for="new_password_confirmation" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                <input type="password" name="new_password_confirmation" class="form-control" placeholder="Confirm new password" required>
            </div>

            <button type="submit" class="py-2 btn btn-primary w-100" style="border-radius: 50px;">Update Password</button>
        </form>

        <a href="{{ route('admin.dashboard') }}" class="py-2 mt-3 btn btn-secondary w-100" style="border-radius: 50px;">Back to Dashboard</a>
    </div>
</div>
@endsection

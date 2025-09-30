@extends('layouts.app')

@section('content')
<h2>Register User</h2>
<form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
        @error('full_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
    </div>
    <div class="form-group">
    <label for="profile_picture">Profile Picture</label>
    <input type="file" class="form-control" name="profile_picture" id="profile_picture">

    @error('profile_picture')
        <div class="text-danger">The profile picture is greater than 2MB</div>
    @enderror
    </div>
    <button class="btn btn-success">Register</button>
</form>
@endsection

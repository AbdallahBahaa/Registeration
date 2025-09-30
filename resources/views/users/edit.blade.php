@extends('layouts.app')

@section('content')
<h2>Edit User</h2>
<form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->full_name) }}">
        @error('full_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
    </div>
    <div class="mb-3">
        <label>Profile Picture</label>
        @if($user->profile_picture)
            <p><img src="{{ asset('storage/'.$user->profile_picture) }}" width="120"></p>
        @endif
        <input type="file" name="profile_picture" class="form-control">
        @error('profile_picture')
        <div class="text-danger">The profile picture is greater than 2MB</div>
    @enderror
    </div>
    <button class="btn btn-success">Update</button>
</form>
@endsection

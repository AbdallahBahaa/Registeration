@extends('layouts.app')

@section('content')
<h2>User Details</h2>
<div class="card p-3">
    <p><strong>Full Name:</strong> {{ $user->full_name }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Phone:</strong> {{ $user->phone ?? '-' }}</p>
    <p><strong>Registered At:</strong> {{ $user->created_at }}</p>
    @if($user->profile_picture)
        <p><img src="{{ asset('storage/'.$user->profile_picture) }}" width="120"></p>
    @endif
</div>
<a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection

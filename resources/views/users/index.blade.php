@extends('layouts.app')

@section('content')
<h2>Users List</h2>
<a href="{{ route('users.create') }}" class="btn btn-primary mb-3">+ Register New User</a>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Registered At</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($users as $index => $user)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $user->full_name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->phone ?? '-' }}</td>
                <td>{{ $user->created_at->format('Y-m-d H:i') }}</td>
                <td>
                    @if($user->profile_picture)
                    <img src="{{ asset('storage/profile_picture/' . basename($user->profile_picture)) }}" 
                    width="50" height="50" alt="Profile Picture">
                    @else
                    No Image
                    @endif
                </td>

                <td>
                    <a href="{{ route('users.show', $user->id) }}" class="btn btn-info btn-sm">View</a>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Delete this user?')" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center">No users found.</td></tr>
        @endforelse
    </tbody>
</table>
{{ $users->links() }}
@endsection

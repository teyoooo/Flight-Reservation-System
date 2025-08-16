<!-- resources/views/admin/user.blade.php -->

@extends('layouts.mainlayout')

@section('content')
<div class="card">
    <div class="card-body">
        <h1>Users Accounts</h1>

        <form action="{{ route('admin.storeuser') }}" method="POST" class="mb-3">
            @csrf
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Enter name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" class="form-control" placeholder="Enter email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="Enter password" required>
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirm Password:</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" placeholder="Confirm password" required>
            </div>
            <!-- Add more fields for other user details as needed -->
            <button type="submit" class="btn btn-success">Create User</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th>Actions</th> 
                </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->created_at }}</td>
        <td>{{ $user->updated_at }}</td>
        <td>
            <!-- Edit button -->
            <a href="{{ route('admin.edituser', $user->id) }}" class="btn btn-primary">Edit</a>
            <!-- Delete button -->
            <form action="{{ route('admin.deleteuser', $user->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
            </form>
        </td>
    </tr>
@endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.mainlayout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Passenger Details</div>

                <div class="card-body">
                    <!-- Add content here -->
                    @if($passengers->isEmpty())
                        <p>No passengers found.</p>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Booking ID</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Created At</th>
                                    <th>Updated At</th>
                                    <th>Action</th> <!-- Add this column for the edit button -->
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($passengers as $passenger)
                                    <tr>
                                        <td>{{ $passenger->id }}</td>
                                        <td>{{ $passenger->booking_id }}</td>
                                        <td>{{ $passenger->passenger_name }}</td>
                                        <td>{{ $passenger->passenger_contact }}</td>
                                        <td>{{ $passenger->created_at }}</td>
                                        <td>{{ $passenger->updated_at }}</td>
                                        <td>
                                            <a href="{{ route('passenger.edit', $passenger->id) }}" class="btn btn-primary">Edit</a>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

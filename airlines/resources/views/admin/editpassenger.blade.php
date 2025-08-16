<!-- resources/views/passenger/editpassnger.blade.php -->



@extends('layouts.mainlayout')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Passenger</div>

                <div class="card-body">
                    <!-- Add edit form here -->
                    <form action="{{ route('passenger.update', $passenger->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="passenger_name" class="form-label">Passenger Name</label>
                            <input type="text" class="form-control" id="passenger_name" name="passenger_name" value="{{ $passenger->passenger_name }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="passenger_contact" class="form-label">Passenger Contact</label>
                            <input type="text" class="form-control" id="passenger_contact" name="passenger_contact" value="{{ $passenger->passenger_contact }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

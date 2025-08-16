@extends('layouts.mainlayout')

@section('content')
<div class="container">
    <h1 class="mb-4">ADD FLIGHT DETAILS</h1>
    <form action="{{ route('flight.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="departure_date" class="form-label">Departure Date:</label>
            <input type="date" class="form-control" id="departure_date" name="departure_date" required>
        </div>

        <div class="mb-3">
            <label for="departure_time" class="form-label">Departure Time:</label>
            <input type="time" class="form-control" id="departure_time" name="departure_time" required>
        </div>

        <div class="mb-3">
            <label for="arrival_date" class="form-label">Arrival Date:</label>
            <input type="date" class="form-control" id="arrival_date" name="arrival_date" required>
        </div>

        <div class="mb-3">
            <label for="arrival_time" class="form-label">Arrival Time:</label>
            <input type="time" class="form-control" id="arrival_time" name="arrival_time" required>
        </div>

        <div class="mb-3">
            <label for="from" class="form-label">From:</label>
            <input type="text" class="form-control" id="from" name="from" required>
        </div>

        <div class="mb-3">
            <label for="to" class="form-label">To:</label>
            <input type="text" class="form-control" id="to" name="to" required>
        </div>

        <div class="mb-3">
            <label for="duration" class="form-label">Duration:</label>
            <input type="text" class="form-control" id="duration" name="duration" required>
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">Price:</label>
            <input type="text" class="form-control" id="price" name="price" required>
        </div>

        <div class="mb-3">
            <label for="airline" class="form-label">Select Airline:</label>
            <select class="form-select" id="airline" name="airline" required>
                <option value="Airline A">Airline A</option>
                <option value="Airline B">Airline B</option>
                <option value="Airline C">Airline C</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>
@endsection

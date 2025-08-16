
@extends('layouts.mainlayout')

@section('content')
<!DOCTYPE html>
<html>
<head>
    <title>FLIGHTS</title>
</head>
<body>
    <!-- Add your admin-specific content here -->

    <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Reservation System</title>
    <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> -->
    <style>
        /* Resetting default margin and padding */
        body, h1, h2, h3, p, ul, li {
            margin: 0;
            padding: 0;
        }

        /* Setting up the overall layout */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        nav {
            background-color: #444;
            padding: 10px;
            text-align: center;
        }

        nav ul {
            list-style-type: none;
        }

        nav ul li {
            display: inline;
            margin-right: 20px;
        }

        .search-form {
            margin: 20px 0;
            text-align: center;
        }

        .flights-list {
            margin-bottom: 20px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-spacing: 0;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #333;
            color: #fff;
        }

        tbody tr:hover {
            background-color: #f2f2f2;
        }

        .booking-btn {
            padding: 8px 16px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .booking-btn:hover {
            background-color: #45a049;
        }

        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
        }

        footer p {
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Flight Reservation System</h1>
        </header>
        <nav>
    <ul>
        <li><a href="#">Home</a></li>
        <li><a href="#">About</a></li>
        <li><a href="#">Contact</a></li>
        <!-- Add more navigation links as needed -->
        @auth
            <li>
                <form method="POST" a href="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>
        <div class="search-form">
            <!-- <div class="search-form">
    <h2>Search for Flights</h2>
    <form action="{{ route('user.userpanel') }}" method="GET">
        <div class="form-group">
            <label for="departure">Departure:</label>
            <input type="text" id="departure" name="departure" placeholder="Enter Departure City" value="{{ old('departure') }}">
        </div>
        <div class="form-group">
            <label for="destination">Destination:</label>
            <input type="text" id="destination" name="destination" placeholder="Enter Destination City" value="{{ old('destination') }}">
        </div>
        <div class="form-group">
            <label for="departure_date">Departure Date:</label>
            <input type="date" id="departure_date" name="departure_date" value="{{ old('departure_date') }}">
        </div>
        <button type="submit">Search Flights</button>
    </form>
</div> -->
        </div>
        <div class="flights-list">
          
            <div class="container">
        <h1>Available Flights</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>Flight Number</th>
                    <th>Departure Airport</th>
                    <th>Arrival Airport</th>
                    <th>Departure Time</th>
                    <th>Arrival Time</th>
                    <th>Available Seats</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($flights as $flight)
                    <tr>
                        <td>{{ $flight->flight_number }}</td>
                        <td>{{ $flight->departure_airport }}</td>
                        <td>{{ $flight->arrival_airport }}</td>
                        <td>{{ $flight->departure_time }}</td>
                        <td>{{ $flight->arrival_time }}</td>
                        <td>{{ $flight->available_seats }}</td>
                        <td>
                            <a href="{{ route('userpanel.show', $flight->id) }}" class="btn btn-primary">View Details</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
        <div class="booking-form">
            <h2>Book Your Flight</h2>
            <!-- Add your booking form here -->
            <form>
                <input type="text" name="name" placeholder="Name">
                <input type="email" name="email" placeholder="Email">
                <input type="text" name="flight_number" placeholder="Flight Number">
                <!-- Add more fields as needed -->
                <button type="submit" class="booking-btn">Book</button>
            </form>
        </div>
        <footer>
            <p>&copy; 2024 Flight Reservation System. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>




</body>
</html>
endsection
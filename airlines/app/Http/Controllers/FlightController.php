<?php
namespace App\Http\Controllers\FlightController;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Flight;


class FlightController extends Controller
{
    /**
     * Store a newly created flight in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'departure_date' => 'required|date',
            'departure_time' => 'required',
            'arrival_date' => 'required|date',
            'arrival_time' => 'required',
            'from' => 'required',
            'to' => 'required',
            'duration' => 'required',
            'price' => 'required|numeric',
            'airline' => 'required',
        ]);

        // Create a new Flight instance
        $flight = new Flight();

        // Assign values from the form
        $flight->departure_date = $request->departure_date;
        $flight->departure_time = $request->departure_time;
        $flight->arrival_date = $request->arrival_date;
        $flight->arrival_time = $request->arrival_time;
        $flight->from = $request->from;
        $flight->to = $request->to;
        $flight->duration = $request->duration;
        $flight->price = $request->price;
        $flight->airline = $request->airline;

        // Save the flight data
        $flight->save();

        // Redirect back with success message
        return redirect()->back()->with('success', 'Flight details added successfully.');
    }

    // public function userPanel()
    // {
    //     // Fetch flights from the database
    //     $flights = Flight::all();
        
    //     // Pass the flights to the view
    //     return view('user.userpanel', compact('flights'));
    // }

    // public function userPanel()
    // {
    //     // Dummy flight data for testing
    //     $flights = [
    //         (object) [
    //             'flight_number' => 'ABC123',
    //             'departure_airport' => 'JFK',
    //             'destination_airport' => 'LAX',
    //             'departure_time' => '2024-04-02 10:00:00',
    //             'arrival_time' => '2024-04-02 13:00:00',
    //             'price' => 250,
    //         ],
    //         // Add more dummy flights as needed
    //     ];
    
    //     // Return the userpanel view with the dummy flights data
    //     return view('user.userpanel', compact('flights'));
    // }
    
    public function userPanel()
    {
        // Fetch flights from the database
        $flights = Flight::all();
        
        // Return the userpanel view with the flights data
        return view('user.userpanel', compact('flights'));
    }

     public function search(Request $request)
    {
        // Retrieve flights based on search criteria
        $flights = Flight::where('departure_airport', 'like', '%'.$request->departure.'%')
                         ->where('arrival_airport', 'like', '%'.$request->destination.'%')
                         ->whereDate('departure_date', $request->departure_date)
                         ->get();

        // Pass the search results to the view
        return view('flights.search-results', compact('flights'));
    }

}


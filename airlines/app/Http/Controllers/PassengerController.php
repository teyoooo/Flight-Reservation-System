<?php
//\app\Http\Controllers\PassengerController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Passenger;

class PassengerController extends Controller
{
    public function index()
    {
        // Retrieve all passengers from the Passenger model
        $passengers = Passenger::all();
    
        // Pass the passengers data to the view
        return view('admin.passenger', ['passengers' => $passengers]);
    }

    public function edit(Passenger $passenger)
    {
        return view('admin.editpassenger', compact('passenger'));
    }

    public function update(Request $request, Passenger $passenger)
    {
        // Validate the request data
        $request->validate([
            'passenger_name' => 'required|string|max:255',
            'passenger_contact' => 'required|string|max:255',
            // Add validation rules for other fields as needed
        ]);
    
        // Remove the _token field from the request data
        $data = $request->except(['_token']);
    
        // Update the passenger details
        $passenger->update($data);
    
        // Redirect back to the passenger details view with a success message
        return redirect()->route('admin.passenger')->with('success', 'Passenger updated successfully');
    }


}



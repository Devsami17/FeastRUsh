<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\table_reservation;

class ReservationController extends Controller
{
    public function insertData(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email',
        'mobile' => 'required',
        'guest_type' => 'required',
        'dining_location' => 'required',
        'occasion' => 'required',
        'number_of_guests' => 'required|integer',
        'date_of_booking' => 'required|date',
        'time' => 'required',
    ]);

    
        // ✅ Check available table in that location
    $availableTable = \App\Models\table::where('location', $request->dining_location)
        ->where('status', 'available')
        ->first();

          // ❌ No table available → send back with error
            if (!$availableTable) {
        return redirect()->back()->with('error', 'There are no tables on '.$request->dining_location.' at your selected date/time.');
    }

        // ✅ Reserve this table
    $availableTable->status = 'reserved';
    $availableTable->save();

        $reservation = new table_reservation();
        $reservation->table_id = $availableTable->id;
    $reservation->name = $request->name;
    $reservation->email = $request->email;
    $reservation->mobile = $request->mobile;
    $reservation->guest_type = $request->guest_type;
    $reservation->dining_location = $request->dining_location;
    $reservation->occasion = $request->occasion;
    $reservation->number_of_guests = $request->number_of_guests;
    $reservation->decoration_type = $request->decoration_type;
    $reservation->date_of_booking = $request->date_of_booking;
    $reservation->time = $request->time;
    $reservation->instructions = $request->instructions;

    $reservation->save();

    return redirect()->back()->with('success', 'Your table has been reserved!');
}

}

<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a paginated list of reservations.
     */
    public function index()
    {
        $reservations = Reservation::latest()
            ->paginate(10);

        return view('admin.reservations.all', [
            'reservations' => $reservations,
        ]);
    }

    /**
     * Show the reservation creation form.
     */
    public function create()
    {
        return view('admin.reservations.create');
    }

    /**
     * Store a new reservation.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'guests_total' => ['required', 'integer', 'min:1'],
            'time' => ['required'],
        ]);

        $reservation = new Reservation();
        $reservation->fname = $validated['fname'];
        $reservation->lname = $validated['lname'];
        $reservation->email = $validated['email'];
        $reservation->phone_number = $validated['phone_number'];
        $reservation->guests_total = $validated['guests_total'];
        $reservation->time = $validated['time'];
        $reservation->save();

        return redirect('/admin/reservations')
            ->with('status', 'Reservation created successfully.');
    }

    /**
     * Show the reservation edit form.
     */
    public function edit($id)
    {
        $reservation = Reservation::findOrFail($id);

        return view('admin.reservations.edit', [
            'reservation' => $reservation,
        ]);
    }

    /**
     * Update an existing reservation.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'fname' => ['required', 'string', 'max:100'],
            'lname' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:30'],
            'guests_total' => ['required', 'integer', 'min:1'],
            'time' => ['required'],
        ]);

        $reservation = Reservation::findOrFail($id);
        $reservation->fname = $validated['fname'];
        $reservation->lname = $validated['lname'];
        $reservation->email = $validated['email'];
        $reservation->phone_number = $validated['phone_number'];
        $reservation->guests_total = $validated['guests_total'];
        $reservation->time = $validated['time'];
        $reservation->save();

        return redirect('/admin/reservations')
            ->with('status', 'Reservation updated successfully.');
    }

    /**
     * Delete a reservation.
     */
    public function delete($id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();

        return redirect('/admin/reservations')
            ->with('status', 'Reservation deleted successfully.');
    }
}
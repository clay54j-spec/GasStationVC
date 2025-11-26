<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use Illuminate\Support\Str;

class ReservationController extends Controller
{
    // Return JSON data for DataTables
    public function data()
    {
        $reservations = Reservation::with('user')->orderBy('created_at', 'desc')->get();

        $data = $reservations->map(function ($r) {
            return [
                'id' => $r->id,
                'code' => $r->code,
                'space' => $r->space,
                'user' => $r->user ? $r->user->name : null,
                'start_at' => $r->start_at ? $r->start_at->format('Y-m-d H:i') : null,
                'end_at' => $r->end_at ? $r->end_at->format('Y-m-d H:i') : null,
                'price' => number_format($r->price,2),
                'status' => $r->status,
            ];
        });

        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'space' => 'required|string|max:50',
            'user_id' => 'nullable|exists:users,id',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after_or_equal:start_at',
            'price' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        $data['code'] = 'R-' . Str::upper(Str::random(6));
        $data['price'] = $data['price'] ?? 0;
        $data['status'] = $data['status'] ?? 'reserved';

        $reservation = Reservation::create($data);

        return response()->json(['success' => true, 'reservation' => $reservation]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'space' => 'required|string|max:50',
            'user_id' => 'nullable|exists:users,id',
            'start_at' => 'required|date',
            'end_at' => 'nullable|date|after_or_equal:start_at',
            'price' => 'nullable|numeric',
            'status' => 'nullable|string',
        ]);

        $reservation->update($data);

        return response()->json(['success' => true, 'reservation' => $reservation]);
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return response()->json(['success' => true]);
    }
}

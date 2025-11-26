<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Station;

class StationController extends Controller
{
    public function data()
    {
        $stations = Station::orderBy('created_at','desc')->get();
        return response()->json(['data' => $stations]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);

        $station = Station::create($data);
        return response()->json(['success' => true, 'station' => $station]);
    }

    public function update(Request $request, Station $station)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'capacity' => 'nullable|integer',
            'status' => 'nullable|string',
        ]);

        $station->update($data);
        return response()->json(['success' => true, 'station' => $station]);
    }

    public function destroy(Station $station)
    {
        $station->delete();
        return response()->json(['success' => true]);
    }
}

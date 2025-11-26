<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Fuel;

class FuelController extends Controller
{
    public function data()
    {
        $fuels = Fuel::with('station')->orderBy('created_at','desc')->get();
        $data = $fuels->map(function($f){
            return [
                'id' => $f->id,
                'name' => $f->name,
                'price' => number_format($f->price,2),
                'station' => $f->station ? $f->station->name : null,
            ];
        });
        return response()->json(['data' => $data]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'station_id' => 'nullable|exists:stations,id',
        ]);

        $fuel = Fuel::create($data);
        return response()->json(['success' => true, 'fuel' => $fuel]);
    }

    public function update(Request $request, Fuel $fuel)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'station_id' => 'nullable|exists:stations,id',
        ]);

        $fuel->update($data);
        return response()->json(['success' => true, 'fuel' => $fuel]);
    }

    public function destroy(Fuel $fuel)
    {
        $fuel->delete();
        return response()->json(['success' => true]);
    }
}

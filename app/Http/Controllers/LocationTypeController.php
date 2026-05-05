<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LocationType;

class LocationTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $types = LocationType::all();
        return view('location-types.index', compact('types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        LocationType::create([
            'name' => $request->name,
        ]);

        return redirect()->route('location-types.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LocationType $locationType)
    {
    $locationType->delete();

    return redirect()->route('location-types.index');
    }
}

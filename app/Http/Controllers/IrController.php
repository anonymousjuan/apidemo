<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'motion' => 'required|boolean',
            'device' => 'required|string'
        ]);

        // Example: save to database later
        return response()->json([
            'status' => 'success',
            'motion' => $request->motion
        ]);
    }
}

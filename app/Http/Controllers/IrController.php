<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IrSensor;
use App\Models\Sensor;

class IrController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'motion' => 'required|boolean',
            'device' => 'required|string',
        ]);

        $ir = Sensor::create([
            'motion' => $request->motion,
            'device' => $request->device
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $ir
        ]);
    }
}

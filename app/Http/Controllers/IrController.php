<?

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sensor; // make sure this model exists

class SensorController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'motion' => 'required|boolean',
            'device' => 'required|string'
        ]);

        // Save to database
        $sensor = Sensor::create([
            'motion' => $request->motion,
            'device' => $request->device
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $sensor
        ]);
    }
}

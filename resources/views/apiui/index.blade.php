<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>

    <style>
        body {
            font-family: Arial, sans-serif;
        }
        pre {
            background: #1e1e1e;
            color: #d4d4d4;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
        }
        code {
            font-family: Consolas, monospace;
            font-size: 14px;
        }
    </style>
</head>
<body>

{{-- 
<h2>Delete Student by ID</h2>

@if (session('message'))
    <p>{{ session('message') }}</p>
@endif

<form action="{{ route('students.delete') }}" method="POST">
    @csrf
    <input type="number" name="student_id">
</form>
--}}

<h2>End Points</h2>

<h3>Routes</h3>
<pre><code>
Route::get('/a', function () {
    return view('apiui.index');
});

Route::apiResource('/ipa', ApiController::class);
</code></pre>

<h3>API Controller</h3>
<pre><code>
public function index()
{
    $students = Student::all();
    return response()->json($students);
}

/**
 * Store a newly created resource in storage.
 */
public function store(Request $request)
{
    $student = Student::create([
        'name'    => $request->name,
        'section' => $request->section,
        'year'    => $request->year,
    ]);

    return response()->json($student, 201);
}

/**
 * Display the specified resource.
 */
public function show(string $id)
{
    $student = Student::find($id);

    if (!$student) {
        return response()->json([
            'message' => 'Student not found'
        ], 404);
    }

    return response()->json($student);
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, string $id)
{
    //
}

/**
 * Remove the specified resource from storage.
 */
public function destroy(string $id)
{
    $student = Student::find($id);

    if (!$student) {
        return response()->json([
            'message' => 'Student not found'
        ], 404);
    }

    $student->delete();

    return response()->json([
        'message' => 'Student deleted successfully'
    ], 200);
}
</code></pre>

</body>
</html>

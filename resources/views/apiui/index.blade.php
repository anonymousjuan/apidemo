<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Student</title>
</head>
<body>
    <h2>Delete Student by ID</h2>

    @if (session('message'))
        <p>{{ session('message') }}</p>
    @endif

    <form action="{{ route('students.delete') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this student?')">
        @csrf
        <label for="student_id">Student ID:</label>
        <input type="number" name="student_id" id="student_id" required>
        <button type="submit">Delete</button>
    </form>
    <h2>ESP32 LED Control</h2>

<p>Current LED state: <span id="currentState">{{ session('led_state', 'off') }}</span></p>

<form action="{{ route('led.control') }}" method="POST">
    @csrf
    <button name="state" value="on" type="submit">Turn ON</button>
    <button name="state" value="off" type="submit">Turn OFF</button>
</form>

<script>
// update LED state display in browser every second
setInterval(() => {
    fetch('/api/led/current')
        .then(res => res.text())
        .then(data => {
            document.getElementById('currentState').innerText = data;
        });
}, 1000);
</script>
</body>
</html>

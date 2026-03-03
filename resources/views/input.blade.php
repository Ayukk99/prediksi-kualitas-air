<!DOCTYPE html>
<html>
<head>
    <title>Input Sampel Air</title>
</head>
<body>

<h2>Input Data Sampel Air</h2>

<form action="{{ route('sensor.store') }}" method="POST">
    @csrf

    <label>pH Air</label><br>
    <input type="number" step="0.1" name="ph" required><br><br>

    <label>Kekeruhan (NTU)</label><br>
    <input type="number" step="0.1" name="kekeruhan" required><br><br>

    <label>Suhu (°C)</label><br>
    <input type="number" step="0.1" name="suhu" required><br><br>

    <button type="submit">Simpan Data</button>
</form>

</body>
</html>
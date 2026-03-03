<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kualitas Air PDAM</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
        }

        .header {
            background-color: #1f4fd8;
            color: white;
            padding: 15px 30px;
            font-size: 20px;
            font-weight: bold;
        }

        .container {
            display: flex;
        }

        .sidebar {
            width: 220px;
            background-color: #2c3e50;
            height: 100vh;
            color: white;
            padding-top: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #1abc9c;
        }

        .content {
            flex: 1;
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        Dashboard Prediksi Kualitas Air PDAM
    </div>

    <!-- BODY -->
    <div class="container">

        <!-- SIDEBAR -->
        <div class="sidebar">
            <a href="#">Dashboard</a>
            <a href="#">Data Sensor</a>
            <a href="#">Riwayat Sampel</a>
            <a href="#">Pengaturan</a>
        </div>

        <!-- KONTEN -->
        <div class="content">

    <div style="display:grid; grid-template-columns: repeat(4, 1fr); gap:20px;">

        <div class="card" style="border-left:5px solid green;">
            <h4>Status Air</h4>
            <h2 style="color:green;">LAYAK</h2>
        </div>

        <div class="card" style="border-left:5px solid #3498db;">
            <h4>pH Air</h4>
            <h2>7.2</h2>
        </div>

        <div class="card" style="border-left:5px solid #f1c40f;">
            <h4>Kekeruhan</h4>
            <h2>2.1 NTU</h2>
        </div>

        <div class="card" style="border-left:5px solid #e74c3c;">
            <h4>Suhu</h4>
            <h2>28°C</h2>
        </div>

    </div>

</div>

            <div class="card">
                <h2>Parameter</h2>
                <ul>
                    <li>pH Air</li>
                    <li>Kekeruhan</li>
                    <li>Suhu</li>
                </ul>
            </div>
        </div>

    </div>

</body>
</html>

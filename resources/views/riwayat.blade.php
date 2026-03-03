<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Data Sensor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
        }

        .header {
            background-color: #1f4fd8;
            color: white;
            padding: 15px 30px;
            font-size: 20px;
            font-weight: bold;
        }

        .container {
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background-color: #ecf0f1;
        }
    </style>
</head>
<body>

<div class="header">Riwayat Pengujian Kualitas Air</div>

<div class="container">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Sampel</th>
                <th>pH</th>
                <th>Kekeruhan</th>
                <th>Suhu</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($riwayat as $item)
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->kode_sampel }}</td>
    <td>{{ $item->ph }}</td>
    <td>{{ $item->kekeruhan }}</td>
    <td>{{ $item->suhu }}</td>
    <td>{{ $item->status }}</td>
    <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
</tr>
@endforeach
        </tbody>
    </table>
</div>

</body>
</html>

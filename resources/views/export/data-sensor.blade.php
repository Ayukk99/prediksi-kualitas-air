<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Sensor Kualitas Air PDAM</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2{
            text-align:center;
            margin-bottom:20px;
        }
        table{
            width:100%;
            border-collapse: collapse;
        }
        table th, table td{
            border:1px solid #000;
            padding:6px;
            text-align:center;
        }
        table th{
            background:#eee;
        }
    </style>
</head>
<body>

<h2>Data Hasil Sensor Kualitas Air PDAM</h2>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Sampel</th>
            <th>pH</th>
            <th>Kekeruhan</th>
            <th>Suhu</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Waktu</th>
        </tr>
    </thead>
    <tbody>
        @foreach($dataSensor as $i => $d)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $d->kode_sampel }}</td>
            <td>{{ $d->ph }}</td>
            <td>{{ $d->kekeruhan }}</td>
            <td>{{ $d->suhu }}</td>
            <td>{{ $d->status }}</td>
            <td>{{ $d->keterangan }}</td>
            <td>{{ $d->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>

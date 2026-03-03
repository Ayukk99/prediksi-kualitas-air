<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Data Sensor</title>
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

<h2>Riwayat Data Sensor Kualitas Air PDAM</h2>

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
        @foreach($riwayat as $i => $r)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $r->kode_sampel }}</td>
            <td>{{ $r->ph }}</td>
            <td>{{ $r->kekeruhan }}</td>
            <td>{{ $r->suhu }}</td>
            <td>{{ $r->status }}</td>
            <td>{{ $r->keterangan }}</td>
            <td>{{ $r->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>

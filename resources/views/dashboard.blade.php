<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Kualitas Air PDAM</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{
    margin:0;
    font-family:Arial,sans-serif;
    background:#f4f6f9;
}
.header{
    background:#123456;
    color:white;
    padding:15px 30px;
    font-size:20px;
    font-weight:bold;

    display:flex;
    align-items:center;
    gap:12px;
}
.header img{
    height:50px;
    width:auto;
}
.container{display:flex;}
.sidebar{
    width:220px;
    background:#2c3e50;
    min-height:100vh;
}
.sidebar a{
    display:block;
    padding:12px 16px;
    color:#bdc3c7;
    text-decoration:none;
}
.sidebar a:hover{background:rgba(255,255,255,.1);}
.sidebar a.active{
    background:#7f8c8d;
    color:white;
    font-weight:bold;
}
.content{flex:1;padding:30px;}
.card{
    background:white;
    padding:18px;
    border-radius:12px;
    box-shadow:0 3px 6px rgba(0,0,0,.1);
    margin-bottom:20px;
}
.row{display:flex;gap:20px;}
.col{flex:1;}
.section{display:none;}
.section.active{display:block;}

table{
    width:100%;
    border-collapse:collapse;
}
table th,table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}
table th{
    background:#4682b4;
    color:white;
}
.status-card{color:white;font-size:18px}

.form-group{
    display:grid;
    grid-template-columns:150px 1fr;
    gap:10px;
    align-items:center;
    margin-bottom:15px;
}
</style>
</head>

<body>

<div class="header">
    <img src="{{ asset('images/logo-waterly.png') }}" alt="Logo PDAM">
    <span>DASHBOARD AQUALY PDAM</span>
</div>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">
    <a href="#" onclick="showSection('sensor',this)" class="active">Data Sensor</a>
    <a href="#" onclick="showSection('riwayat',this)">Riwayat Data Sensor</a>
</div>

<div class="content">

<!-- ================= DATA SENSOR ================= -->
<div id="sensor" class="section active">

<!-- STATUS -->
<div class="row">
    <div class="col card status-card"
         style="background:{{ ($statusAir ?? '') == 'Layak' ? '#2ecc71' : '#e74c3c' }}">
        Status Air<br>
        <b>{{ $statusAir ?? '-' }}</b>
        <div style="font-size:13px;margin-top:8px;">
            {{ $keterangan ?? '-' }}
        </div>
    </div>

    <div class="col card status-card" style="background:#3498db">
        pH<br><b>{{ $latest->ph ?? '-' }}</b>
    </div>

    <div class="col card status-card" style="background:#f39c12">
        Kekeruhan<br><b>{{ $latest->kekeruhan ?? '-' }} NTU</b>
    </div>

    <div class="col card status-card" style="background:#c0392b">
        Suhu<br><b>{{ $latest->suhu ?? '-' }} °C</b>
    </div>
</div>

<!-- INPUT & GRAFIK -->
<div class="row">
    <div class="col card">
        <h3>Input Data Sampel</h3>

        @if(session('success'))
            <p style="color:green">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('sensor.store') }}">
            @csrf

            <div class="form-group">
                <label>pH</label>
                <input type="number" step="0.1" name="ph" required>
            </div>

            <div class="form-group">
                <label>Kekeruhan (NTU)</label>
                <input type="number" step="0.1" name="kekeruhan" required>
            </div>

            <div class="form-group">
                <label>Suhu (°C)</label>
                <input type="number" step="0.1" name="suhu" required>
            </div>

            <button type="submit">Simpan</button>
        </form>
    </div>

    <div class="col card">
        <h3>Grafik Monitoring Air</h3>
        <canvas id="grafikAir"></canvas>
    </div>
</div>

<!-- TABEL DATA SENSOR -->
<div class="card">
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;">

<h3 style="margin:0;">Hasil Data Sensor</h3>

    <a href="{{ route('export.data-sensor.pdf') }}"
        style="
        background:#27ae60;
        color:white;
        padding:8px 14px;
        border-radius:6px;
        text-decoration:none;
        font-size:14px;">
    Export PDF
</a>
</div>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Kode Sampel</th>
    <th>pH</th>
    <th>Kekeruhan</th>
    <th>Suhu</th>
    <th>Status</th>
    <th>Keterangan Evaluasi</th>
    <th>Waktu</th>
</tr>
</thead>
<tbody>
@forelse($dataSensor as $i=>$d)
<tr>
<td>{{ $i+1 }}</td>
<td>{{ $d->kode_sampel }}</td>
<td>{{ $d->ph }}</td>
<td>{{ $d->kekeruhan }}</td>
<td>{{ $d->suhu }}</td>
<td style="color:{{ $d->status=='Layak'?'green':'red' }}">
    {{ $d->status }}
</td>
<td>{{ $d->keterangan }}</td>
<td>{{ $d->created_at->format('d-m-Y H:i') }}</td>
</tr>
@empty
<tr><td colspan="8">Belum ada data</td></tr>
@endforelse
</tbody>
</table>
</div>

</div>

<!-- ================= RIWAYAT ================= -->
<div id="riwayat" class="section">

<div class="card">
<div style="
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:12px;">

<h3 style="margin:0;">Riwayat Data Sensor</h3>

    <a href="{{ route('export.riwayat-sensor.pdf') }}"
       style="
           background:#27ae60;
           color:white;
           padding:8px 14px;
           border-radius:6px;
           text-decoration:none;
           font-size:14px;">
       Export PDF
    </a>
</div>

<table>
<thead>
<tr>
<th>No</th>
<th>Kode Sampel</th>
<th>pH</th>
<th>Kekeruhan</th>
<th>Suhu</th>
<th>Status</th>
<th>Keterangan Evaluasi</th>
<th>Waktu</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>
@foreach($riwayat as $i=>$r)
<tr>
<td>{{ ($riwayat->currentPage()-1)*$riwayat->perPage()+$i+1 }}</td>
<td>{{ $r->kode_sampel }}</td>
<td>{{ $r->ph }}</td>
<td>{{ $r->kekeruhan }}</td>
<td>{{ $r->suhu }}</td>

<td style="color:{{ $r->status=='Layak'?'green':'red' }}">
    {{ $r->status }}
</td>

<td>{{ $r->keterangan }}</td>
<td>{{ $r->created_at->format('d-m-Y H:i') }}</td>

<td>
    <form id="hapusForm{{ $r->id }}"
      action="{{ route('riwayat.destroy',$r->id) }}#riwayat"
      method="POST">
        @csrf
        @method('DELETE')

        <button type="button"
            onclick="openHapusModal({{ $r->id }})"
            style="background:#e74c3c;color:white;
                   border:none;padding:6px 10px;
                   border-radius:6px;cursor:pointer;">
            Hapus
        </button>
    </form>
</td>

</tr>
@endforeach
</tbody>
</table>

<!-- PAGINATION (TIDAK DIUBAH) -->
<div style="margin-top:15px;text-align:center;">
@if ($riwayat->onFirstPage())
<span style="padding:6px 12px;background:#eee;">◀</span>
@else
<a href="{{ $riwayat->previousPageUrl() }}#riwayat"
style="padding:6px 12px;background:#1f4fd8;color:white;">◀</a>
@endif

<span style="margin:0 10px;">
{{ $riwayat->currentPage() }} dari {{ $riwayat->lastPage() }}
</span>

@if ($riwayat->hasMorePages())
<a href="{{ $riwayat->nextPageUrl() }}#riwayat"
style="padding:6px 12px;background:#1f4fd8;color:white;">▶</a>
@else
<span style="padding:6px 12px;background:#eee;">▶</span>
@endif
</div>

</div>
</div>

</div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div id="hapusModal" style="
display:none;
position:fixed;
top:0;left:0;
width:100%;height:100%;
background:rgba(0,0,0,0.4);
justify-content:center;
align-items:center;
z-index:9999;
">

<div style="
background:white;
padding:20px 25px;
border-radius:10px;
width:320px;
text-align:center;
">

<h3>Konfirmasi</h3>
<p>Yakin hapus data ini?</p>

<div style="margin-top:20px;display:flex;gap:10px;justify-content:center;">
<button onclick="submitHapus()"
style="background:#e74c3c;color:white;
border:none;padding:8px 16px;
border-radius:6px;cursor:pointer;">
Hapus
</button>

<button onclick="closeHapusModal()"
style="background:#ccc;border:none;
padding:8px 16px;
border-radius:6px;cursor:pointer;">
Batal
</button>
</div>

</div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
let formHapusId = null;

function openHapusModal(id){
    formHapusId = 'hapusForm' + id;
    document.getElementById('hapusModal').style.display = 'flex';
}

function closeHapusModal(){
    document.getElementById('hapusModal').style.display = 'none';
    formHapusId = null;
}

function submitHapus(){
    if(formHapusId){
        document.getElementById(formHapusId).submit();
    }
}

function showSection(id,el){
    document.querySelectorAll('.section').forEach(s=>s.classList.remove('active'));
    document.getElementById(id).classList.add('active');

    document.querySelectorAll('.sidebar a').forEach(a=>a.classList.remove('active'));
    if(el) el.classList.add('active');
}

/* ================= AUTO LOAD ================= */
window.onload = function(){
    if(window.location.hash === '#riwayat'){
        showSection('riwayat', document.querySelectorAll('.sidebar a')[1]);
    }else{
        showSection('sensor', document.querySelectorAll('.sidebar a')[0]);
    }
}

const chart = new Chart(document.getElementById('grafikAir'),{
    type:'line',
    data:{labels:[],datasets:[
        {label:'pH',data:[],borderColor:'#3498db',tension:.4},
        {label:'Kekeruhan',data:[],borderColor:'#f1c40f',tension:.4},
        {label:'Suhu',data:[],borderColor:'#e74c3c',tension:.4}
    ]},
    options:{responsive:true,animation:false}
});

function loadGrafik(){
    fetch('/grafik-realtime')
    .then(res=>res.json())
    .then(data=>{
        chart.data.labels = data.labels;
        chart.data.datasets[0].data = data.ph;
        chart.data.datasets[1].data = data.kekeruhan;
        chart.data.datasets[2].data = data.suhu;
        chart.update();
    });
}

loadGrafik();
setInterval(loadGrafik,5000);
</script>

</body>
</html>

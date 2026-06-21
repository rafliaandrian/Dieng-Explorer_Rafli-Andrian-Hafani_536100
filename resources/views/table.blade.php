@extends('layouts.template')

@section('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.css">
<style>
    .table-section { padding: 2rem; }

    .table-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--dieng-mist);
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .table-card-header {
        background: linear-gradient(135deg, var(--dieng-dark), var(--dieng-green));
        padding: 1rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 2px solid var(--dieng-gold);
    }

    .table-card-header h5 {
        font-family: 'Playfair Display', serif;
        color: #fff;
        margin: 0;
        font-size: 1rem;
    }

    .table-card-header i { color: var(--dieng-gold); font-size: 1rem; }

    .table-card-body { padding: 1.2rem 1.5rem; }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        color: var(--dieng-dark);
    }

    .section-divider {
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--dieng-green), var(--dieng-gold));
        border-radius: 2px;
        margin-bottom: 1.5rem;
    }

    table.dataTable thead th {
        background: var(--dieng-fog);
        color: var(--dieng-dark);
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid var(--dieng-mist) !important;
    }

    table.dataTable tbody tr:hover { background: var(--dieng-fog); }

    table.dataTable tbody td {
        font-size: 0.85rem;
        color: #444;
        vertical-align: middle;
        border-color: var(--dieng-mist);
    }

    .foto-thumb {
        width: 80px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        border: 2px solid var(--dieng-mist);
    }

    .no-foto {
        font-size: 0.75rem;
        color: #aaa;
        font-style: italic;
    }

    .badge-point    { background: #e8f5e9; color: #2d5a27; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }
    .badge-polyline { background: #e3f2fd; color: #1565c0; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }
    .badge-polygon  { background: #fff3e0; color: #e65100; padding: 3px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 600; }

    .dataTables_wrapper .dataTables_filter input {
        border: 1.5px solid var(--dieng-mist);
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 0.83rem;
        outline: none;
    }

    .dataTables_wrapper .dataTables_filter input:focus {
        border-color: var(--dieng-light);
    }

    .dataTables_wrapper .dataTables_length select {
        border: 1.5px solid var(--dieng-mist);
        border-radius: 8px;
        padding: 3px 8px;
        font-size: 0.83rem;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        font-size: 0.82rem;
        color: #777;
        margin-top: 0.8rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: var(--dieng-green) !important;
        color: #fff !important;
        border-radius: 6px;
        border: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: var(--dieng-fog) !important;
        color: var(--dieng-dark) !important;
        border: none !important;
        border-radius: 6px;
    }
</style>
@endsection

@section('content')
<div class="table-section">

    <!-- PAGE HEADER -->
    <div class="mb-4">
        <h2 class="section-title">
            <i class="fa-solid fa-table-list me-2" style="color:var(--dieng-gold)"></i>
            Tabel Data Wisata
        </h2>
        <div class="section-divider"></div>
    </div>

    <!-- TABEL POINTS -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fa-solid fa-location-dot"></i>
            <h5>Titik Wisata</h5>
            <span class="ms-auto badge-point">{{ count($points) }} Data</span>
        </div>
        <div class="table-card-body">
            <table class="table table-bordered w-100" id="tabeldatapoints">
                <thead>
                    <tr>
                        <th>No</th>
<th>Nama</th>
<th>Kategori</th>
<th>Deskripsi</th>
<th>Foto</th>
<th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($points as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
<td><strong>{{ $p->name }}</strong></td>
<td>
    @php
        $badges = [
            'Destinasi Wisata' => ['color' => '#e8f5e9', 'text' => '#2d5a27'],
            'Penginapan'       => ['color' => '#e3f2fd', 'text' => '#1565c0'],
            'Kuliner'          => ['color' => '#fff3e0', 'text' => '#e65100'],
            'Tempat Ibadah'    => ['color' => '#f3e5f5', 'text' => '#6a1b9a'],
            'Fasilitas Umum'   => ['color' => '#fce4ec', 'text' => '#c62828'],
        ];
        $badge = $badges[$p->kategori] ?? ['color' => '#f5f5f5', 'text' => '#666'];
    @endphp
    <span style="background:{{ $badge['color'] }};color:{{ $badge['text'] }};padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;">
        {{ $p->kategori ?? '-' }}
    </span>
</td>
<td>{{ $p->description ?? '-' }}</td>
                        <td>
                            @if($p->image)
                                <img src="{{ asset('storage/images/' . $p->image) }}" class="foto-thumb" alt="Foto">
                            @else
                                <span class="no-foto">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL POLYLINES -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fa-solid fa-route"></i>
            <h5>Jalur Wisata</h5>
            <span class="ms-auto badge-polyline">{{ count($polylines) }} Data</span>
        </div>
        <div class="table-card-body">
            <table class="table table-bordered w-100" id="tabeldatapolylines">
                <thead>
                    <tr>
                        <th>No</th>
<th>Nama</th>
<th>Kategori</th>
<th>Deskripsi</th>
<th>Foto</th>
<th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($polylines as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
<td><strong>{{ $p->name }}</strong></td>
<td>
    @php
        $badges = [
            'Jalur Pendakian' => ['color' => '#e3f2fd', 'text' => '#1565c0'],
            'Jalur Kendaraan' => ['color' => '#fff8e1', 'text' => '#f57f17'],
        ];
        $badge = $badges[$p->kategori] ?? ['color' => '#f5f5f5', 'text' => '#666'];
    @endphp
    <span style="background:{{ $badge['color'] }};color:{{ $badge['text'] }};padding:3px 10px;border-radius:20px;font-size:0.75rem;font-weight:600;">
        {{ $p->kategori ?? '-' }}
    </span>
</td>
<td>{{ $p->description ?? '-' }}</td>
                        <td>
                            @if($p->image)
                                <img src="{{ asset('storage/images/' . $p->image) }}" class="foto-thumb" alt="Foto">
                            @else
                                <span class="no-foto">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL POLYGONS -->
    <div class="table-card">
        <div class="table-card-header">
            <i class="fa-solid fa-draw-polygon"></i>
            <h5>Kawasan Wisata</h5>
            <span class="ms-auto badge-polygon">{{ count($polygons) }} Data</span>
        </div>
        <div class="table-card-body">
            <table class="table table-bordered w-100" id="tabeldatapolygons">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Foto</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($polygons as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $p->name }}</strong></td>
                        <td>{{ $p->description ?? '-' }}</td>
                        <td>
                            @if($p->image)
                                <img src="{{ asset('storage/images/' . $p->image) }}" class="foto-thumb" alt="Foto">
                            @else
                                <span class="no-foto">Tidak ada foto</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://cdn.datatables.net/2.3.8/js/dataTables.js"></script>
<script>
    $(document).ready(function() {
        $('#tabeldatapoints').DataTable();
        $('#tabeldatapolylines').DataTable();
        $('#tabeldatapolygons').DataTable();
    });
</script>
@endsection

@extends('layouts.template')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
<style>
    .edit-wrapper { display: flex; height: calc(100vh - 62px); }

    .edit-sidebar {
        width: 340px;
        min-width: 340px;
        background: #fff;
        border-right: 1px solid var(--dieng-mist);
        overflow-y: auto;
        box-shadow: 4px 0 20px rgba(0,0,0,0.06);
    }

    .sidebar-head {
        background: linear-gradient(135deg, var(--dieng-dark), var(--dieng-green));
        color: #fff;
        padding: 1rem 1.2rem;
        font-family: 'Playfair Display', serif;
        font-size: 0.95rem;
        font-weight: 600;
        border-bottom: 2px solid var(--dieng-gold);
    }

    .sidebar-head i { color: var(--dieng-gold); margin-right: 8px; }
    .sidebar-body { padding: 1.2rem; }

    .form-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--dieng-mid);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        border: 1.5px solid var(--dieng-mist);
        border-radius: 10px;
        font-size: 0.85rem;
        font-family: 'Poppins', sans-serif;
        transition: all 0.3s;
    }

    .form-control:focus {
        border-color: var(--dieng-light);
        box-shadow: 0 0 0 3px rgba(122,182,72,0.15);
    }

    .btn-dieng {
        background: linear-gradient(135deg, var(--dieng-green), var(--dieng-light));
        color: #fff;
        border: none;
        border-radius: 25px;
        padding: 9px 20px;
        font-size: 0.85rem;
        font-weight: 500;
        font-family: 'Poppins', sans-serif;
        width: 100%;
        transition: all 0.3s;
        cursor: pointer;
    }

    .btn-dieng:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(45,90,39,0.35);
        color: #fff;
    }

    .btn-back {
        background: transparent;
        border: 1.5px solid var(--dieng-mist);
        border-radius: 25px;
        padding: 8px 20px;
        font-size: 0.85rem;
        font-family: 'Poppins', sans-serif;
        width: 100%;
        color: #666;
        transition: all 0.3s;
        text-decoration: none;
        display: block;
        text-align: center;
        margin-top: 8px;
    }

    .btn-back:hover { border-color: var(--dieng-mid); color: var(--dieng-dark); }

    .hint-box {
        background: var(--dieng-fog);
        border-left: 3px solid var(--dieng-gold);
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.78rem;
        color: var(--dieng-mid);
        margin-bottom: 1rem;
    }

    .img-preview {
        width: 100%;
        border-radius: 10px;
        margin-top: 8px;
        max-height: 160px;
        object-fit: cover;
    }

    #map { flex: 1; height: 100%; }
</style>
@endsection

@section('content')
<div class="edit-wrapper">

    <!-- SIDEBAR -->
    <div class="edit-sidebar">
        <div class="sidebar-head">
            <i class="fa-solid fa-route"></i> Edit Jalur Wisata
        </div>
        <div class="sidebar-body">

            <div class="hint-box">
                <i class="fa-solid fa-circle-info me-1" style="color:var(--dieng-gold)"></i>
                Klik tombol edit di peta (ikon pensil) untuk menggeser titik-titik jalur. Klik <strong>Save</strong> di peta setelah selesai.
            </div>

            <form action="{{ route('polylines.update', $polyline->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="geometry_polyline" id="geometry_polyline">

                <div class="mb-3">
                    <label class="form-label">Nama Jalur</label>
                    <input type="text" class="form-control" name="name" value="{{ $polyline->name }}" required>
                </div>

                <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select class="form-control" name="kategori">
        <option value="Jalur Pendakian" {{ $polyline->kategori == 'Jalur Pendakian' ? 'selected' : '' }}>🥾 Jalur Pendakian</option>
        <option value="Jalur Kendaraan" {{ $polyline->kategori == 'Jalur Kendaraan' ? 'selected' : '' }}>🚗 Jalur Kendaraan</option>
    </select>
</div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="description" rows="3">{{ $polyline->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Baru <small class="text-muted">(opsional)</small></label>
                    <input type="file" class="form-control" name="image" accept="image/*"
                        onchange="previewFoto(this)">
                    @if($polyline->image)
                        <img src="{{ asset('storage/images/' . $polyline->image) }}"
                            class="img-preview" id="fotoPreview">
                    @else
                        <img class="img-preview" id="fotoPreview" style="display:none">
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">Geometry</label>
                    <textarea class="form-control" id="geom_display" rows="2" readonly
                        style="font-size:0.72rem; background:#f8f8f8;"></textarea>
                </div>

                <button type="submit" class="btn-dieng" id="btnSimpan">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('map') }}" class="btn-back">
                    <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Peta
                </a>
            </form>
        </div>
    </div>

    <!-- MAP -->
    <div id="map"></div>
</div>
@endsection

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>

@section('scripts')
<script>
    function previewFoto(input) {
        const img = document.getElementById('fotoPreview');
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
    }

    function updateGeomField(layer) {
        var geom = layer.toGeoJSON().geometry;
        var geomStr = JSON.stringify(geom);
        document.getElementById('geometry_polyline').value = geomStr;
        document.getElementById('geom_display').value = geomStr;
    }

    // Init map
    var map = L.map('map').setView([-7.2115, 109.9130], 13);

    var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '© OpenStreetMap'
    }).addTo(map);

    var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri'
    });

    L.control.layers({ 'OpenStreetMap': osm, 'Satellite': satellite }).addTo(map);

    // Feature group untuk edit
    var drawnItems = new L.FeatureGroup().addTo(map);

    // Draw control — hanya edit, tidak draw baru
    var drawControl = new L.Control.Draw({
        draw: false,
        edit: { featureGroup: drawnItems }
    }).addTo(map);

    // Load geometry existing
    // Pastikan geometry terisi dari awal
@if(isset($geometry))
    var coords = @json($geometry);
    var latlngs = coords.map(function(c) { return [c[1], c[0]]; });
    var polyline = L.polyline(latlngs, { color: '#1565c0', weight: 3 });
    drawnItems.addLayer(polyline);
    map.fitBounds(polyline.getBounds().pad(0.2));
    updateGeomField(polyline);

    map.on(L.Draw.Event.EDITED, function(e) {
        e.layers.eachLayer(function(layer) {
            updateGeomField(layer);
        });
    });

    // Juga update saat EDIT STOP (klik Save di toolbar)
    map.on('draw:editstop', function() {
        drawnItems.eachLayer(function(layer) {
            updateGeomField(layer);
        });
    });
@endif
</script>
@endsection

@extends('layouts.template')

@section('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">
<style>
    .edit-wrapper {
        display: flex;
        height: calc(100vh - 62px);
    }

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

    .btn-back:hover {
        border-color: var(--dieng-mid);
        color: var(--dieng-dark);
    }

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
            <i class="fa-solid fa-location-dot"></i> Edit Titik Wisata
        </div>
        <div class="sidebar-body">

            <div class="hint-box">
                <i class="fa-solid fa-circle-info me-1" style="color:var(--dieng-gold)"></i>
                Drag marker di peta untuk memindahkan lokasi titik.
            </div>

            <form action="{{ route('points.update', $point->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <input type="hidden" name="geometry_point" id="geometry_point"
                    value='{"type":"Point","coordinates":[]}'>

                <div class="mb-3">
                    <label class="form-label">Nama Lokasi</label>
                    <input type="text" class="form-control" name="name" value="{{ $point->name }}" required>
                </div>

                <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select class="form-control" name="kategori">
        <option value="Destinasi Wisata" {{ $point->kategori == 'Destinasi Wisata' ? 'selected' : '' }}>🏔️ Destinasi Wisata</option>
        <option value="Penginapan" {{ $point->kategori == 'Penginapan' ? 'selected' : '' }}>🏨 Penginapan</option>
        <option value="Kuliner" {{ $point->kategori == 'Kuliner' ? 'selected' : '' }}>🍽️ Kuliner</option>
        <option value="Tempat Ibadah" {{ $point->kategori == 'Tempat Ibadah' ? 'selected' : '' }}>🕌 Tempat Ibadah</option>
        <option value="Fasilitas Umum" {{ $point->kategori == 'Fasilitas Umum' ? 'selected' : '' }}>🏥 Fasilitas Umum</option>
    </select>
</div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="description" rows="3">{{ $point->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto Baru <small class="text-muted">(opsional)</small></label>
                    <input type="file" class="form-control" name="image" accept="image/*"
                        onchange="previewFoto(this)">
                    @if($point->image)
                        <img src="{{ asset('storage/images/' . $point->image) }}"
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

                <button type="submit" class="btn-dieng">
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

    // Ambil koordinat dari database
    // Kita kirim dari controller sebagai data terpisah
    var existingGeom = @json($point);

    // Init map di koordinat Dieng sebagai fallback
    var map = L.map('map').setView([-7.2115, 109.9130], 13);

    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri'
    });

    L.control.layers(
        { 'OpenStreetMap': L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OSM' }), 'Satellite': satellite }
    ).addTo(map);

    // Buat marker yang bisa di-drag
    var marker = null;

    function updateGeomField(latlng) {
        var geom = {
            type: "Point",
            coordinates: [latlng.lng, latlng.lat]
        };
        var geomStr = JSON.stringify(geom);
        document.getElementById('geometry_point').value = geomStr;
        document.getElementById('geom_display').value = geomStr;
    }

    // Load geometry dari controller
    @if(isset($geometry))
    var lat = {{ $geometry[1] }};
    var lng = {{ $geometry[0] }};

    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
    map.setView([lat, lng], 15);
    updateGeomField({ lat: lat, lng: lng });

    marker.on('drag', function(e) {
        updateGeomField(e.target.getLatLng());
    });

    marker.on('dragend', function(e) {
        updateGeomField(e.target.getLatLng());
    });
@else
    map.on('click', function(e) {
        if (marker) map.removeLayer(marker);
        marker = L.marker(e.latlng, { draggable: true }).addTo(map);
        updateGeomField(e.latlng);
        marker.on('drag', function(ev) {
            updateGeomField(ev.target.getLatLng());
        });
        marker.on('dragend', function(ev) {
            updateGeomField(ev.target.getLatLng());
        });
    });
@endif
</script>
@endsection

@extends('layouts.app')

@section('content')
<div class="sidebar">

    <!-- FORM INPUT -->
    <div class="sidebar-header">
        <i class="fa-solid fa-pen-to-square"></i> Input Data
    </div>

    <div class="form-section">
        <div class="form-section-title">Jenis Layer</div>
        <select class="form-select mb-3" id="layerType">
            <option value="point">📍 Titik Wisata</option>
            <option value="polyline">〰️ Jalur Wisata</option>
            <option value="polygon">⬡ Kawasan Wisata</option>
        </select>

        <div class="form-section-title">Informasi</div>

        <div class="mb-2">
            <label class="form-label"><i class="fa-solid fa-tag me-1"></i>Nama</label>
            <input type="text" class="form-control" id="inputNama" placeholder="Nama lokasi wisata...">
        </div>

        <div class="mb-2">
            <label class="form-label"><i class="fa-solid fa-align-left me-1"></i>Deskripsi</label>
            <textarea class="form-control" id="inputDeskripsi" rows="3" placeholder="Deskripsi singkat..."></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="fa-solid fa-image me-1"></i>Foto</label>
            <input type="file" class="form-control" id="inputFoto" accept="image/*">
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="fa-solid fa-draw-polygon me-1"></i>Geometry</label>
            <textarea class="form-control" id="inputGeometry" rows="2" placeholder="Gambar di peta dulu..." readonly style="font-size:0.75rem; background:#f8f8f8;"></textarea>
            <small class="text-muted">Gunakan tools di peta untuk menggambar</small>
        </div>

        <button class="btn-dieng" onclick="simpanData()">
            <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Data
        </button>
    </div>

    <!-- DATA LIST -->
    <div class="sidebar-header" style="margin-top:0;">
        <i class="fa-solid fa-list"></i> Data Tersimpan
    </div>

    <div class="data-list">
        <div class="mb-2">
            <span class="layer-badge badge-point" onclick="filterData('point')" style="cursor:pointer">
                <i class="fa-solid fa-location-dot me-1"></i>Titik
            </span>
            <span class="layer-badge badge-line" onclick="filterData('polyline')" style="cursor:pointer">
                <i class="fa-solid fa-route me-1"></i>Jalur
            </span>
            <span class="layer-badge badge-polygon" onclick="filterData('polygon')" style="cursor:pointer">
                <i class="fa-solid fa-draw-polygon me-1"></i>Kawasan
            </span>
            <span class="layer-badge" style="background:#f5f5f5;color:#666;cursor:pointer" onclick="filterData('all')">
                <i class="fa-solid fa-layer-group me-1"></i>Semua
            </span>
        </div>
        <div id="dataList"></div>
    </div>
</div>

<!-- MAP -->
<div class="map-container">
    <div id="map"></div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; border:none; overflow:hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #1a2e1a, #2d5a27); color:#fff; border:none;">
                <h5 class="modal-title" style="font-family:'Playfair Display',serif;">
                    <i class="fa-solid fa-pen-to-square me-2" style="color:#c9a84c"></i>Edit Data
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="editId">
                <input type="hidden" id="editType">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" id="editNama">
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" id="editDeskripsi" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Foto Baru (opsional)</label>
                    <input type="file" class="form-control" id="editFoto" accept="image/*">
                </div>
            </div>
            <div class="modal-footer" style="border:none;">
                <button class="btn-dieng" style="width:auto; padding: 8px 30px;" onclick="updateData()">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // =====================
    // INIT MAP
    // =====================
    const map = L.map('map').setView([-7.2115, 109.9130], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    // Layer groups
    const pointLayer   = L.layerGroup().addTo(map);
    const polylineLayer = L.layerGroup().addTo(map);
    const polygonLayer  = L.layerGroup().addTo(map);

    // Draw control
    const drawnItems = new L.FeatureGroup().addTo(map);
    const drawControl = new L.Control.Draw({
        draw: {
            marker:    true,
            polyline:  true,
            polygon:   true,
            rectangle: false,
            circle:    false,
            circlemarker: false,
        },
        edit: { featureGroup: drawnItems }
    });
    map.addControl(drawControl);

    map.on(L.Draw.Event.CREATED, function(e) {
        drawnItems.clearLayers();
        drawnItems.addLayer(e.layer);
        const geojson = e.layer.toGeoJSON();
        document.getElementById('inputGeometry').value = JSON.stringify(geojson.geometry);

        // Auto set layer type
        const type = e.layerType;
        if (type === 'marker')   document.getElementById('layerType').value = 'point';
        if (type === 'polyline') document.getElementById('layerType').value = 'polyline';
        if (type === 'polygon')  document.getElementById('layerType').value = 'polygon';
    });

    // =====================
    // SIMPAN DATA
    // =====================
    function simpanData() {
        const nama     = document.getElementById('inputNama').value;
        const deskripsi = document.getElementById('inputDeskripsi').value;
        const geometry = document.getElementById('inputGeometry').value;
        const foto     = document.getElementById('inputFoto').files[0];
        const type     = document.getElementById('layerType').value;

        if (!nama || !geometry) {
            showToast('Nama dan geometry wajib diisi!', 'danger');
            return;
        }

        const formData = new FormData();
        formData.append('nama', nama);
        formData.append('deskripsi', deskripsi);
        formData.append('geometry', geometry);
        if (foto) formData.append('foto', foto);

        const endpoint = type === 'point' ? '/points' : type === 'polyline' ? '/polylines' : '/polygons';

        fetch(endpoint, { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                showToast(data.message, 'success');
                resetForm();
                loadAllData();
            })
            .catch(() => showToast('Gagal menyimpan data!', 'danger'));
    }

    // =====================
    // LOAD DATA
    // =====================
    let allData = { point: [], polyline: [], polygon: [] };
    let currentFilter = 'all';

    function loadAllData() {
        pointLayer.clearLayers();
        polylineLayer.clearLayers();
        polygonLayer.clearLayers();

        Promise.all([
            fetch('/points').then(r => r.json()),
            fetch('/polylines').then(r => r.json()),
            fetch('/polygons').then(r => r.json()),
        ]).then(([points, polylines, polygons]) => {
            allData.point    = points;
            allData.polyline = polylines;
            allData.polygon  = polygons;
            renderMap();
            renderList();
        });
    }

    function renderMap() {
        pointLayer.clearLayers();
        polylineLayer.clearLayers();
        polygonLayer.clearLayers();

        allData.point.forEach(p => {
            const geo = JSON.parse(p.geometry);
            const marker = L.marker([geo.coordinates[1], geo.coordinates[0]])
                .bindPopup(popupContent(p, 'point'));
            pointLayer.addLayer(marker);
        });

        allData.polyline.forEach(p => {
            const geo = JSON.parse(p.geometry);
            const coords = geo.coordinates.map(c => [c[1], c[0]]);
            const line = L.polyline(coords, { color: '#1565c0', weight: 3 })
                .bindPopup(popupContent(p, 'polyline'));
            polylineLayer.addLayer(line);
        });

        allData.polygon.forEach(p => {
            const geo = JSON.parse(p.geometry);
            const coords = geo.coordinates[0].map(c => [c[1], c[0]]);
            const poly = L.polygon(coords, { color: '#e65100', fillOpacity: 0.3 })
                .bindPopup(popupContent(p, 'polygon'));
            polygonLayer.addLayer(poly);
        });
    }

    function popupContent(item, type) {
        const fotoUrl = item.foto ? `/storage/${item.foto}` : null;
        return `
            <div style="min-width:180px; font-family:'Poppins',sans-serif;">
                ${fotoUrl ? `<img src="${fotoUrl}" style="width:100%;border-radius:8px;margin-bottom:8px;max-height:120px;object-fit:cover;">` : ''}
                <strong style="font-size:0.9rem;">${item.nama}</strong><br>
                <small style="color:#666;">${item.deskripsi || '-'}</small>
            </div>`;
    }

    function renderList() {
        const container = document.getElementById('dataList');
        container.innerHTML = '';

        const types = currentFilter === 'all' ? ['point', 'polyline', 'polygon'] : [currentFilter];
        const labels = { point: ['badge-point', 'Titik'], polyline: ['badge-line', 'Jalur'], polygon: ['badge-polygon', 'Kawasan'] };

        types.forEach(type => {
            allData[type].forEach(item => {
                container.innerHTML += `
                <div class="data-card">
                    <span class="layer-badge ${labels[type][0]}">${labels[type][1]}</span>
                    <div class="data-card-title"><i class="fa-solid fa-location-dot me-1"></i>${item.nama}</div>
                    <div class="data-card-desc">${item.deskripsi || 'Tidak ada deskripsi'}</div>
                    <div class="data-card-actions">
                        <button class="btn-edit" onclick="bukaEdit(${item.id}, '${type}')">
                            <i class="fa-solid fa-pen me-1"></i>Edit
                        </button>
                        <button class="btn-hapus" onclick="hapusData(${item.id}, '${type}')">
                            <i class="fa-solid fa-trash me-1"></i>Hapus
                        </button>
                    </div>
                </div>`;
            });
        });

        if (container.innerHTML === '') {
            container.innerHTML = '<p style="font-size:0.82rem;color:#aaa;text-align:center;padding:1rem;">Belum ada data</p>';
        }
    }

    function filterData(type) {
        currentFilter = type;
        renderList();
    }

    // =====================
    // EDIT DATA
    // =====================
    function bukaEdit(id, type) {
        const item = allData[type].find(d => d.id == id);
        if (!item) return;
        document.getElementById('editId').value   = id;
        document.getElementById('editType').value = type;
        document.getElementById('editNama').value  = item.nama;
        document.getElementById('editDeskripsi').value = item.deskripsi || '';
        new bootstrap.Modal(document.getElementById('modalEdit')).show();
    }

    function updateData() {
        const id   = document.getElementById('editId').value;
        const type = document.getElementById('editType').value;
        const nama = document.getElementById('editNama').value;
        const deskripsi = document.getElementById('editDeskripsi').value;
        const foto = document.getElementById('editFoto').files[0];

        const formData = new FormData();
        formData.append('_method', 'PUT');
        formData.append('nama', nama);
        formData.append('deskripsi', deskripsi);
        if (foto) formData.append('foto', foto);

        const endpoint = type === 'point' ? `/points/${id}` : type === 'polyline' ? `/polylines/${id}` : `/polygons/${id}`;

        fetch(endpoint, { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                showToast(data.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalEdit')).hide();
                loadAllData();
            })
            .catch(() => showToast('Gagal mengupdate data!', 'danger'));
    }

    // =====================
    // HAPUS DATA
    // =====================
    function hapusData(id, type) {
        if (!confirm('Yakin ingin menghapus data ini?')) return;
        const endpoint = type === 'point' ? `/points/${id}` : type === 'polyline' ? `/polylines/${id}` : `/polygons/${id}`;
        fetch(endpoint, { method: 'DELETE' })
            .then(r => r.json())
            .then(data => {
                showToast(data.message, 'success');
                loadAllData();
            });
    }

    // =====================
    // HELPERS
    // =====================
    function resetForm() {
        document.getElementById('inputNama').value = '';
        document.getElementById('inputDeskripsi').value = '';
        document.getElementById('inputGeometry').value = '';
        document.getElementById('inputFoto').value = '';
        drawnItems.clearLayers();
    }

    function showToast(msg, type) {
        const toast = document.getElementById('toastMsg');
        const text  = document.getElementById('toastText');
        toast.className = `toast align-items-center text-white border-0 bg-${type}`;
        text.textContent = msg;
        new bootstrap.Toast(toast, { delay: 3000 }).show();
    }

    // Load data saat halaman dibuka
    loadAllData();
</script>
@endpush

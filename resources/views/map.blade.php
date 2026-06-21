@extends('layouts.template')

@section('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css">

    <style>
        body { overflow: hidden; }

        .map-wrapper {
            display: flex;
            height: calc(100vh - 62px);
        }

        /* SIDEBAR */
        .sidebar {
            width: 320px;
            min-width: 320px;
            background: #fff;
            border-right: 1px solid var(--dieng-mist);
            overflow-y: auto;
            box-shadow: 4px 0 20px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
        }

        .sidebar-head {
            background: linear-gradient(135deg, var(--dieng-dark), var(--dieng-green));
            color: #fff;
            padding: 1rem 1.2rem;
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem;
            font-weight: 600;
            border-bottom: 2px solid var(--dieng-gold);
            flex-shrink: 0;
        }

        .sidebar-head i { color: var(--dieng-gold); margin-right: 8px; }

        .sidebar-body { padding: 1.2rem; flex: 1; }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--dieng-mid);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control, .form-select {
            border: 1.5px solid var(--dieng-mist);
            border-radius: 10px;
            font-size: 0.85rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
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

        .divider {
            border: none;
            border-top: 1px solid var(--dieng-mist);
            margin: 1rem 0;
        }

        /* MAP */
        #map {
            flex: 1;
            height: 100%;
        }

        /* MODAL */
        .modal-header-dieng {
            background: linear-gradient(135deg, var(--dieng-dark), var(--dieng-green));
            color: #fff;
            border: none;
            border-bottom: 2px solid var(--dieng-gold);
        }

        .modal-header-dieng .btn-close { filter: invert(1); }

        .modal-title-dieng {
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
        }

        .modal-title-dieng i { color: var(--dieng-gold); margin-right: 8px; }

        .modal-content {
            border-radius: 16px;
            border: none;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }

        .modal-footer { border: none; background: var(--dieng-fog); }

        .btn-submit-dieng {
            background: linear-gradient(135deg, var(--dieng-green), var(--dieng-light));
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 8px 28px;
            font-size: 0.85rem;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .btn-submit-dieng:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 14px rgba(45,90,39,0.3);
            color: #fff;
        }

        .img-preview {
            width: 100%;
            border-radius: 10px;
            margin-top: 8px;
            display: none;
            max-height: 160px;
            object-fit: cover;
        }

        /* POPUP */
        .popup-dieng { font-family: 'Poppins', sans-serif; min-width: 200px; }
        .popup-dieng strong { font-size: 0.9rem; color: var(--dieng-dark); }
        .popup-dieng small { color: #777; font-size: 0.78rem; }
        .popup-dieng img {
            width: 100%;
            border-radius: 8px;
            margin: 6px 0;
            max-height: 130px;
            object-fit: cover;
        }
        .popup-btn {
            font-size: 0.75rem;
            border-radius: 20px;
            padding: 3px 12px;
            font-family: 'Poppins', sans-serif;
        }

        /* Hint box */
        .hint-box {
            background: var(--dieng-fog);
            border-left: 3px solid var(--dieng-gold);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.78rem;
            color: var(--dieng-mid);
        }
        .leaflet-popup-content-wrapper {
    border-radius: 12px !important;
    padding: 0 !important;
    overflow: hidden !important;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15) !important;
}

.leaflet-popup-content {
    margin: 12px !important;
    width: 240px !important;
}

.leaflet-popup-tip-container {
    margin-top: -1px !important;
}
    </style>
@endsection

@section('content')
<div class="map-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="sidebar-head">
            <i class="fa-solid fa-mountain-sun"></i> Peta Wisata Dieng
        </div>
        <div class="sidebar-body">

            <div class="hint-box mb-3">
                <i class="fa-solid fa-circle-info me-1" style="color:var(--dieng-gold)"></i>
                Gunakan tools di peta untuk menggambar, lalu isi form yang muncul.
            </div>

            <p class="form-label mb-2">Layer Aktif</p>
            <div class="d-flex flex-column gap-2 mb-3">
                <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--dieng-fog); font-size:0.82rem;">
                    <i class="fa-solid fa-location-dot" style="color:#2d5a27; width:18px"></i>
                    <span style="color:#555">Titik — klik ikon marker di peta</span>
                </div>
                <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--dieng-fog); font-size:0.82rem;">
                    <i class="fa-solid fa-route" style="color:#1565c0; width:18px"></i>
                    <span style="color:#555">Jalur — klik ikon polyline di peta</span>
                </div>
                <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:var(--dieng-fog); font-size:0.82rem;">
                    <i class="fa-solid fa-draw-polygon" style="color:#e65100; width:18px"></i>
                    <span style="color:#555">Kawasan — klik ikon polygon di peta</span>
                </div>
            </div>

            <hr class="divider">

            <p class="form-label mb-2">Layer Control</p>
            <div class="hint-box">
                <i class="fa-solid fa-layer-group me-1" style="color:var(--dieng-gold)"></i>
                Gunakan tombol layer di pojok kanan atas peta untuk show/hide layer.
            </div>

            <hr class="divider">

            <p class="form-label mb-2">Input Titik via Koordinat</p>
            <button type="button" onclick="bukaModalManual()" style="
                width:100%;
                background:linear-gradient(135deg,var(--dieng-mid),var(--dieng-light));
                color:#fff;
                border:none;
                border-radius:20px;
                padding:9px 16px;
                font-size:0.85rem;
                font-weight:500;
                font-family:'Poppins',sans-serif;
                cursor:pointer;
                margin-bottom:1rem;
                transition:all 0.3s;
            ">
                <i class="fa-solid fa-keyboard me-2"></i>Input Koordinat Manual
            </button>

            <hr class="divider">

            <p class="form-label mb-2">Navigasi Cepat</p>
            <a href="{{ route('table') }}" class="btn-dieng text-center text-decoration-none d-block">
                <i class="fa-solid fa-table me-2"></i>Lihat Tabel Data
            </a>
        </div>
    </div>

    <!-- MAP -->
    <div id="map">
        <!-- LEGENDA -->
<div style="
    position: absolute;
    bottom: 2rem;
    right: 1rem;
    z-index: 1000;
    background: rgba(255,255,255,0.97);
    backdrop-filter: blur(10px);
    border-radius: 14px;
    padding: 1rem 1.2rem;
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    border: 1px solid var(--dieng-mist);
    min-width: 200px;
">
    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:var(--dieng-mid);margin-bottom:0.8rem;">
        <i class="fa-solid fa-map me-1" style="color:var(--dieng-gold)"></i> Legenda
    </div>

    {{-- TITIK --}}
    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#aaa;margin-bottom:0.5rem;">Titik</div>
    <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:0.8rem;">
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:12px;height:12px;background:#2d5a27;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 4px rgba(0,0,0,0.2);flex-shrink:0;"></div>
            🏔️ Destinasi Wisata
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:12px;height:12px;background:#1565c0;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 4px rgba(0,0,0,0.2);flex-shrink:0;"></div>
            🏨 Penginapan
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:12px;height:12px;background:#e65100;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 4px rgba(0,0,0,0.2);flex-shrink:0;"></div>
            🍽️ Kuliner
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:12px;height:12px;background:#6a1b9a;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 4px rgba(0,0,0,0.2);flex-shrink:0;"></div>
            🕌 Tempat Ibadah
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:12px;height:12px;background:#c62828;border-radius:50%;border:2px solid #fff;box-shadow:0 2px 4px rgba(0,0,0,0.2);flex-shrink:0;"></div>
            🏥 Fasilitas Umum
        </div>
    </div>

    <div style="border-top:1px solid var(--dieng-mist);margin-bottom:0.8rem;"></div>

    {{-- GARIS --}}
    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#aaa;margin-bottom:0.5rem;">Garis</div>
    <div style="display:flex;flex-direction:column;gap:6px;margin-bottom:0.8rem;">
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:20px;height:3px;background:#1565c0;border-radius:2px;flex-shrink:0;"></div>
            🥾 Jalur Pendakian
        </div>
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:20px;height:3px;background:#f57f17;border-radius:2px;flex-shrink:0;"></div>
            🚗 Jalur Kendaraan
        </div>
    </div>

    <div style="border-top:1px solid var(--dieng-mist);margin-bottom:0.8rem;"></div>

    {{-- POLYGON --}}
    <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#aaa;margin-bottom:0.5rem;">Kawasan</div>
    <div style="display:flex;flex-direction:column;gap:6px;">
        <div style="display:flex;align-items:center;gap:8px;font-size:0.8rem;color:#444;">
            <div style="width:20px;height:14px;background:rgba(255,140,0,0.25);border:2px solid #e65100;border-radius:3px;flex-shrink:0;"></div>
            🗺️ Kawasan Wisata
        </div>
    </div>
</div>
    </div>
</div>

<!-- TOMBOL LOKASI SAYA -->
<button id="btnLokasi" onclick="cariLokasi()" style="
    position: absolute;
    top: 8rem;
    right: 1rem;
    z-index: 1000;
    background: #fff;
    border: 2px solid rgba(0,0,0,0.15);
    border-radius: 8px;
    width: 36px;
    height: 36px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    transition: all 0.3s;
" title="Lokasi Saya">
    <i class="fa-solid fa-location-crosshairs" style="color:#555;font-size:0.9rem;" id="iconLokasi"></i>
</button>

<!-- KOORDINAT CURSOR -->
<div id="koordinatBox" style="
    position: absolute;
    bottom: 1.5rem;
    left: calc(320px + 1rem);
    z-index: 1000;
    background: rgba(26,46,26,0.85);
    backdrop-filter: blur(10px);
    border-radius: 8px;
    padding: 0.4rem 0.9rem;
    font-family: 'Poppins', sans-serif;
    font-size: 0.75rem;
    color: #fff;
    display: flex;
    align-items: center;
    gap: 8px;
">
    <i class="fa-solid fa-crosshairs" style="color:var(--dieng-gold);font-size:0.7rem;"></i>
    <span id="koordinatLat">Lat: -</span>
    <span style="color:rgba(255,255,255,0.3);">|</span>
    <span id="koordinatLng">Lng: -</span>
</div>

{{-- MODAL POINT --}}
<div class="modal fade" tabindex="-1" id="modalInputPoint">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-dieng">
                <h5 class="modal-title modal-title-dieng">
                    <i class="fa-solid fa-location-dot"></i> Input Titik Wisata
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('points.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="point_id" id="pointId">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Lokasi</label>
                        <input type="text" class="form-control" name="name" placeholder="Contoh: Kawah Sikidang">
                    </div>
                    <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select class="form-control" name="kategori">
        <option value="Destinasi Wisata">🏔️ Destinasi Wisata</option>
        <option value="Penginapan">🏨 Penginapan</option>
        <option value="Kuliner">🍽️ Kuliner</option>
        <option value="Tempat Ibadah">🕌 Tempat Ibadah</option>
        <option value="Fasilitas Umum">🏥 Fasilitas Umum</option>
    </select>
</div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Deskripsi singkat lokasi wisata..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Geometry</label>
                        <textarea class="form-control" id="geometry_point" name="geometry_point" rows="2" readonly style="font-size:0.75rem; background:#f8f8f8;"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="image" accept="image/*"
                            onchange="previewImg(this, 'preview-point')">
                        <img id="preview-point" class="img-preview">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit-dieng">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL INPUT MANUAL --}}
<div class="modal fade" tabindex="-1" id="modalInputManual">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-dieng">
                <h5 class="modal-title modal-title-dieng">
                    <i class="fa-solid fa-keyboard"></i> Input Titik via Koordinat
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('points.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">

                    <div style="background:var(--dieng-fog);border-radius:10px;padding:10px;border:1px solid var(--dieng-mist);margin-bottom:1rem;">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Latitude</label>
                                <input type="number" class="form-control" id="manualLat" name="lat_input"
                                    placeholder="-7.215XXX" step="any" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Longitude</label>
                                <input type="number" class="form-control" id="manualLng" name="lng_input"
                                    placeholder="109.9XXXXX" step="any" required>
                            </div>
                        </div>
                        <div style="font-size:0.72rem;color:#aaa;margin-top:6px;">
                            💡 Cari koordinat via Google Maps → klik kanan → "What's here?"
                        </div>
                    </div>

                    <input type="hidden" name="geometry_point" id="geometry_point_manual">

                    <div class="mb-3">
                        <label class="form-label">Nama Lokasi</label>
                        <input type="text" class="form-control" name="name" placeholder="Contoh: Warung Makan Bu Sri" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select class="form-control" name="kategori">
                            <option value="Destinasi Wisata">🏔️ Destinasi Wisata</option>
                            <option value="Penginapan">🏨 Penginapan</option>
                            <option value="Kuliner">🍽️ Kuliner</option>
                            <option value="Tempat Ibadah">🕌 Tempat Ibadah</option>
                            <option value="Fasilitas Umum">🏥 Fasilitas Umum</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Deskripsi singkat lokasi..."></textarea>
                    </div>

                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="image" accept="image/*"
                            onchange="previewImg(this, 'preview-manual')">
                        <img id="preview-manual" class="img-preview">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit-dieng" onclick="return validasiManual()">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL POLYLINE --}}
<div class="modal fade" tabindex="-1" id="modalInputPolyline">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-dieng">
                <h5 class="modal-title modal-title-dieng">
                    <i class="fa-solid fa-route"></i> Input Jalur Wisata
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('polylines.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Jalur</label>
                        <input type="text" class="form-control" name="name" placeholder="Contoh: Jalur Menuju Telaga Warna">
                    </div>
                    <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select class="form-control" name="kategori">
        <option value="Jalur Pendakian">🥾 Jalur Pendakian</option>
        <option value="Jalur Kendaraan">🚗 Jalur Kendaraan</option>
    </select>
</div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Deskripsi jalur wisata..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Geometry</label>
                        <textarea class="form-control" id="geometry_polyline" name="geometry_polyline" rows="2" readonly style="font-size:0.75rem; background:#f8f8f8;"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="image" accept="image/*"
                            onchange="previewImg(this, 'preview-polyline')">
                        <img id="preview-polyline" class="img-preview">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit-dieng">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL POLYGON --}}
<div class="modal fade" tabindex="-1" id="modalInputPolygon">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-dieng">
                <h5 class="modal-title modal-title-dieng">
                    <i class="fa-solid fa-draw-polygon"></i> Input Kawasan Wisata
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('polygon.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Nama Kawasan</label>
                        <input type="text" class="form-control" name="name" placeholder="Contoh: Kawasan Dieng Plateau">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Deskripsi kawasan wisata..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Geometry</label>
                        <textarea class="form-control" id="geometry_polygon" name="geometry_polygon" rows="2" readonly style="font-size:0.75rem; background:#f8f8f8;"></textarea>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Foto</label>
                        <input type="file" class="form-control" name="image" accept="image/*"
                            onchange="previewImg(this, 'preview-polygon')">
                        <img id="preview-polygon" class="img-preview">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-submit-dieng">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

@section('scripts')
<script>
    // Preview foto
    function previewImg(input, id) {
        const img = document.getElementById(id);
        if (input.files && input.files[0]) {
            img.src = URL.createObjectURL(input.files[0]);
            img.style.display = 'block';
        }
    }

    // Init map — center Dieng
    var map = L.map('map').setView([-7.2115, 109.9130], 13);

    // Tile layers
    var osm = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
        attribution: '© Esri'
    });

    // Draw
    var drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    var drawControl = new L.Control.Draw({
        draw: {
            position: 'topleft',
            polyline: true,
            polygon: true,
            rectangle: false,
            circle: false,
            marker: true,
            circlemarker: false
        },
        edit: false
    });
    map.addControl(drawControl);

    map.on('draw:created', function(e) {
        var type = e.layerType, layer = e.layer;
        var geom = JSON.stringify(layer.toGeoJSON().geometry);

        if (type === 'marker') {
            $('#geometry_point').val(geom);
            $('#modalInputPoint').modal('show');
            $('#modalInputPoint').on('hidden.bs.modal', function() { location.reload(); });
        } else if (type === 'polyline') {
            $('#geometry_polyline').val(geom);
            $('#modalInputPolyline').modal('show');
            $('#modalInputPolyline').on('hidden.bs.modal', function() { location.reload(); });
        } else if (type === 'polygon') {
            $('#geometry_polygon').val(geom);
            $('#modalInputPolygon').modal('show');
            $('#modalInputPolygon').on('hidden.bs.modal', function() { location.reload(); });
        }

        drawnItems.addLayer(layer);
    });

    // Popup helper
    function makePopup(f, routeDelete, routeEdit, assetBase) {
    var p = f.properties;

    var kategoriBadge = {
        'Destinasi Wisata': { bg: '#e8f5e9', color: '#2d5a27' },
        'Penginapan':       { bg: '#e3f2fd', color: '#1565c0' },
        'Kuliner':          { bg: '#fff3e0', color: '#e65100' },
        'Tempat Ibadah':    { bg: '#f3e5f5', color: '#6a1b9a' },
        'Fasilitas Umum':   { bg: '#fce4ec', color: '#c62828' },
        'Jalur Pendakian':  { bg: '#e3f2fd', color: '#1565c0' },
        'Jalur Kendaraan':  { bg: '#fff8e1', color: '#f57f17' },
    };

    var badge = p.kategori ? (kategoriBadge[p.kategori] || { bg: '#f5f5f5', color: '#666' }) : null;

    var html = '<div style="font-family:\'Poppins\',sans-serif;min-width:220px;max-width:260px;">';

    // Foto
    if (p.image) {
    html += `<div style="margin:-1px -1px 10px;border-radius:10px 10px 0 0;overflow:hidden;height:150px;background:#f0f0f0;">
        <img src="${assetBase}/${p.image}" style="width:100%;height:100%;object-fit:cover;display:block;">
    </div>`;
}

    // Badge kategori
    if (badge && p.kategori) {
        html += `<div style="margin-bottom:6px;">
            <span style="background:${badge.bg};color:${badge.color};padding:2px 10px;border-radius:20px;font-size:0.7rem;font-weight:600;">
                ${p.kategori}
            </span>
        </div>`;
    }

    // Nama
    html += `<div style="font-weight:700;font-size:0.92rem;color:#1a2e1a;margin-bottom:4px;">${p.name}</div>`;

    // Deskripsi
    if (p.description) {
        html += `<div style="font-size:0.78rem;color:#666;line-height:1.6;margin-bottom:8px;border-top:1px solid #f0f0f0;padding-top:6px;">
            ${p.description}
        </div>`;
    }

    // Tanggal
    html += `<div style="font-size:0.72rem;color:#aaa;margin-bottom:8px;">
        <i class="fa-regular fa-calendar me-1"></i>${p.created_at}
    </div>`;

    // Tombol aksi
    html += `<div style="display:flex;gap:6px;border-top:1px solid #f0f0f0;padding-top:8px;">
        <form action="${routeDelete}" method="post" class="m-0" style="flex:1;">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <input type="hidden" name="_method" value="DELETE">
            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')"
                style="width:100%;background:#fce4ec;color:#c62828;border:none;border-radius:20px;padding:5px 10px;font-size:0.75rem;font-family:\'Poppins\',sans-serif;cursor:pointer;font-weight:500;">
                <i class="fa-solid fa-trash me-1"></i>Hapus
            </button>
        </form>
        <a href="${routeEdit}"
            style="flex:1;background:#e8f5e9;color:#2d5a27;border-radius:20px;padding:5px 10px;font-size:0.75rem;text-decoration:none;text-align:center;font-weight:500;display:flex;align-items:center;justify-content:center;gap:4px;">
            <i class="fa-solid fa-pen"></i>Edit
        </a>
    </div>`;

    html += '</div>';
    return html;
}

    // GeoJSON Points
    // Definisi ikon per kategori
function getIcon(kategori) {
    var icons = {
        'Destinasi Wisata': { color: '#2d5a27', icon: '🏔️' },
        'Penginapan':        { color: '#1565c0', icon: '🏨' },
        'Kuliner':           { color: '#e65100', icon: '🍽️' },
        'Tempat Ibadah':     { color: '#6a1b9a', icon: '🕌' },
        'Fasilitas Umum':    { color: '#c62828', icon: '🏥' },
    };
    var cfg = icons[kategori] || { color: '#2d5a27', icon: '📍' };

    return L.divIcon({
        className: '',
        html: `<div style="
            background: ${cfg.color};
            width: 36px; height: 36px;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            border: 3px solid #fff;
            box-shadow: 0 3px 10px rgba(0,0,0,0.3);
            display: flex; align-items: center; justify-content: center;
        "><span style="transform:rotate(45deg);font-size:14px;">${cfg.icon}</span></div>`,
        iconSize: [36, 36],
        iconAnchor: [18, 36],
        popupAnchor: [0, -36]
    });
}

// GeoJSON Points
var points = L.geoJSON(null, {
    pointToLayer: function(feature, latlng) {
        return L.marker(latlng, { icon: getIcon(feature.properties.kategori) });
    },
    onEachFeature: function(f, layer) {
        var rd = "{{ route('points.delete', ':id') }}".replace(':id', f.properties.id);
        var re = "{{ route('points.edit', ':id') }}".replace(':id', f.properties.id);
        layer.on('click', function() {
            layer.bindPopup(makePopup(f, rd, re, "{{ asset('storage/images') }}")).openPopup();
        });
    }
});
$.getJSON("{{ route('geojson_points') }}", function(data) {
    points.addData(data); map.addLayer(points);
});

    // GeoJSON Polylines
    var polylines = L.geoJSON(null, {
    style: function(feature) {
        var colors = {
            'Jalur Pendakian': '#1565c0',
            'Jalur Kendaraan': '#f57f17',
        };
        return {
            color: colors[feature.properties.kategori] || '#1565c0',
            weight: 3
        };
    },
    onEachFeature: function(f, layer) {
        var rd = "{{ route('polylines.delete', ':id') }}".replace(':id', f.properties.id);
        var re = "{{ route('polylines.edit', ':id') }}".replace(':id', f.properties.id);
        layer.on('click', function() {
            layer.bindPopup(makePopup(f, rd, re, "{{ asset('storage/images') }}")).openPopup();
        });
    }
});
$.getJSON("{{ route('geojson_polylines') }}", function(data) {
    polylines.addData(data); map.addLayer(polylines);
});

    // GeoJSON Polygons
    var polygons = L.geoJSON(null, {
        style: { color: '#e65100', fillColor: '#ff8c00', fillOpacity: 0.25, weight: 2 },
        onEachFeature: function(f, layer) {
            var rd = "{{ route('polygons.delete', ':id') }}".replace(':id', f.properties.id);
            var re = "{{ route('polygons.edit', ':id') }}".replace(':id', f.properties.id);
            layer.on('click', function() {
                layer.bindPopup(makePopup(f, rd, re, "{{ asset('storage/images') }}")).openPopup();
            });
        }
    });
    $.getJSON("{{ route('geojson_polygons') }}", function(data) {
        polygons.addData(data); map.addLayer(polygons);
    });

    // Layer control
    L.control.layers(
        { 'OpenStreetMap': osm, 'Satellite': satellite },
        { 'Titik Wisata': points, 'Jalur Wisata': polylines, 'Kawasan Wisata': polygons }
    ).addTo(map);

    // Koordinat cursor
map.on('mousemove', function(e) {
    document.getElementById('koordinatLat').textContent = 'Lat: ' + e.latlng.lat.toFixed(6);
    document.getElementById('koordinatLng').textContent = 'Lng: ' + e.latlng.lng.toFixed(6);
});

map.on('mouseout', function() {
    document.getElementById('koordinatLat').textContent = 'Lat: -';
    document.getElementById('koordinatLng').textContent = 'Lng: -';
});

// Marker lokasi user
var userMarker = null;
var userCircle = null;

function cariLokasi() {
    var btn = document.getElementById('btnLokasi');
    var icon = document.getElementById('iconLokasi');

    // Loading state
    icon.className = 'fa-solid fa-spinner fa-spin';
    icon.style.color = 'var(--dieng-green)';
    btn.style.borderColor = 'var(--dieng-green)';

    if (!navigator.geolocation) {
        alert('Browser tidak mendukung geolocation!');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            var accuracy = position.coords.accuracy;

            // Hapus marker lama
            if (userMarker) map.removeLayer(userMarker);
            if (userCircle) map.removeLayer(userCircle);

            // Ikon lokasi user
            var userIcon = L.divIcon({
                className: '',
                html: `<div style="
                    width: 18px; height: 18px;
                    background: #1565c0;
                    border-radius: 50%;
                    border: 3px solid #fff;
                    box-shadow: 0 0 0 4px rgba(21,101,192,0.3), 0 3px 10px rgba(0,0,0,0.3);
                "></div>`,
                iconSize: [18, 18],
                iconAnchor: [9, 9],
            });

            // Tambah marker & lingkaran akurasi
            userMarker = L.marker([lat, lng], { icon: userIcon })
                .addTo(map)
                .bindPopup(`
                    <div style="font-family:'Poppins',sans-serif;text-align:center;padding:4px;">
                        <i class="fa-solid fa-location-crosshairs" style="color:#1565c0;font-size:1.2rem;"></i>
                        <div style="font-weight:600;font-size:0.85rem;margin-top:4px;">Lokasi Anda</div>
                        <div style="font-size:0.75rem;color:#888;margin-top:2px;">
                            ${lat.toFixed(6)}, ${lng.toFixed(6)}
                        </div>
                        <div style="font-size:0.72rem;color:#aaa;margin-top:2px;">
                            Akurasi: ±${Math.round(accuracy)}m
                        </div>
                    </div>
                `)
                .openPopup();

            userCircle = L.circle([lat, lng], {
                radius: accuracy,
                color: '#1565c0',
                fillColor: '#1565c0',
                fillOpacity: 0.1,
                weight: 1,
            }).addTo(map);

            // Zoom ke lokasi
            map.flyTo([lat, lng], 16, { duration: 1.5 });

            // Reset tombol
            icon.className = 'fa-solid fa-location-crosshairs';
            icon.style.color = 'var(--dieng-green)';
            btn.style.borderColor = 'var(--dieng-green)';
            btn.style.background = '#e8f5e9';
        },
        function(error) {
            // Reset tombol
            icon.className = 'fa-solid fa-location-crosshairs';
            icon.style.color = '#555';
            btn.style.borderColor = 'rgba(0,0,0,0.15)';
            btn.style.background = '#fff';

            var msg = {
                1: 'Akses lokasi ditolak. Izinkan akses lokasi di browser!',
                2: 'Lokasi tidak tersedia.',
                3: 'Waktu permintaan habis.',
            };
            alert(msg[error.code] || 'Gagal mendapatkan lokasi!');
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

function bukaModalManual() {
    new bootstrap.Modal(document.getElementById('modalInputManual')).show();
}

function previewImg(input, id) {
    const img = document.getElementById(id);
    if (input.files && input.files[0]) {
        img.src = URL.createObjectURL(input.files[0]);
        img.style.display = 'block';
    }
}

function validasiManual() {
    var lat = parseFloat(document.getElementById('manualLat').value);
    var lng = parseFloat(document.getElementById('manualLng').value);

    if (isNaN(lat) || isNaN(lng)) {
        alert('Masukkan koordinat yang valid!');
        return false;
    }

    if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
        alert('Koordinat diluar jangkauan!');
        return false;
    }

    var geom = JSON.stringify({
        type: "Point",
        coordinates: [lng, lat]
    });
    document.getElementById('geometry_point_manual').value = geom;
    return true;
}
// Marker sementara untuk input manual
var tempMarker = null;

function setKoordinatManual() {
    var lat = parseFloat(document.getElementById('inputLat').value);
    var lng = parseFloat(document.getElementById('inputLng').value);

    if (isNaN(lat) || isNaN(lng)) {
        alert('Masukkan koordinat yang valid!');
        return;
    }

    if (lat < -90 || lat > 90 || lng < -180 || lng > 180) {
        alert('Koordinat diluar jangkauan!');
        return;
    }

    // Hapus marker lama
    if (tempMarker) map.removeLayer(tempMarker);
    drawnItems.clearLayers();

    // Tambah marker baru
    tempMarker = L.marker([lat, lng], { draggable: true }).addTo(map);
    drawnItems.addLayer(tempMarker);
    map.flyTo([lat, lng], 16, { duration: 1.2 });

    // Set geometry
    var geom = JSON.stringify({
        type: "Point",
        coordinates: [lng, lat]
    });
    document.getElementById('geometry_point').value = geom;

    // Update jika marker di-drag
    tempMarker.on('drag', function(e) {
        var ll = e.target.getLatLng();
        var g = JSON.stringify({ type: "Point", coordinates: [ll.lng, ll.lat] });
        document.getElementById('geometry_point').value = g;
        document.getElementById('inputLat').value = ll.lat.toFixed(6);
        document.getElementById('inputLng').value = ll.lng.toFixed(6);
    });

    // Toast konfirmasi
    showToastMap('Koordinat berhasil ditandai di peta! Marker bisa digeser.', 'success');
}

function showToastMap(msg, type) {
    var colors = { success: '#2d5a27', error: '#c62828' };
    var toast = document.createElement('div');
    toast.style.cssText = `
        position:fixed;top:80px;right:1.5rem;z-index:99999;
        background:#fff;border-radius:12px;padding:0.8rem 1.2rem;
        box-shadow:0 8px 32px rgba(0,0,0,0.15);
        border-left:4px solid ${colors[type]};
        font-family:'Poppins',sans-serif;font-size:0.82rem;
        display:flex;align-items:center;gap:10px;
        animation:slideIn 0.4s ease;min-width:250px;
    `;
    toast.innerHTML = `
        <i class="fa-solid fa-check-circle" style="color:${colors[type]};"></i>
        <span>${msg}</span>
    `;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.transition = 'all 0.4s ease';
        toast.style.transform = 'translateX(120%)';
        toast.style.opacity = '0';
        setTimeout(function() { toast.remove(); }, 400);
    }, 3000);
}
</script>
@endsection

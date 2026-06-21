@extends('layouts.template')

@section('content')
<div style="position:relative; height:40vh; overflow:hidden;">
    <img src="{{ asset('images/dieng2.jpg') }}" style="width:100%;height:100%;object-fit:cover;">
    <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(26,46,26,0.75) 0%,rgba(45,90,39,0.5) 100%);"></div>
    <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;z-index:10;">
        <span style="display:inline-block;background:rgba(201,168,76,0.2);border:1px solid var(--dieng-gold);color:var(--dieng-gold);font-size:0.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;padding:4px 14px;border-radius:20px;margin-bottom:1rem;">
            <i class="fa-solid fa-circle-info me-1"></i> Tentang Aplikasi
        </span>
        <h1 style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:#fff;">
            Dieng <span style="color:var(--dieng-gold)">Explorer</span>
        </h1>
        <p style="color:rgba(255,255,255,0.75);font-size:0.9rem;margin-top:0.5rem;letter-spacing:0.5px;">
            Sistem Informasi Geografis Pariwisata Dataran Tinggi Dieng
        </p>
    </div>
</div>

<div style="padding: 3rem 2rem; max-width: 900px; margin: 0 auto;">

    {{-- TENTANG APLIKASI --}}
    <div style="background:#fff;border-radius:16px;padding:2rem;border:1px solid var(--dieng-mist);box-shadow:0 4px 20px rgba(0,0,0,0.05);margin-bottom:2rem;">
        <h4 style="font-family:'Playfair Display',serif;color:var(--dieng-dark);margin-bottom:1rem;">
            <i class="fa-solid fa-map-location-dot me-2" style="color:var(--dieng-gold)"></i>
            Tentang Aplikasi
        </h4>
        <p style="font-size:0.88rem;line-height:1.9;color:#555;margin-bottom:0.8rem;">
            <strong style="color:var(--dieng-green)">Dieng Explorer</strong> adalah aplikasi Sistem Informasi Geografis (SIG) berbasis web
            yang dirancang untuk memetakan dan mengelola data pariwisata di kawasan Dataran Tinggi Dieng.
        </p>
        <p style="font-size:0.88rem;line-height:1.9;color:#555;margin-bottom:0.8rem;">
            Aplikasi ini dikembangkan sebagai tugas responsi mata kuliah
            <strong>Pemrograman Geospasial Web Lanjut (PGWL)</strong> dengan memanfaatkan teknologi
            Laravel, Leaflet.js, dan PostgreSQL + PostGIS untuk pengelolaan data spasial.
        </p>
        <p style="font-size:0.88rem;line-height:1.9;color:#555;margin:0;">
            Pengguna dapat menambahkan, mengedit, dan menghapus data berupa titik wisata, jalur perjalanan,
            dan kawasan wisata lengkap dengan nama, deskripsi, dan foto.
        </p>

        <div class="row g-3 mt-3">
            <div class="col-md-4">
                <div style="background:var(--dieng-fog);border-radius:12px;padding:1.2rem;text-align:center;">
                    <i class="fa-brands fa-laravel fa-2x" style="color:#e65100;margin-bottom:8px;display:block;"></i>
                    <div style="font-size:0.82rem;font-weight:600;color:var(--dieng-dark);">Laravel 12</div>
                    <div style="font-size:0.75rem;color:#888;">PHP Framework</div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background:var(--dieng-fog);border-radius:12px;padding:1.2rem;text-align:center;">
                    <i class="fa-solid fa-map fa-2x" style="color:var(--dieng-green);margin-bottom:8px;display:block;"></i>
                    <div style="font-size:0.82rem;font-weight:600;color:var(--dieng-dark);">Leaflet.js</div>
                    <div style="font-size:0.75rem;color:#888;">Interactive Maps</div>
                </div>
            </div>
            <div class="col-md-4">
                <div style="background:var(--dieng-fog);border-radius:12px;padding:1.2rem;text-align:center;">
                    <i class="fa-solid fa-database fa-2x" style="color:var(--dieng-gold);margin-bottom:8px;display:block;"></i>
                    <div style="font-size:0.82rem;font-weight:600;color:var(--dieng-dark);">PostgreSQL + PostGIS</div>
                    <div style="font-size:0.75rem;color:#888;">Spatial Database</div>
                </div>
            </div>
        </div>
    </div>

    {{-- FITUR --}}
    <div style="background:#fff;border-radius:16px;padding:2rem;border:1px solid var(--dieng-mist);box-shadow:0 4px 20px rgba(0,0,0,0.05);margin-bottom:2rem;">
        <h4 style="font-family:'Playfair Display',serif;color:var(--dieng-dark);margin-bottom:1.2rem;">
            <i class="fa-solid fa-star me-2" style="color:var(--dieng-gold)"></i>
            Fitur Utama
        </h4>
        <div class="row g-3">
            <div class="col-md-6">
                <div style="display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:36px;height:36px;background:#e8f5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-location-dot" style="color:var(--dieng-green);font-size:0.85rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--dieng-dark);">Titik Wisata</div>
                        <div style="font-size:0.78rem;color:#777;line-height:1.6;">Tambah & kelola data titik destinasi wisata di Dieng</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:36px;height:36px;background:#e3f2fd;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-route" style="color:#1565c0;font-size:0.85rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--dieng-dark);">Jalur Wisata</div>
                        <div style="font-size:0.78rem;color:#777;line-height:1.6;">Pemetaan jalur dan rute perjalanan wisata</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:36px;height:36px;background:#fff3e0;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-draw-polygon" style="color:#e65100;font-size:0.85rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--dieng-dark);">Kawasan Wisata</div>
                        <div style="font-size:0.78rem;color:#777;line-height:1.6;">Digitasi area dan kawasan wisata di Dieng</div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div style="display:flex;align-items:flex-start;gap:12px;">
                    <div style="width:36px;height:36px;background:#fce4ec;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-image" style="color:#c62828;font-size:0.85rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.85rem;font-weight:600;color:var(--dieng-dark);">Upload Foto</div>
                        <div style="font-size:0.78rem;color:#777;line-height:1.6;">Setiap data dapat dilengkapi dengan foto dokumentasi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PROFIL PEMBUAT --}}
    <div style="background:#fff;border-radius:16px;padding:2rem;border:1px solid var(--dieng-mist);box-shadow:0 4px 20px rgba(0,0,0,0.05);">
        <h4 style="font-family:'Playfair Display',serif;color:var(--dieng-dark);margin-bottom:1.5rem;">
            <i class="fa-solid fa-user me-2" style="color:var(--dieng-gold)"></i>
            Profil Pembuat
        </h4>
        <div style="display:flex;align-items:center;gap:1.5rem;flex-wrap:wrap;">
            <div style="width:90px;height:90px;background:linear-gradient(135deg,var(--dieng-green),var(--dieng-light));border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 8px 24px rgba(45,90,39,0.25);">
                <span style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:#fff;">R</span>
            </div>
            <div>
                <div style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--dieng-dark);">
                    Rafli Andrian Hafani
                </div>
                <div style="margin-top:0.5rem;display:flex;flex-direction:column;gap:4px;">
                    <div style="font-size:0.83rem;color:#555;">
                        <i class="fa-solid fa-id-card me-2" style="color:var(--dieng-gold);width:16px;"></i>
                        <strong>24/536100/SV/24382</strong>
                    </div>
                    <div style="font-size:0.83rem;color:#555;">
                        <i class="fa-solid fa-graduation-cap me-2" style="color:var(--dieng-gold);width:16px;"></i>
                        D4 Sistem Informasi Geografis
                    </div>
                    <div style="font-size:0.83rem;color:#555;">
                        <i class="fa-solid fa-university me-2" style="color:var(--dieng-gold);width:16px;"></i>
                        Universitas Gadjah Mada
                    </div>
                    <div style="font-size:0.83rem;color:#555;">
                        <i class="fa-solid fa-book me-2" style="color:var(--dieng-gold);width:16px;"></i>
                        Pemrograman Geospasial Web Lanjut (PGWL)
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

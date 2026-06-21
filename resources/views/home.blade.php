@extends('layouts.template')

@section('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, var(--dieng-dark) 0%, var(--dieng-green) 60%, var(--dieng-mid) 100%);
        padding: 4rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(201,168,76,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -5%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(122,182,72,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .hero-title {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        font-weight: 700;
        color: #fff;
        line-height: 1.2;
    }

    .hero-title span {
        color: var(--dieng-gold);
    }

    .hero-subtitle {
        color: rgba(255,255,255,0.75);
        font-size: 0.95rem;
        font-weight: 300;
        letter-spacing: 0.5px;
        margin-top: 0.5rem;
    }

    .hero-desc {
        color: rgba(255,255,255,0.85);
        font-size: 0.9rem;
        line-height: 1.8;
        margin-top: 1.5rem;
        max-width: 600px;
    }

    .hero-badge {
        display: inline-block;
        background: rgba(201,168,76,0.2);
        border: 1px solid var(--dieng-gold);
        color: var(--dieng-gold);
        font-size: 0.72rem;
        font-weight: 600;
        letter-spacing: 2px;
        text-transform: uppercase;
        padding: 4px 14px;
        border-radius: 20px;
        margin-bottom: 1rem;
    }

    .btn-hero {
        background: linear-gradient(135deg, var(--dieng-gold), #e8c97a);
        color: var(--dieng-dark);
        font-weight: 600;
        font-size: 0.88rem;
        border: none;
        border-radius: 25px;
        padding: 10px 28px;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-block;
        margin-top: 1.5rem;
        margin-right: 10px;
    }

    .btn-hero:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(201,168,76,0.4);
        color: var(--dieng-dark);
    }

    .btn-hero-outline {
        background: transparent;
        border: 1.5px solid rgba(255,255,255,0.5);
        color: #fff;
        font-size: 0.88rem;
        border-radius: 25px;
        padding: 10px 28px;
        text-decoration: none;
        transition: all 0.3s;
        display: inline-block;
        margin-top: 1.5rem;
    }

    .btn-hero-outline:hover {
        background: rgba(255,255,255,0.1);
        border-color: #fff;
        color: #fff;
    }

    .stat-section {
        padding: 3rem 2rem;
    }

    .stat-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid var(--dieng-mist);
        padding: 1.8rem 1.5rem;
        text-align: center;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--dieng-green), var(--dieng-gold));
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 32px rgba(45,90,39,0.12);
        border-color: var(--dieng-light);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.4rem;
    }

    .stat-icon-point    { background: #e8f5e9; color: var(--dieng-green); }
    .stat-icon-polyline { background: #e3f2fd; color: #1565c0; }
    .stat-icon-polygon  { background: #fff3e0; color: #e65100; }
    .stat-icon-user     { background: #fce4ec; color: #c62828; }

    .stat-number {
        font-family: 'Playfair Display', serif;
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--dieng-dark);
        line-height: 1;
    }

    .stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--dieng-mid);
        margin-top: 0.4rem;
    }

    .info-section {
        background: #fff;
        border-top: 1px solid var(--dieng-mist);
        padding: 3rem 2rem;
    }

    .info-card {
        background: var(--dieng-fog);
        border-radius: 16px;
        padding: 2rem;
        border-left: 4px solid var(--dieng-gold);
        height: 100%;
    }

    .info-card-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.1rem;
        color: var(--dieng-dark);
        margin-bottom: 0.8rem;
    }

    .info-card p {
        font-size: 0.85rem;
        color: #555;
        line-height: 1.8;
        margin: 0;
    }

    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.6rem;
        color: var(--dieng-dark);
        margin-bottom: 0.4rem;
    }

    .section-divider {
        width: 50px;
        height: 3px;
        background: linear-gradient(90deg, var(--dieng-green), var(--dieng-gold));
        border-radius: 2px;
        margin-bottom: 2rem;
    }
</style>
@endsection

@section('content')

<!-- HERO -->
<!-- HERO CAROUSEL -->
<div style="position:relative; height: 92vh; overflow:hidden;">

    <!-- SLIDES -->
    <div id="heroSlider" style="display:flex; height:100%; transition: transform 0.8s ease; width:300%;">
        <div style="width:33.333%; height:100%; position:relative; flex-shrink:0;">
            <img src="{{ asset('images/dieng1.jpg') }}" style="width:100%;height:100%;object-fit:cover;">
            <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(26,46,26,0.75) 0%,rgba(45,90,39,0.5) 100%);"></div>
        </div>
        <div style="width:33.333%; height:100%; position:relative; flex-shrink:0;">
            <img src="{{ asset('images/dieng2.jpg') }}" style="width:100%;height:100%;object-fit:cover;">
            <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(26,46,26,0.75) 0%,rgba(45,90,39,0.5) 100%);"></div>
        </div>
        <div style="width:33.333%; height:100%; position:relative; flex-shrink:0;">
            <img src="{{ asset('images/dieng3.jpg') }}" style="width:100%;height:100%;object-fit:cover;">
            <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(26,46,26,0.75) 0%,rgba(45,90,39,0.5) 100%);"></div>
        </div>
    </div>

    <!-- KONTEN HERO -->
    <div style="position:absolute;inset:0;display:flex;align-items:center;z-index:10;padding: 0 4rem;">
        <div>
            <span style="display:inline-block;background:rgba(201,168,76,0.2);border:1px solid var(--dieng-gold);color:var(--dieng-gold);font-size:0.72rem;font-weight:600;letter-spacing:2px;text-transform:uppercase;padding:4px 14px;border-radius:20px;margin-bottom:1rem;">
                <i class="fa-solid fa-mountain-sun me-1"></i> Dataran Tinggi Dieng
            </span>
            <h1 style="font-family:'Playfair Display',serif;font-size:3.5rem;font-weight:700;color:#fff;line-height:1.1;margin-bottom:0.8rem;">
                Dieng <span style="color:var(--dieng-gold)">Explorer</span>
            </h1>
            <p style="color:rgba(255,255,255,0.75);font-size:1rem;font-weight:300;letter-spacing:0.5px;margin-bottom:1rem;">
                Discover the Beauty of Dieng Highland
            </p>
            <p style="color:rgba(255,255,255,0.85);font-size:0.9rem;line-height:1.8;max-width:550px;margin-bottom:2rem;">
                Aplikasi pemetaan interaktif untuk menjelajahi destinasi wisata, jalur perjalanan,
                dan kawasan wisata di Dataran Tinggi Dieng.
            </p>
            <div>
                @auth
                    <a href="{{ route('map') }}" style="background:linear-gradient(135deg,var(--dieng-gold),#e8c97a);color:var(--dieng-dark);font-weight:600;font-size:0.88rem;border:none;border-radius:25px;padding:12px 32px;text-decoration:none;transition:all 0.3s;display:inline-block;margin-right:12px;">
                        <i class="fa-solid fa-map me-2"></i>Buka Peta
                    </a>
                    <a href="{{ route('table') }}" style="background:transparent;border:1.5px solid rgba(255,255,255,0.6);color:#fff;font-size:0.88rem;border-radius:25px;padding:12px 32px;text-decoration:none;transition:all 0.3s;display:inline-block;">
                        <i class="fa-solid fa-table me-2"></i>Lihat Data
                    </a>
                @else
                    <a href="{{ route('login') }}" style="background:linear-gradient(135deg,var(--dieng-gold),#e8c97a);color:var(--dieng-dark);font-weight:600;font-size:0.88rem;border:none;border-radius:25px;padding:12px 32px;text-decoration:none;transition:all 0.3s;display:inline-block;">
                        <i class="fa-solid fa-right-to-bracket me-2"></i>Login untuk Mulai
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- STATISTIK -->
<div class="stat-section">
    <div class="container">
        <h2 class="section-title">Statistik Data</h2>
        <div class="section-divider"></div>
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-point">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div class="stat-number">{{ $points_count ?? 0 }}</div>
                    <div class="stat-label">Titik Wisata</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-polyline">
                        <i class="fa-solid fa-route"></i>
                    </div>
                    <div class="stat-number">{{ $polylines_count ?? 0 }}</div>
                    <div class="stat-label">Jalur Wisata</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-polygon">
                        <i class="fa-solid fa-draw-polygon"></i>
                    </div>
                    <div class="stat-number">{{ $polygons_count ?? 0 }}</div>
                    <div class="stat-label">Kawasan Wisata</div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card">
                    <div class="stat-icon stat-icon-user">
                        <i class="fa-solid fa-users"></i>
                    </div>
                    <div class="stat-number">{{ $users_count ?? 0 }}</div>
                    <div class="stat-label">Pengguna</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- INFO -->
<div class="info-section">
    <div class="container">
        <h2 class="section-title">Tentang Aplikasi</h2>
        <div class="section-divider"></div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-card-title">
                        <i class="fa-solid fa-map-location-dot me-2" style="color:var(--dieng-gold)"></i>
                        Pemetaan Interaktif
                    </div>
                    <p>Tambahkan titik wisata, jalur perjalanan, dan kawasan wisata langsung dari peta menggunakan tools digitasi yang tersedia.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-card-title">
                        <i class="fa-solid fa-database me-2" style="color:var(--dieng-gold)"></i>
                        Kelola Data Lengkap
                    </div>
                    <p>Setiap data dapat dilengkapi dengan nama, deskripsi, dan foto. Data tersimpan di database PostgreSQL dengan dukungan PostGIS.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-card">
                    <div class="info-card-title">
                        <i class="fa-solid fa-table-list me-2" style="color:var(--dieng-gold)"></i>
                        Tabel Data
                    </div>
                    <p>Lihat, edit, dan hapus semua data dalam tampilan tabel yang rapi dan mudah digunakan untuk pengelolaan data wisata.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- GRAFIK -->
<div style="padding: 3rem 2rem; background: #fff; border-top: 1px solid var(--dieng-mist);">
    <div class="container">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.6rem;color:var(--dieng-dark);margin-bottom:0.4rem;">
            Grafik Data
        </h2>
        <div style="width:50px;height:3px;background:linear-gradient(90deg,var(--dieng-green),var(--dieng-gold));border-radius:2px;margin-bottom:2rem;"></div>

        <div class="row g-4">
            <!-- Grafik Kategori Titik -->
            <div class="col-md-6">
                <div style="background:var(--dieng-fog);border-radius:16px;padding:1.5rem;border:1px solid var(--dieng-mist);">
                    <div style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:var(--dieng-mid);margin-bottom:1rem;">
                        <i class="fa-solid fa-location-dot me-2" style="color:var(--dieng-gold)"></i>
                        Titik Wisata per Kategori
                    </div>
                    <canvas id="chartTitik" height="200"></canvas>
                </div>
            </div>

            <!-- Grafik Jalur -->
            <div class="col-md-6">
                <div style="background:var(--dieng-fog);border-radius:16px;padding:1.5rem;border:1px solid var(--dieng-mist);">
                    <div style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:var(--dieng-mid);margin-bottom:1rem;">
                        <i class="fa-solid fa-route me-2" style="color:var(--dieng-gold)"></i>
                        Jalur Wisata per Kategori
                    </div>
                    <canvas id="chartJalur" height="200"></canvas>
                </div>
            </div>

            <!-- Grafik Total -->
            <div class="col-md-12">
                <div style="background:var(--dieng-fog);border-radius:16px;padding:1.5rem;border:1px solid var(--dieng-mist);">
                    <div style="font-size:0.8rem;font-weight:600;text-transform:uppercase;letter-spacing:1px;color:var(--dieng-mid);margin-bottom:1rem;">
                        <i class="fa-solid fa-chart-bar me-2" style="color:var(--dieng-gold)"></i>
                        Total Data Keseluruhan
                    </div>
                    <canvas id="chartTotal" height="80"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data dari controller
    var dataTitikKategori = @json($points_by_kategori ?? []);
    var dataJalurKategori = @json($polylines_by_kategori ?? []);
    var totalData = {
        titik: {{ $points_count ?? 0 }},
        jalur: {{ $polylines_count ?? 0 }},
        kawasan: {{ $polygons_count ?? 0 }},
    };

    // Warna kategori titik
    var warnaKategori = {
        'Destinasi Wisata': '#2d5a27',
        'Penginapan':       '#1565c0',
        'Kuliner':          '#e65100',
        'Tempat Ibadah':    '#6a1b9a',
        'Fasilitas Umum':   '#c62828',
    };

    // Chart Titik per Kategori
    var labelsTitik = dataTitikKategori.map(d => d.kategori);
    var countsTitik = dataTitikKategori.map(d => d.total);
    var colorsTitik = labelsTitik.map(l => warnaKategori[l] || '#888');

    new Chart(document.getElementById('chartTitik'), {
        type: 'doughnut',
        data: {
            labels: labelsTitik,
            datasets: [{
                data: countsTitik,
                backgroundColor: colorsTitik,
                borderWidth: 3,
                borderColor: '#f0f5f0',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { family: 'Poppins', size: 11 },
                        padding: 12,
                    }
                }
            }
        }
    });

    // Chart Jalur per Kategori
    var labelsJalur = dataJalurKategori.map(d => d.kategori);
    var countsJalur = dataJalurKategori.map(d => d.total);
    var colorsJalur = ['#1565c0', '#f57f17'];

    new Chart(document.getElementById('chartJalur'), {
        type: 'doughnut',
        data: {
            labels: labelsJalur,
            datasets: [{
                data: countsJalur,
                backgroundColor: colorsJalur,
                borderWidth: 3,
                borderColor: '#f0f5f0',
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        font: { family: 'Poppins', size: 11 },
                        padding: 12,
                    }
                }
            }
        }
    });

    // Chart Total Bar
    new Chart(document.getElementById('chartTotal'), {
        type: 'bar',
        data: {
            labels: ['Titik Wisata', 'Jalur Wisata', 'Kawasan Wisata'],
            datasets: [{
                label: 'Jumlah Data',
                data: [totalData.titik, totalData.jalur, totalData.kawasan],
                backgroundColor: [
                    'rgba(45,90,39,0.8)',
                    'rgba(21,101,192,0.8)',
                    'rgba(230,81,0,0.8)',
                ],
                borderColor: [
                    '#2d5a27',
                    '#1565c0',
                    '#e65100',
                ],
                borderWidth: 2,
                borderRadius: 8,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { family: 'Poppins', size: 11 }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    ticks: { font: { family: 'Poppins', size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });
</script>
@endpush

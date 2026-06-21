<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebGIS Pariwisata Dieng</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <style>
        :root {
            --dieng-dark:   #1a2e1a;
            --dieng-green:  #2d5a27;
            --dieng-mid:    #4a7c59;
            --dieng-light:  #7ab648;
            --dieng-mist:   #c8dfc8;
            --dieng-fog:    #f0f5f0;
            --dieng-gold:   #c9a84c;
            --dieng-cream:  #faf8f2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dieng-cream);
            color: var(--dieng-dark);
        }

        /* NAVBAR */
        .navbar-dieng {
            background: linear-gradient(135deg, var(--dieng-dark) 0%, var(--dieng-green) 100%);
            padding: 0.75rem 2rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            border-bottom: 2px solid var(--dieng-gold);
            position: sticky;
            top: 0;
            z-index: 9999;
        }

        .navbar-brand-text {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: 1px;
            text-decoration: none;
        }

        .navbar-brand-sub {
            font-size: 0.65rem;
            color: var(--dieng-gold);
            font-weight: 300;
            letter-spacing: 3px;
            text-transform: uppercase;
            display: block;
            margin-top: -3px;
        }

        .nav-dieng-link {
            color: rgba(255,255,255,0.85) !important;
            font-size: 0.83rem;
            font-weight: 400;
            padding: 6px 14px !important;
            border-radius: 20px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .nav-dieng-link:hover,
        .nav-dieng-link.active {
            background: rgba(255,255,255,0.15);
            color: #fff !important;
        }

        .nav-dieng-link i { margin-right: 5px; }

        .btn-logout {
            background: linear-gradient(135deg, var(--dieng-gold), #e8c97a);
            color: var(--dieng-dark) !important;
            font-weight: 600;
            font-size: 0.83rem;
            border: none;
            border-radius: 20px;
            padding: 6px 18px;
            transition: all 0.3s;
            text-decoration: none;
        }

        .btn-logout:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(201,168,76,0.4);
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--dieng-fog); }
        ::-webkit-scrollbar-thumb { background: var(--dieng-mist); border-radius: 10px; }
    </style>

    @yield('styles')
</head>

<body>
    <!-- LOADING SCREEN -->
<div id="loadingScreen" style="
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, #1a2e1a 0%, #2d5a27 60%, #4a7c59 100%);
    z-index: 999999;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    transition: opacity 0.6s ease, visibility 0.6s ease;
">
    <!-- Logo -->
    <div style="text-align:center;margin-bottom:2rem;animation: fadeInDown 0.8s ease;">
        <div style="font-size:4rem;margin-bottom:0.5rem;">
            <i class="fa-solid fa-mountain-sun" style="color:#c9a84c;filter:drop-shadow(0 4px 12px rgba(201,168,76,0.4));"></i>
        </div>
        <div style="font-family:'Playfair Display',serif;font-size:2rem;font-weight:700;color:#fff;letter-spacing:2px;">
            Dieng <span style="color:#c9a84c;">Explorer</span>
        </div>
        <div style="font-size:0.72rem;color:rgba(255,255,255,0.6);letter-spacing:4px;text-transform:uppercase;margin-top:4px;">
            Discover the Highland of Dieng
        </div>
    </div>

    <!-- Loading bar -->
    <div style="width:200px;height:3px;background:rgba(255,255,255,0.15);border-radius:10px;overflow:hidden;margin-bottom:1rem;">
        <div id="loadingBar" style="
            height:100%;
            width:0%;
            background:linear-gradient(90deg,#c9a84c,#e8c97a);
            border-radius:10px;
            transition: width 0.1s ease;
        "></div>
    </div>

    <!-- Loading text -->
    <div id="loadingText" style="font-size:0.78rem;color:rgba(255,255,255,0.5);letter-spacing:1px;font-family:'Poppins',sans-serif;">
        Memuat peta...
    </div>
</div>

<style>
@keyframes fadeInDown {
    from { transform: translateY(-30px); opacity: 0; }
    to   { transform: translateY(0);     opacity: 1; }
}
</style>

<script>
    var loadingTexts = [
        'Memuat peta...',
        'Menyiapkan data wisata...',
        'Menghubungkan ke database...',
        'Hampir selesai...',
    ];

    var progress = 0;
    var textIndex = 0;
    var bar = document.getElementById('loadingBar');
    var text = document.getElementById('loadingText');

    var interval = setInterval(function() {
        progress += Math.random() * 20 + 5;
        if (progress > 100) progress = 100;
        bar.style.width = progress + '%';

        textIndex = Math.floor((progress / 100) * loadingTexts.length);
        if (textIndex >= loadingTexts.length) textIndex = loadingTexts.length - 1;
        text.textContent = loadingTexts[textIndex];

        if (progress >= 100) {
            clearInterval(interval);
            setTimeout(function() {
                var screen = document.getElementById('loadingScreen');
                screen.style.opacity = '0';
                screen.style.visibility = 'hidden';
            }, 300);
        }
    }, 150);
</script>

    <!-- NAVBAR -->
    <nav class="navbar-dieng d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-3 text-decoration-none">
            <i class="fa-solid fa-mountain-sun fa-xl" style="color: var(--dieng-gold)"></i>
            <div>
                <span class="navbar-brand-text">Dieng Explorer</span>
                <span class="navbar-brand-sub">Discover the Highland of Dieng</span>
            </div>
        </a>
        <div class="d-flex align-items-center gap-1">
    <a href="{{ route('home') }}" class="nav-dieng-link {{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i> Beranda
    </a>
    <a href="{{ route('about') }}" class="nav-dieng-link {{ request()->routeIs('about') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-info"></i> Tentang
    </a>

    @auth
        <a href="{{ route('map') }}" class="nav-dieng-link {{ request()->routeIs('map') ? 'active' : '' }}">
            <i class="fa-solid fa-map"></i> Peta
        </a>
        <a href="{{ route('table') }}" class="nav-dieng-link {{ request()->routeIs('table') ? 'active' : '' }}">
            <i class="fa-solid fa-table"></i> Tabel
        </a>
        <div class="d-flex align-items-center gap-2 ms-2">
            <div style="width:34px;height:34px;background:var(--dieng-gold);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:0.85rem;color:var(--dieng-dark);">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <span style="color:rgba(255,255,255,0.85);font-size:0.82rem;">
                {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </button>
            </form>
        </div>
    @else
        <a href="{{ route('login') }}" class="btn-logout ms-2">
            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
        </a>
    @endauth
</div>
    </nav>

    @yield('content')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    @yield('scripts')
    @stack('scripts')

    <!-- TOAST NOTIFIKASI -->
@if(session('success'))
<div id="toastNotif" style="
    position: fixed;
    top: 80px;
    right: 1.5rem;
    z-index: 99999;
    background: #fff;
    border-radius: 14px;
    padding: 1rem 1.2rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    border-left: 4px solid var(--dieng-light);
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 280px;
    max-width: 380px;
    animation: slideIn 0.4s ease;
">
    <div style="width:36px;height:36px;background:#e8f5e9;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fa-solid fa-check" style="color:var(--dieng-green);font-size:0.9rem;"></i>
    </div>
    <div>
        <div style="font-size:0.78rem;font-weight:700;color:var(--dieng-dark);text-transform:uppercase;letter-spacing:0.5px;">Berhasil!</div>
        <div style="font-size:0.83rem;color:#555;margin-top:2px;">{{ session('success') }}</div>
    </div>
    <button onclick="document.getElementById('toastNotif').remove()" style="background:none;border:none;color:#aaa;cursor:pointer;margin-left:auto;font-size:1rem;padding:0;">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

<style>
@keyframes slideIn {
    from { transform: translateX(120%); opacity: 0; }
    to   { transform: translateX(0);    opacity: 1; }
}
</style>

<script>
    // Auto hide setelah 3 detik
    setTimeout(function() {
        var toast = document.getElementById('toastNotif');
        if (toast) {
            toast.style.transition = 'all 0.4s ease';
            toast.style.transform = 'translateX(120%)';
            toast.style.opacity = '0';
            setTimeout(function() { toast.remove(); }, 400);
        }
    }, 3000);
</script>
@endif

@if(session('error'))
<div id="toastError" style="
    position: fixed;
    top: 80px;
    right: 1.5rem;
    z-index: 99999;
    background: #fff;
    border-radius: 14px;
    padding: 1rem 1.2rem;
    box-shadow: 0 8px 32px rgba(0,0,0,0.15);
    border-left: 4px solid #e74c3c;
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 280px;
    max-width: 380px;
    animation: slideIn 0.4s ease;
">
    <div style="width:36px;height:36px;background:#fce4ec;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <i class="fa-solid fa-xmark" style="color:#c62828;font-size:0.9rem;"></i>
    </div>
    <div>
        <div style="font-size:0.78rem;font-weight:700;color:var(--dieng-dark);text-transform:uppercase;letter-spacing:0.5px;">Gagal!</div>
        <div style="font-size:0.83rem;color:#555;margin-top:2px;">{{ session('error') }}</div>
    </div>
    <button onclick="document.getElementById('toastError').remove()" style="background:none;border:none;color:#aaa;cursor:pointer;margin-left:auto;font-size:1rem;padding:0;">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>

<script>
    setTimeout(function() {
        var toast = document.getElementById('toastError');
        if (toast) {
            toast.style.transition = 'all 0.4s ease';
            toast.style.transform = 'translateX(120%)';
            toast.style.opacity = '0';
            setTimeout(function() { toast.remove(); }, 400);
        }
    }, 3000);
</script>
@endif
</body>
</html>

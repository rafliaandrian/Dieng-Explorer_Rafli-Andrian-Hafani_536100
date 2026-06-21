<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — WebGIS Pariwisata Dieng</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --dieng-dark:  #1a2e1a;
            --dieng-green: #2d5a27;
            --dieng-mid:   #4a7c59;
            --dieng-light: #7ab648;
            --dieng-mist:  #c8dfc8;
            --dieng-fog:   #f0f5f0;
            --dieng-gold:  #c9a84c;
            --dieng-cream: #faf8f2;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--dieng-dark) 0%, var(--dieng-green) 60%, var(--dieng-mid) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.25);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .login-logo i {
            font-size: 2.5rem;
            color: var(--dieng-gold);
        }

        .login-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dieng-dark);
            text-align: center;
            margin-top: 0.5rem;
        }

        .login-subtitle {
            font-size: 0.78rem;
            color: #888;
            text-align: center;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 1.5rem;
        }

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
            font-size: 0.88rem;
            padding: 10px 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--dieng-light);
            box-shadow: 0 0 0 3px rgba(122,182,72,0.15);
        }

        .btn-login {
            background: linear-gradient(135deg, var(--dieng-green), var(--dieng-light));
            color: #fff;
            border: none;
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 0.88rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            margin-top: 0.5rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(45,90,39,0.35);
        }

        .btn-register {
            background: transparent;
            border: 1.5px solid var(--dieng-mist);
            border-radius: 25px;
            padding: 10px 20px;
            font-size: 0.88rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            width: 100%;
            transition: all 0.3s;
            cursor: pointer;
            margin-top: 0.5rem;
            color: var(--dieng-green);
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-register:hover {
            border-color: var(--dieng-green);
            background: var(--dieng-fog);
            color: var(--dieng-dark);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 1rem 0;
        }

        .divider hr {
            flex: 1;
            border-color: var(--dieng-mist);
        }

        .divider span {
            font-size: 0.75rem;
            color: #aaa;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.82rem;
            color: #dc2626;
            margin-bottom: 1rem;
        }

        .back-home {
            text-align: center;
            margin-top: 1.2rem;
        }

        .back-home a {
            font-size: 0.78rem;
            color: #888;
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-home a:hover { color: var(--dieng-green); }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-logo">
        <i class="fa-solid fa-mountain-sun"></i>
        <div class="login-title">Dieng Explorer</div>
        <div class="login-subtitle">Masuk ke akun Anda</div>
    </div>

    @if(session('status'))
        <div class="alert-error" style="background:#f0fdf4;border-color:#86efac;color:#16a34a;">
            {{ session('status') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email"
                value="{{ old('email') }}" required autofocus
                placeholder="email@example.com">
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password"
                required placeholder="••••••••">
        </div>

        <div class="d-flex align-items-center justify-content-between mb-3">
            <label class="d-flex align-items-center gap-2" style="font-size:0.82rem;color:#666;cursor:pointer;">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            @if(Route::has('password.request'))
                <a href="{{ route('password.request') }}"
                    style="font-size:0.78rem;color:var(--dieng-mid);text-decoration:none;">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="btn-login">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Masuk
        </button>
    </form>

    <div class="divider">
        <hr><span>atau</span><hr>
    </div>

    <a href="{{ route('register') }}" class="btn-register">
        <i class="fa-solid fa-user-plus me-2"></i>Daftar Akun Baru
    </a>

    <div class="back-home">
        <a href="{{ route('home') }}">
            <i class="fa-solid fa-arrow-left me-1"></i>Kembali ke Beranda
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

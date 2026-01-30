<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Adopsi Kucing</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            /* Gradient Background Lebih Hangat/Pinkish */
            background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 25px; /* Sudut lebih bulat */
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            overflow: visible; /* Agar logo bisa keluar */
            width: 100%;
            max-width: 420px; /* Sedikit lebih ramping */
            position: relative;
            border: 2px solid rgba(255, 255, 255, 0.5);
        }

        @keyframes float {
            0% { transform: translateY(0px) rotate(-5deg); }
            50% { transform: translateY(-12px) rotate(5deg); }
            100% { transform: translateY(0px) rotate(-5deg); }
        }

        .logo-container {
            /* UBAH WARNA JADI PINK KUCING */
            background: #ff8fab; 
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Posisi lebih naik */
            margin: -50px auto 25px; 
            border: 4px solid white;
            box-shadow: 0 8px 20px rgba(255, 143, 171, 0.5);
            /* Animasi float + rotasi agar lebih lucu */
            animation: float 4s ease-in-out infinite;
        }

        .form-control {
            border-radius: 50px;
            padding: 12px 20px;
            background-color: #fff;
            border: 2px solid #f0f0f0;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #ff8fab; /* Fokus warna pink */
        }

        .input-group-text {
            background: #fff;
            border: 2px solid #f0f0f0;
            border-right: none;
        }

        /* Tombol Pink */
        .btn-primary-custom {
            background: linear-gradient(to right, #ff8fab, #ff7495);
            border: none;
            border-radius: 50px;
            padding: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(255, 116, 149, 0.4);
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 116, 149, 0.6);
            background: linear-gradient(to right, #ff7495, #ff8fab);
        }
        
        .text-pink { color: #ff7495; }
        .link-pink:hover { color: #ff7495 !important; }

        /* Dekorasi Cakar Latar Belakang */
        .bg-paw {
            position: absolute;
            color: rgba(255, 255, 255, 0.15);
            z-index: -1;
            font-size: 15rem;
            transform: rotate(-20deg);
        }
    </style>
</head>
<body>

    <i class="bi bi-paw-fill bg-paw" style="top: -50px; left: -50px;"></i>
    <i class="bi bi-paw-fill bg-paw" style="bottom: -80px; right: -30px; font-size: 20rem; transform: rotate(30deg);"></i>

    <div class="container px-4">
        <div class="login-card p-4 pt-5 mx-auto" data-aos="zoom-in" data-aos-duration="800">
            
            <div class="logo-container">
                <i class="bi bi-paw-fill text-white" style="font-size: 3rem; transform: rotate(-10deg);"></i>
            </div>

            <div class="text-center mb-4 mt-3">
                <h3 class="fw-bold text-dark mb-1">Hello, Hooman! 👋</h3>
                <p class="text-muted small">Siap bertemu majikan barumu?</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 py-2 small border-0 bg-danger-subtle text-danger fw-bold">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="px-2">
                @csrf

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text rounded-start-pill ps-3 text-pink"><i class="bi bi-envelope-fill"></i></span>
                        <input type="email" name="email" class="form-control border-start-0 rounded-end-pill" placeholder="Email" value="{{ old('email') }}" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <div class="input-group">
                        <span class="input-group-text rounded-start-pill ps-3 text-pink"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password" class="form-control border-start-0 rounded-end-pill" placeholder="Password" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 ps-2 pe-2">
                    <div class="form-check">
                        <input class="form-check-input border-2" type="checkbox" name="remember" id="remember_me" style="accent-color: #ff8fab;">
                        <label class="form-check-label small fw-bold text-muted" for="remember_me">
                            Ingat Saya
                        </label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="small text-decoration-none fw-bold text-pink link-pink">Lupa Password?</a>
                    @endif
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-primary-custom text-white">
                        MASUK <i class="bi bi-box-arrow-in-right ms-2"></i>
                    </button>
                </div>

                <div class="text-center pb-2">
                    <p class="small text-muted mb-1 fw-bold">Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="fw-bold text-decoration-none fs-6 text-pink link-pink">
                        Daftar & Temukan Teman Kecilmu!
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AnabulKita - Temukan Sahabatmu</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        /* TEMA PINK ANABUL */
        body { 
            font-family: 'Poppins', sans-serif; 
            background-color: #fff5f8; 
            padding-top: 76px; 
            color: #555;
        }
        
        .navbar { 
            background-color: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(255, 116, 149, 0.1); 
        }
        .nav-link { color: #666; font-weight: 500; }
        .nav-link:hover { color: #ff7495; }
        
        .hero-section {
            background: linear-gradient(135deg, #a18cd1 0%, #fbc2eb 100%);
            color: white;
            padding: 100px 0 120px;
            border-radius: 0 0 50px 50px;
            margin-top: -20px;
            position: relative;
            overflow: hidden;
        }

        .bg-paw-hero {
            position: absolute;
            color: rgba(255, 255, 255, 0.1);
            font-size: 15rem;
            z-index: 0;
            transform: rotate(-20deg);
        }

        .btn-pink {
            background: linear-gradient(to right, #ff8fab, #ff7495);
            border: none;
            color: white;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(255, 116, 149, 0.3);
            transition: all 0.3s;
        }
        .btn-pink:hover, .btn-pink.active {
            transform: translateY(-2px);
            background: linear-gradient(to right, #ff7495, #ff8fab);
            color: white;
            box-shadow: 0 8px 20px rgba(255, 116, 149, 0.5);
        }

        .btn-outline-pink {
            border: 2px solid #ff8fab;
            color: #ff7495;
            border-radius: 50px;
            font-weight: 600;
            padding: 8px 25px;
            background: white;
            transition: all 0.3s;
        }
        .btn-outline-pink:hover, .btn-outline-pink.active {
            background: #ff8fab;
            color: white;
            border-color: #ff8fab;
        }

        .card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.3s;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(255, 116, 149, 0.2);
        }

        .text-pink { color: #ff7495 !important; }
        .bg-pink-soft { background-color: #ffeef2; color: #ff7495; }
        
        .feature-icon {
            font-size: 2.5rem;
            color: #ff8fab;
            margin-bottom: 15px;
            background: #fff;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            display: inline-block;
        }

        /* Modal Custom Style */
        .modal-content {
            border-radius: 25px;
            border: none;
            overflow: hidden;
        }
        .modal-header {
            background-color: #fff5f8;
            border-bottom: 1px solid #ffeef2;
        }

        footer {
            background: linear-gradient(to right, #4a4a4a, #2c2c2c);
            color: #ddd;
            margin-top: 80px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-pink fs-3" href="{{ route('hewan.index') }}">
                <i class="bi bi-paw-fill"></i> Anabul<span class="text-dark">Kita</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="{{ route('hewan.index') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Tentang</a></li>
                    
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item dropdown ms-3">
                                <a class="btn btn-pink dropdown-toggle px-4" href="#" role="button" data-bs-toggle="dropdown">
                                    Halo, {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu border-0 shadow mt-2 rounded-4">
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger py-2">
                                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item ms-3">
                                <a href="{{ route('login') }}" class="btn btn-outline-pink px-4">Masuk</a>
                            </li>
                            <li class="nav-item ms-2">
                                <a href="{{ route('register') }}" class="btn btn-pink px-4">Daftar</a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section text-center">
        <i class="bi bi-paw-fill bg-paw-hero" style="top: -50px; left: -50px;"></i>
        <i class="bi bi-paw-fill bg-paw-hero" style="bottom: 20px; right: -30px; font-size: 20rem; transform: rotate(30deg);"></i>

        <div class="container position-relative" data-aos="zoom-in" data-aos-duration="1000">
            <h1 class="display-3 fw-bold mb-3">Temukan Anabul Impianmu! 🐾</h1>
            <p class="lead mb-4 fs-4" style="opacity: 0.9;">
                Jangan beli, lebih baik adopsi. Berikan kucing, anjing, dan hewan lainnya rumah kedua yang hangat.
            </p>
            <a href="{{ route('hewan.create') }}" class="btn btn-light text-pink btn-lg fw-bold shadow-lg rounded-pill px-5 py-3">
                <i class="bi bi-plus-circle-fill me-2"></i> Pasang Iklan Adopsi
            </a>
        </div>
    </div>

    <div class="container mt-5">
        
        <div class="row text-center mb-5 justify-content-center">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="p-3">
                    <span class="feature-icon"><i class="bi bi-house-heart-fill"></i></span>
                    <h5 class="fw-bold mt-3">Solusi Overpopulasi</h5>
                    <p class="text-muted small">Bantu hewan terlantar menemukan rumah agar populasi tetap terjaga.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="p-3">
                    <span class="feature-icon"><i class="bi bi-shield-check"></i></span>
                    <h5 class="fw-bold mt-3">Aman & Terpercaya</h5>
                    <p class="text-muted small">Platform yang aman untuk mempertemukan pecinta hewan sejati.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="p-3">
                    <span class="feature-icon"><i class="bi bi-gift-fill"></i></span>
                    <h5 class="fw-bold mt-3">100% Gratis</h5>
                    <p class="text-muted small">Tidak ada biaya admin. Semuanya demi kesejahteraan anabul.</p>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 pt-3 border-bottom pb-3" data-aos="fade-right">
            <h3 class="fw-bold text-dark">🐶🐱 Teman Kecil Mencari Rumah</h3>
        </div>

        <div class="row justify-content-center mb-4" data-aos="fade-up">
            <div class="col-md-8 text-center">
                <p class="text-muted small mb-2 fw-bold">Pilih Kategori:</p>
                <div class="btn-group shadow-sm rounded-pill p-1 bg-white" role="group">
                    <a href="{{ route('hewan.index') }}" 
                       class="btn rounded-pill px-4 {{ request('kategori') == '' ? 'btn-pink' : 'btn-outline-pink border-0 text-muted' }}">
                       Semua
                    </a>
                    <a href="{{ route('hewan.index', ['kategori' => 'Kucing']) }}" 
                       class="btn rounded-pill px-4 {{ request('kategori') == 'Kucing' ? 'btn-pink' : 'btn-outline-pink border-0 text-muted' }}">
                       🐱 Kucing
                    </a>
                    <a href="{{ route('hewan.index', ['kategori' => 'Anjing']) }}" 
                       class="btn rounded-pill px-4 {{ request('kategori') == 'Anjing' ? 'btn-pink' : 'btn-outline-pink border-0 text-muted' }}">
                       🐶 Anjing
                    </a>
                    <a href="{{ route('hewan.index', ['kategori' => 'Lainnya']) }}" 
                       class="btn rounded-pill px-4 {{ request('kategori') == 'Lainnya' ? 'btn-pink' : 'btn-outline-pink border-0 text-muted' }}">
                       🐰 Lainnya
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 text-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if($hewans->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="bi bi-search display-1 opacity-25"></i>
                <h4 class="mt-3">Belum ada anabul di kategori ini.</h4>
                <a href="{{ route('hewan.index') }}" class="btn btn-link text-pink text-decoration-none">Lihat Semua Anabul</a>
            </div>
        @endif

        <div class="row">
            @foreach($hewans as $data)
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-duration="800">
                <div class="card h-100">
                    
                    <div class="position-relative">
                        <img src="{{ asset('storage/foto-hewan/' . $data->foto) }}" 
                             class="card-img-top" 
                             style="height: 260px; object-fit: cover;" 
                             loading="lazy" 
                             alt="{{ $data->nama }}">
                        <span class="position-absolute top-0 end-0 bg-white text-pink px-3 py-1 m-3 rounded-pill fw-bold shadow-sm small">
                            <i class="bi bi-circle-fill small me-1 text-success"></i> Siap Adopsi
                        </span>
                    </div>
                    
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="card-title fw-bold text-dark mb-0">{{ $data->nama }}</h4>
                            @if($data->kelamin == 'Jantan')
                                <span class="badge bg-primary rounded-pill"><i class="bi bi-gender-male"></i> Jantan</span>
                            @elseif($data->kelamin == 'Betina')
                                <span class="badge bg-danger rounded-pill"><i class="bi bi-gender-female"></i> Betina</span>
                            @endif
                        </div>

                        <div class="mb-3 d-flex flex-wrap gap-1">
                            <span class="badge bg-pink-soft border border-pink-subtle rounded-pill px-3 py-2">
                                <i class="bi bi-tag-fill me-1"></i> {{ $data->jenis }}
                            </span>
                            <span class="badge bg-light text-muted border rounded-pill px-3 py-2">
                                {{ $data->umur }} Bulan
                            </span>

                            @if($data->vaksin == 'Sudah')
                                <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2">
                                    <i class="bi bi-shield-check"></i> Vaksin
                                </span>
                            @endif
                            
                            @if($data->steril == 'Sudah')
                                <span class="badge bg-warning-subtle text-warning border border-warning rounded-pill px-2">
                                    <i class="bi bi-scissors"></i> Steril
                                </span>
                            @endif
                        </div>

                        <p class="card-text text-muted small">
                            {{ Str::limit($data->deskripsi, 90) }}
                            <a href="#" class="text-pink fw-bold text-decoration-none" data-bs-toggle="modal" data-bs-target="#detailModal{{ $data->id }}">
                                Baca Selengkapnya
                            </a>
                        </p>
                        
                        <hr class="border-light my-3">

                        <div class="d-grid gap-2">
                            @php
                                $hp = $data->no_hp ?? '628000000000';
                                if(substr($hp, 0, 1) == '0'){ $hp = '62'.substr($hp, 1); }
                                $pesan = "Halo, saya tertarik mengadopsi " . $data->nama;
                            @endphp

                            <a href="https://wa.me/{{ $hp }}?text={{ urlencode($pesan) }}" target="_blank" class="btn btn-success fw-bold rounded-pill shadow-sm py-2">
                                <i class="bi bi-whatsapp me-2"></i> Hubungi Pemilik
                            </a>

                            @auth
                                @if(Auth::user()->role == 'admin' || Auth::id() == $data->user_id)
                                    <div class="d-flex gap-2 mt-1">
                                        <a href="{{ route('hewan.edit', $data->id) }}" class="btn btn-outline-warning w-50 btn-sm rounded-pill fw-bold">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        
                                        <form action="{{ route('hewan.destroy', $data->id) }}" method="POST" class="w-50">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger w-100 btn-sm rounded-pill fw-bold" onclick="return confirm('Hapus?')">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="text-center mt-2">
                                        <small class="text-muted fst-italic">
                                            <i class="bi bi-person-circle"></i> Diposting oleh {{ optional($data->user)->name ?? 'Admin' }}
                                        </small>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center my-5">
            {{ $hewans->links() }}
        </div>

    </div> 

    <footer class="text-center text-lg-start pt-5 pb-4">
        <div class="container text-center text-md-start">
            <div class="row text-center text-md-start">
                <div class="col-md-6 col-lg-6 col-xl-6 mx-auto mb-4">
                    <h5 class="text-uppercase fw-bold mb-4 text-pink">
                        <i class="bi bi-paw-fill me-2"></i>AnabulKita
                    </h5>
                    <p>
                        Platform untuk mempertemukan anabul lucu dengan pemilik baru yang penyayang. Mari wujudkan dunia yang lebih ramah bagi hewan.
                    </p>
                </div>

                <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
                    <h6 class="text-uppercase fw-bold mb-4">Menu</h6>
                    <p><a href="#!" class="text-reset text-decoration-none">Beranda</a></p>
                    <p><a href="#!" class="text-reset text-decoration-none">Tentang Kami</a></p>
                    <p><a href="#!" class="text-reset text-decoration-none">Kebijakan</a></p>
                </div>

                <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                    <h6 class="text-uppercase fw-bold mb-4">Kontak</h6>
                    <p><i class="bi bi-instagram me-3"></i> @anabulkita_id</p>
                    <p><i class="bi bi-envelope me-3"></i> mynameisthevano@anabulkita.com</p>
                </div>
            </div>
        </div>
        <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
            © 2026 Copyright: <a class="text-pink fw-bold text-decoration-none" href="#">AnabulKita.com</a>
        </div>
    </footer>

    @foreach($hewans as $data)
        @php
            $hp = $data->no_hp ?? '628000000000';
            if(substr($hp, 0, 1) == '0'){ $hp = '62'.substr($hp, 1); }
            $pesan = "Halo, saya tertarik mengadopsi " . $data->nama;
        @endphp
        <div class="modal fade" id="detailModal{{ $data->id }}" tabindex="-1" aria-hidden="true" style="z-index: 9999;">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content shadow-lg">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold text-pink">
                            <i class="bi bi-info-circle-fill me-2"></i>Detail Anabul
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <img src="{{ asset('storage/foto-hewan/' . $data->foto) }}" class="img-fluid rounded-4 shadow-sm w-100" style="object-fit: cover; max-height: 400px;">
                            </div>
                            <div class="col-md-6">
                                <h2 class="fw-bold text-dark">{{ $data->nama }}</h2>
                                
                                <div class="mb-3">
                                    @if($data->kelamin == 'Jantan')
                                        <span class="badge bg-primary rounded-pill me-1"><i class="bi bi-gender-male"></i> Jantan</span>
                                    @elseif($data->kelamin == 'Betina')
                                        <span class="badge bg-danger rounded-pill me-1"><i class="bi bi-gender-female"></i> Betina</span>
                                    @endif
                                    <span class="badge bg-secondary rounded-pill me-1">{{ $data->jenis }}</span>
                                    <span class="badge bg-info text-dark rounded-pill">{{ $data->umur }} Bulan</span>
                                </div>

                                <div class="p-3 bg-light rounded-4 mb-3">
                                    <h6 class="fw-bold text-muted mb-2">Status Kesehatan:</h6>
                                    <ul class="list-unstyled mb-0 small">
                                        <li class="mb-1">
                                            <i class="bi {{ $data->vaksin == 'Sudah' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }}"></i>
                                            Vaksin: <strong>{{ $data->vaksin }}</strong>
                                        </li>
                                        <li>
                                            <i class="bi {{ $data->steril == 'Sudah' ? 'bi-check-circle-fill text-success' : 'bi-x-circle-fill text-danger' }}"></i>
                                            Steril: <strong>{{ $data->steril }}</strong>
                                        </li>
                                    </ul>
                                </div>

                                <h6 class="fw-bold text-muted">Tentang {{ $data->nama }}:</h6>
                                <p class="text-muted" style="white-space: pre-line;">{{ $data->deskripsi }}</p>

                                <a href="https://wa.me/{{ $hp }}?text={{ urlencode($pesan) }}" target="_blank" class="btn btn-success fw-bold rounded-pill w-100 mt-3 shadow-sm">
                                    <i class="bi bi-whatsapp me-2"></i> Hubungi Pemilik Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ once: true, duration: 800 });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AutoCare - Sistem Manajemen Bengkel Modern</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --dark-bg: #0f172a;
            --card-bg: #ffffff;
        }

        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc; 
            overflow-x: hidden;
        }
        
        /* Navbar Styles */
        .navbar-landing { 
            position: fixed; 
            top: 0; left: 0; right: 0; 
            z-index: 1030; 
            padding: 1.5rem 0;
            transition: all 0.4s ease;
            background-color: transparent;
        }
        .navbar-landing.scrolled {
            background-color: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .navbar-landing .navbar-brand { color: #fff; font-weight: 800; font-size: 1.5rem; letter-spacing: -0.5px; display: flex; align-items: center; gap: 0.5rem; transition: all 0.3s; }
        .navbar-landing .nav-link { color: rgba(255,255,255,0.85); font-weight: 500; padding: 0.5rem 1rem; transition: color 0.2s; }
        .navbar-landing .nav-link:hover { color: #fff; }
        
        /* Hero Section */
        .hero { 
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%); 
            color: #fff; padding: 12rem 0 8rem; min-height: 100vh; display: flex; align-items: center; position: relative; overflow: hidden; 
        }
        .hero::after { 
            content: ''; position: absolute; right: -10%; top: -10%; width: 50%; height: 120%; 
            background: radial-gradient(circle, rgba(59,130,246,0.15) 0%, rgba(0,0,0,0) 70%); z-index: 0; pointer-events: none; 
        }
        .hero .container { position: relative; z-index: 1; }
        .hero-title { font-size: 4rem; font-weight: 900; line-height: 1.1; margin-bottom: 1.5rem; letter-spacing: -1.5px; }
        .hero-subtitle { font-size: 1.25rem; font-weight: 300; opacity: 0.85; margin-bottom: 2.5rem; line-height: 1.6; max-width: 90%; }
        
        /* Buttons */
        .btn-hero { padding: 1rem 2rem; font-weight: 600; border-radius: 50px; font-size: 1rem; transition: all 0.3s; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary-custom { background-color: var(--primary-color); color: #fff; border: none; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3); }
        .btn-primary-custom:hover { background-color: var(--primary-hover); transform: translateY(-3px); color: #fff; box-shadow: 0 15px 25px rgba(37, 99, 235, 0.4); }
        .btn-outline-custom { background-color: rgba(255,255,255,0.1); color: #fff; border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(10px); }
        .btn-outline-custom:hover { background-color: rgba(255,255,255,0.2); color: #fff; border-color: rgba(255,255,255,0.4); transform: translateY(-3px); }

        /* Feature Cards (Hero) */
        .feature-card { 
            background: rgba(255,255,255,0.05); border-radius: 24px; padding: 2rem; 
            border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(10px); height: 100%; transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); 
        }
        .feature-card:hover { background: rgba(255,255,255,0.1); transform: translateY(-10px); border-color: rgba(255,255,255,0.3); }
        .feature-icon { font-size: 2.5rem; color: #60a5fa; margin-bottom: 1.25rem; }

        /* Sections */
        .section-padding { padding: 6rem 0; }
        .section-title { font-weight: 800; color: var(--dark-bg); letter-spacing: -1px; margin-bottom: 1rem; }
        .section-subtitle { color: #64748b; font-size: 1.1rem; margin-bottom: 4rem; }

        /* Step Cards */
        .step-card {
            background: #fff; border-radius: 24px; padding: 3rem 2rem; text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.04); transition: transform 0.3s; position: relative; height: 100%;
        }
        .step-card:hover { transform: translateY(-10px); }
        .step-number {
            width: 60px; height: 60px; background: var(--primary-color); color: white; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 800;
            margin: 0 auto 1.5rem; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
            border-radius: 30px; padding: 5rem 3rem; color: white; text-align: center; position: relative; overflow: hidden;
        }
        .cta-section::before {
            content: "\F288"; font-family: "bootstrap-icons"; position: absolute; right: -5%; top: -20%;
            font-size: 20rem; color: rgba(255,255,255,0.1); line-height: 1; transform: rotate(-15deg);
        }

        /* Footer */
        .footer-landing { background-color: #0f172a; color: rgba(255,255,255,0.6); padding: 3rem 0; font-size: 0.9rem; border-top: 1px solid rgba(255,255,255,0.05); }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-landing" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <div class="bg-primary text-white rounded d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-car-front-fill fs-5"></i>
                </div>
                AutoCare
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white fs-1"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3"><a class="nav-link" href="#layanan">Layanan</a></li>
                    <li class="nav-item me-4"><a class="nav-link" href="#cara-kerja">Cara Kerja</a></li>

                    @if(Auth::guard('web')->check())
                        <li class="nav-item">
                            <a class="btn btn-primary-custom px-4 py-2 rounded-pill small fw-semibold" href="{{ route('user.dashboard') }}">
                                <i class="bi bi-grid-1x2-fill me-1"></i> Dashboard Saya
                            </a>
                        </li>
                    @endif


                    @if(!Auth::guard('web')->check() && !Auth::guard('admin')->check())
                        <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('login') }}">Masuk</a></li>
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('register') }}" class="btn btn-primary-custom px-4 py-2 rounded-pill small fw-semibold">
                                Daftar Gratis
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0 pe-lg-5" data-aos="fade-right" data-aos-duration="1000">
                    <div class="badge bg-primary bg-opacity-25 text-info rounded-pill px-3 py-2 mb-4 fw-medium border border-primary border-opacity-25">
                        <i class="bi bi-stars me-1"></i> Sistem Manajemen Bengkel #1
                    </div>
                    <h1 class="hero-title">Rawat Kendaraan Anda Lebih Cerdas & Transparan</h1>
                    <p class="hero-subtitle">Tinggalkan cara lama. Pantau riwayat servis, cek estimasi biaya, dan buat jadwal tanpa harus antre lama bersama AutoCare.</p>
                    
                    <div class="d-flex gap-3 flex-wrap">
                        @if(Auth::guard('web')->check())
                            <a href="{{ route('user.dashboard') }}" class="btn btn-hero btn-primary-custom">
                                <i class="bi bi-calendar2-check"></i> Buat Booking Sekarang
                            </a>
                        @endif

                        @if(!Auth::guard('web')->check() && !Auth::guard('admin')->check())
                            <a href="{{ route('register') }}" class="btn btn-hero btn-primary-custom">
                                Mulai Sekarang <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                            <a href="#cara-kerja" class="btn btn-hero btn-outline-custom">
                                Pelajari Lebih Lanjut
                            </a>
                        @endif
                    </div>
                </div>
                
                <div class="col-lg-6">
                    <div class="row g-4">
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="200" data-aos-duration="1000">
                            <div class="feature-card">
                                <i class="bi bi-clock-history feature-icon"></i>
                                <h5 class="fw-bold text-white mb-2">Riwayat Terpusat</h5>
                                <p class="mb-0 small text-white-50">Semua catatan perbaikan tersimpan rapi selamanya di satu akun.</p>
                            </div>
                        </div>
                        <div class="col-sm-6" style="margin-top: 2rem;" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
                            <div class="feature-card">
                                <i class="bi bi-receipt-cutoff feature-icon"></i>
                                <h5 class="fw-bold text-white mb-2">Invoice Digital</h5>
                                <p class="mb-0 small text-white-50">Akses dan cetak nota servis kendaraan Anda langsung dari genggaman.</p>
                            </div>
                        </div>
                        <div class="col-sm-6" style="margin-top: -2rem;" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
                            <div class="feature-card">
                                <i class="bi bi-shield-check feature-icon text-success"></i>
                                <h5 class="fw-bold text-white mb-2">Harga Transparan</h5>
                                <p class="mb-0 small text-white-50">Biaya layanan dan suku cadang tercatat resmi tanpa biaya tersembunyi.</p>
                            </div>
                        </div>
                        <div class="col-sm-6" data-aos="fade-up" data-aos-delay="800" data-aos-duration="1000">
                            <div class="feature-card">
                                <i class="bi bi-car-front feature-icon text-warning"></i>
                                <h5 class="fw-bold text-white mb-2">Multi Kendaraan</h5>
                                <p class="mb-0 small text-white-50">Daftarkan banyak mobil atau motor cukup dalam satu akun pelanggan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="layanan" class="section-padding bg-white">
        <div class="container text-center">
            <h2 class="section-title" data-aos="fade-up">Layanan Bengkel Kami</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Solusi lengkap untuk menjaga performa kendaraan kesayangan Anda.</p>
            
            <div class="row g-4 mt-2">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="p-4 border rounded-4 bg-light h-100 hover-card transition-all">
                        <div class="text-primary mb-3"><i class="bi bi-droplet-fill" style="font-size: 3rem;"></i></div>
                        <h5 class="fw-bold text-dark">Ganti Oli & Filter</h5>
                        <p class="text-muted small mb-0">Perawatan rutin dengan oli berkualitas tinggi untuk menjaga mesin tetap prima dan tidak cepat panas.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="p-4 border rounded-4 bg-light h-100 hover-card transition-all">
                        <div class="text-primary mb-3"><i class="bi bi-wrench-adjustable" style="font-size: 3rem;"></i></div>
                        <h5 class="fw-bold text-dark">Servis Ringan / Tune Up</h5>
                        <p class="text-muted small mb-0">Pemeriksaan dan pembersihan komponen vital agar tarikan kendaraan kembali responsif.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="400">
                    <div class="p-4 border rounded-4 bg-light h-100 hover-card transition-all">
                        <div class="text-primary mb-3"><i class="bi bi-tools" style="font-size: 3rem;"></i></div>
                        <h5 class="fw-bold text-dark">Turun Mesin (Overhaul)</h5>
                        <p class="text-muted small mb-0">Penanganan masalah berat pada area mesin oleh mekanik profesional kami yang berpengalaman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="cara-kerja" class="section-padding">
        <div class="container text-center">
            <h2 class="section-title" data-aos="fade-up">Bagaimana AutoCare Bekerja?</h2>
            <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Hanya butuh 3 langkah mudah untuk merawat kendaraan Anda.</p>

            <div class="row g-4 justify-content-center mt-3">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h5 class="fw-bold text-dark mb-3">Buat Akun & Daftarkan Kendaraan</h5>
                        <p class="text-muted small mb-0">Daftar gratis, lalu masukkan detail plat nomor, merek, dan tipe kendaraan Anda ke dalam sistem.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h5 class="fw-bold text-dark mb-3">Booking Tanggal Servis</h5>
                        <p class="text-muted small mb-0">Pilih kendaraan, tentukan tanggal kedatangan, dan pilih layanan yang Anda butuhkan tanpa harus menelepon.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h5 class="fw-bold text-dark mb-3">Datang & Pantau Riwayat</h5>
                        <p class="text-muted small mb-0">Bawa kendaraan ke bengkel sesuai jadwal. Setelah selesai, invoice dan riwayat akan otomatis tersimpan di HP Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding bg-white">
        <div class="container" data-aos="zoom-in" data-aos-duration="1000">
            <div class="cta-section shadow-lg">
                <div class="position-relative z-1">
                    <h2 class="fw-black mb-3" style="font-size: 2.5rem; letter-spacing: -1px;">Siap Memberikan Perawatan Terbaik?</h2>
                    <p class="mb-4 lead opacity-75">Bergabunglah dengan pelanggan lainnya dan nikmati kemudahan manajemen servis kendaraan berbasis digital.</p>
                    
                    @if(!Auth::guard('web')->check())
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow">
                            Buat Akun Gratis Sekarang
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary shadow">
                            Ke Dashboard Saya
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-landing">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                        <i class="bi bi-car-front-fill text-primary fs-4"></i>
                        <h5 class="text-white fw-bold mb-0">AutoCare</h5>
                    </div>
                    <p class="mb-0">Sistem Manajemen Bengkel Modern.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">&copy; {{ date('Y') }} AutoCare Developer. Hak Cipta Dilindungi.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Inisialisasi Animasi AOS
        AOS.init({
            once: true, // Animasi hanya berjalan sekali saat scroll ke bawah
            offset: 50, // Muncul sedikit lebih cepat
        });

        // Script untuk mengubah warna Navbar saat di-scroll
        document.addEventListener("DOMContentLoaded", function() {
            const navbar = document.getElementById("mainNav");
            
            window.addEventListener("scroll", function() {
                if (window.scrollY > 50) {
                    navbar.classList.add("scrolled");
                } else {
                    navbar.classList.remove("scrolled");
                }
            });
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Pelanggan - AutoCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Latar belakang terang dan ramah khas aplikasi konsumen */
            background: linear-gradient(135deg, #eff6ff 0%, #e0e7ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1.5rem;
        }
        .user-card {
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(37, 99, 235, 0.08);
            border: 1px solid rgba(255,255,255,0.5);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            position: relative;
        }
        /* Aksen garis biru di atas card */
        .user-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
        }
        .card-inner {
            padding: 3rem 2.5rem;
        }
        .brand-icon {
            width: 64px;
            height: 64px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.1);
        }
        .card-header-text {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .card-header-text h3 {
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }
        .card-header-text p {
            color: #64748b;
            font-size: 0.95rem;
            margin: 0;
        }
        .form-label {
            font-weight: 600;
            color: #475569;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .input-group-text {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-right: none;
            border-radius: 14px 0 0 14px;
            color: #94a3b8;
            padding-left: 1.25rem;
        }
        .form-control {
            border-radius: 0 14px 14px 0;
            padding: 0.875rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-left: none;
            font-size: 0.95rem;
            font-weight: 500;
            color: #1e293b;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #3b82f6;
        }
        .form-control:focus + .input-group-text,
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #3b82f6;
            color: #3b82f6;
        }
        .btn-user {
            background: #2563eb;
            border: none;
            border-radius: 14px;
            padding: 1rem;
            font-weight: 600;
            width: 100%;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }
        .btn-user:hover {
            background: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
            color: #fff;
        }
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 2rem 0;
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e2e8f0;
        }
        .divider::before { margin-right: 1rem; }
        .divider::after { margin-left: 1rem; }
        
        .auth-footer {
            text-align: center;
            font-size: 0.95rem;
            color: #64748b;
        }
        .auth-footer a.main-link {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .auth-footer a.main-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }
        .admin-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 1.5rem;
            padding: 0.5rem 1rem;
            background: #f1f5f9;
            color: #64748b;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }
        .admin-link:hover {
            background: #e2e8f0;
            color: #0f172a;
        }
    </style>
</head>
<body>
    <div class="user-card">
        <div class="card-inner">
            <div class="brand-icon">
                <i class="bi bi-car-front-fill"></i>
            </div>
            <div class="card-header-text">
                <h3>Selamat Datang!</h3>
                <p>Masuk untuk mengecek riwayat servis Anda</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 border-0 rounded-3" style="background: #fef2f2; color: #991b1b;">
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label mb-0">Password</label>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-user mt-2">
                    Masuk <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>
            </form>

            <div class="divider">Belum punya akun?</div>

            <div class="auth-footer">
                <a href="{{ route('register') }}" class="main-link">Daftar Akun Baru</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
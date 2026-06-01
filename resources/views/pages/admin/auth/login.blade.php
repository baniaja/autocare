<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin - AutoCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #0f172a; /* Warna latar belakang gelap khas admin */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1.5rem;
        }
        .admin-card {
            background: #1e293b;
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border: 1px solid #334155;
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }
        .card-inner {
            padding: 3rem 2.5rem;
        }
        .brand-icon {
            width: 64px;
            height: 64px;
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1.5rem;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }
        .card-header-text {
            text-align: center;
            margin-bottom: 2.5rem;
        }
        .card-header-text h3 {
            font-weight: 800;
            color: #f8fafc;
            letter-spacing: -0.5px;
            margin-bottom: 0.5rem;
        }
        .card-header-text p {
            color: #94a3b8;
            font-size: 0.95rem;
            margin: 0;
        }
        .form-label {
            font-weight: 600;
            color: #cbd5e1;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }
        .input-group-text {
            background: #0f172a;
            border: 1px solid #334155;
            border-right: none;
            border-radius: 12px 0 0 12px;
            color: #64748b;
            padding-left: 1.25rem;
        }
        .form-control {
            background: #0f172a;
            border-radius: 0 12px 12px 0;
            padding: 0.875rem 1rem;
            border: 1px solid #334155;
            border-left: none;
            font-size: 0.95rem;
            color: #f8fafc;
        }
        .form-control:focus {
            background: #0f172a;
            box-shadow: none;
            border-color: #3b82f6;
            color: #f8fafc;
        }
        .form-control::placeholder {
            color: #475569;
        }
        .form-control:focus + .input-group-text,
        .input-group:focus-within .input-group-text,
        .input-group:focus-within .form-control {
            border-color: #3b82f6;
            color: #3b82f6;
        }
        .btn-admin {
            background: #3b82f6;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            font-weight: 600;
            width: 100%;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .btn-admin:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.4);
        }
        .auth-footer {
            text-align: center;
            margin-top: 2rem;
        }
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: #94a3b8;
            font-size: 0.85rem;
            text-decoration: none;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: #f8fafc;
        }
    </style>
</head>
<body>
    <div class="admin-card">
        <div class="card-inner">
            <div class="brand-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>
            <div class="card-header-text">
                <h3>Admin Panel</h3>
                <p>Silakan masuk ke sistem AutoCare</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger py-2 border-0 rounded-3" style="background: rgba(239, 68, 68, 0.1); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.2);">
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
                    <label for="email" class="form-label">Email Admin</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="admin@autocare.com" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label mb-0">Password</label>
                    <div class="input-group mt-2">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-admin mt-2">
                    Masuk <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>
            </form>

            <div class="auth-footer">
                <a href="{{ route('welcome') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i> Kembali ke Halaman Utama
                </a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
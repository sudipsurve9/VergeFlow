<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Login — {{ config('app.name', 'VergeFlow') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, system-ui, sans-serif;
            display: grid;
            grid-template-columns: 1fr 480px;
            background: #f6f3fb;
        }
        .brand-pane {
            background: linear-gradient(160deg, #1e1b4b 0%, #5b21b6 55%, #7c3aed 100%);
            color: #fff;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-mark {
            width: 48px; height: 48px; border-radius: 12px;
            display: grid; place-items: center;
            background: rgba(255,255,255,.15);
            font-size: 1.2rem;
        }
        .brand-pane h1 { font-size: 2.4rem; letter-spacing: -.03em; margin: 1.5rem 0 .75rem; }
        .brand-pane p { max-width: 420px; color: rgba(255,255,255,.78); }
        .login-pane { display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .login-card { width: 100%; max-width: 380px; }
        .login-card h2 { font-weight: 700; letter-spacing: -.02em; }
        .form-control, .input-group-text { min-height: 46px; border-radius: 10px; border-color: #e6e8ef; }
        .input-group-text { border-right: 0; background: #fff; border-radius: 10px 0 0 10px; color: #7c3aed; }
        .input-group .form-control { border-left: 0; border-radius: 0 10px 10px 0; }
        .btn-login { background: #7c3aed; border: 0; border-radius: 10px; font-weight: 600; min-height: 46px; color: #fff; }
        .btn-login:hover { background: #6d28d9; color: #fff; }
        a { color: #7c3aed; }
        .back-link { color: rgba(255,255,255,.85); text-decoration: none; font-weight: 600; }
        .lock-note { font-size: .8rem; color: #64748b; }
        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .brand-pane { min-height: 220px; padding: 1.5rem; }
        }
    </style>
</head>
<body>
    <div class="brand-pane">
        <div>
            <a href="{{ route('home') }}" class="back-link"><i class="fas fa-arrow-left me-2"></i>Back to site</a>
            <div class="brand-mark mt-4"><i class="fas fa-crown"></i></div>
            <h1>Super admin</h1>
            <p>Platform control for clients, users, templates, and databases across every store.</p>
        </div>
        <small>Restricted platform access</small>
    </div>
    <div class="login-pane">
        <div class="login-card">
            <h2 class="mb-1">Sign in</h2>
            <p class="text-muted mb-4">Super administrator credentials only.</p>

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('super_admin.login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="superadmin@vergeflow.com">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" required>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                    <label class="form-check-label" for="remember">Remember this session</label>
                </div>
                <button type="submit" class="btn btn-login w-100">Access super admin</button>
            </form>
            <div class="text-center mt-3">
                <a href="{{ route('password.request') }}" class="text-muted text-decoration-none">Forgot password?</a>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="text-muted mb-2">Need store access?</p>
                <a href="{{ route('admin.login') }}" class="btn btn-outline-secondary btn-sm">Store admin login</a>
            </div>
            <p class="lock-note text-center mt-3">This portal is restricted to super administrators.</p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

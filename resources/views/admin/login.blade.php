<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin - Patisserie d'Artiste</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
    <div class="login-page">
        <div class="login-card">
            <div class="login-icon"><i data-lucide="lock" style="width:40px;height:40px;color:var(--color-primary);"></i></div>

            <h2>Admin Login</h2>
            <span class="text-muted" style="font-size:0.9rem;">Masuk ke dashboard admin</span>

            @if($errors->any())
                <div class="alert alert-danger" style="text-align:left;">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@patisserie.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <div class="form-group" style="display:flex;align-items:center;gap:8px;">
                    <input type="checkbox" name="remember" id="remember" style="accent-color:var(--color-primary);">
                    <label for="remember" style="margin:0;font-size:0.85rem;font-weight:400;">Ingat saya</label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Masuk</button>
            </form>

            <div style="margin-top:24px;font-size:0.82rem;color:var(--color-text-muted);">
                <a href="{{ route('home') }}" style="color:var(--color-primary);"><i data-lucide="arrow-left" style="width:12px;height:12px;display:inline-block;vertical-align:middle;margin-right:4px;"></i> Kembali ke website</a>
            </div>
        </div>
    </div>
    <script>lucide.createIcons();</script>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Relux Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1A1A2E 0%, #16213E 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 24px; padding: 48px; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,.3); }
        .logo-box { width: 64px; height: 64px; border-radius: 16px; background: linear-gradient(135deg, #FFD700, #E5A100); display: flex; align-items: center; justify-content: center; margin: 0 auto 24px; }
        .logo-box i { font-size: 32px; color: #fff; }
        .brand-name { font-size: 28px; font-weight: 800; color: #E5A100; font-style: italic; text-align: center; }
        .brand-sub { text-align: center; color: #868E96; font-size: 14px; margin-bottom: 32px; }
        .form-control { border-radius: 12px; padding: 12px 16px; border: 1.5px solid #E9ECEF; font-size: 15px; }
        .form-control:focus { border-color: #E5A100; box-shadow: 0 0 0 3px rgba(229,161,0,.15); }
        .form-label { font-weight: 600; font-size: 13px; color: #495057; }
        .btn-gold { background: linear-gradient(135deg, #FFD700, #E5A100); color: #fff; border: none; border-radius: 12px; padding: 14px; font-size: 16px; font-weight: 700; width: 100%; }
        .btn-gold:hover { background: linear-gradient(135deg, #E5A100, #CC8800); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 15px rgba(229,161,0,.4); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="logo-box"><i class="bi bi-bag-fill"></i></div>
        <div class="brand-name">Relux</div>
        <div class="brand-sub">Panneau d'administration</div>

        @if($errors->any())
            <div class="alert alert-danger" style="border-radius:12px;border:none;font-size:14px;">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@relux.com" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Mot de passe</label>
                <input type="password" name="password" class="form-control" placeholder="Votre mot de passe" required>
            </div>
            <button type="submit" class="btn btn-gold">Se connecter</button>
        </form>
    </div>
</body>
</html>

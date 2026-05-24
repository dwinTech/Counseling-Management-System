<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Counseling Management System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 50%, #40916c 100%);
            display: flex; align-items: center; justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-card {
            background: #fff; border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.25);
            width: 100%; max-width: 420px; padding: 2.5rem 2rem;
        }
        .logo-circle {
            width: 72px; height: 72px; border-radius: 50%;
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.8rem; color: #fff; margin: 0 auto 1.2rem;
        }
        h4 { font-weight: 700; color: #1b4332; }
        .subtitle { color: #888; font-size: .9rem; }
        .form-label { font-weight: 600; font-size: .85rem; color: #444; }
        .form-control {
            border-radius: 10px; border: 1.5px solid #e0e0e0;
            padding: .65rem 1rem; font-size: .9rem;
        }
        .form-control:focus { border-color: #52b788; box-shadow: 0 0 0 3px rgba(82,183,136,.15); }
        .input-group-text { border-radius: 0 10px 10px 0; border: 1.5px solid #e0e0e0; border-left: none; background: #f8f8f8; }
        .btn-login {
            background: linear-gradient(135deg, #2d6a4f, #52b788);
            color: #fff; border: none; border-radius: 10px;
            padding: .7rem; font-weight: 600; font-size: 1rem;
            width: 100%; transition: opacity .2s;
        }
        .btn-login:hover { opacity: .9; color: #fff; }
        .default-creds {
            background: #f0f9f4; border: 1px dashed #52b788;
            border-radius: 10px; padding: .8rem; font-size: .8rem; color: #2d6a4f;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-3">
        <div class="logo-circle">
            <i class="fa-solid fa-hand-holding-heart"></i>
        </div>
        <h4>Counseling Management</h4>
        <p class="subtitle mb-0">Sign in to your account</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger py-2 small">
            <i class="fa-solid fa-circle-exclamation me-1"></i>
            {{ $errors->first() }}
        </div>
    @endif

  <form method="POST" action="{{ route('login') }}" class="mt-3">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   placeholder="admin@counseling.com" value="{{ old('email', 'admin@counseling.com') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="passwordInput"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••" value="password" required style="border-right:none;border-radius:10px 0 0 10px;">
                <button class="input-group-text" type="button" onclick="togglePw()" style="cursor:pointer;">
                    <i class="fa fa-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn-login">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
        </button>
    </form>



    <div class="default-creds mt-3">
        <i class="fa-solid fa-circle-info me-1"></i>
        <strong>Default credentials:</strong><br>
        Email: admin@counseling.com &nbsp;|&nbsp; Password: password
    </div>
</div>
<script>
function togglePw() {
    const i = document.getElementById('passwordInput');
    const e = document.getElementById('eyeIcon');
    if (i.type === 'password') { i.type = 'text'; e.className = 'fa fa-eye-slash'; }
    else { i.type = 'password'; e.className = 'fa fa-eye'; }
}
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - KADIN Bengkalis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f2f2f2; }
        .login-box {
            width: 400px;
            margin: 80px auto;
            padding: 40px;
            background: #fff;
            border-radius: 10px;
        }
        .btn-login {
            background: #001f62;
            color: white;
        }
        .btn-login:hover {
            opacity: .9;
        }
    </style>
</head>
<body>

<div class="text-center mt-5">
    <img src="{{ asset('assets/images/logo.png') }}" width="180" alt="Logo KADIN">
    <h3 class="mt-3">KADIN BENGKALIS</h3>
    <small>Kabupaten Bengkalis</small>
</div>

<div class="login-box shadow">
   <form method="POST" action="{{ route('login.process') }}">
    @csrf

    <label>Email / Username</label>
    <input type="text" name="email" class="form-control mb-3" placeholder="admin@kadinbengkalis.id" required>

    <label>Password</label>
    <input type="password" name="password" class="form-control mb-3" placeholder="password123" required>

    <button type="submit" class="btn btn-login w-100">Masuk</button>
</form>

@if(session('error'))
    <div class="alert alert-danger mt-3">
        {{ session('error') }}
    </div>
@endif
</div>

<p class="text-center mt-3">© 2026 Kadin Kabupaten Bengkalis</p>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - KADIN Bengkalis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Selamat datang, {{ $user->name }}!</h1>
        <p>Email Anda: {{ $user->email }}</p>
    </div>
</body>
</html>

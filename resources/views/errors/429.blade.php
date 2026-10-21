<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terlalu Banyak Percobaan — SIMONEV</title>
    <link href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="d-grid" style="min-height:100vh;place-items:center">
    <div class="text-center p-4">
        <div style="font-size:5.5rem;font-weight:800;color:var(--navy-700);line-height:1">429</div>
        <h3 class="fw-bold mt-2" style="color:var(--navy-800)">Terlalu Banyak Percobaan</h3>
        <p class="text-muted">{{ $exception->getMessage() ?: 'Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.' }}</p>
        <a href="{{ url('/dashboard') }}" class="btn btn-primary"><i class="bi bi-house-door me-1"></i> Kembali ke Dashboard</a>
    </div>
</body>
</html>

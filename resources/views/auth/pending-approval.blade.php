<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan - {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-md-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <i class="bi bi-hourglass-split text-warning" style="font-size: 80px;"></i>
                        </div>
                        <h3 class="fw-bold mb-3">Registrasi Berhasil!</h3>
                        <p class="text-muted mb-4">
                            Akun Anda sedang menunggu persetujuan dari Administrator.<br>
                            Anda akan dapat login setelah akun Anda disetujui dan role ditentukan.
                        </p>
                        
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            <strong>Catatan:</strong> Proses approval biasanya memakan waktu 1-2 hari kerja.
                        </div>
                        
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-2"></i> Kembali ke Login
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h3 class="fw-bold text-center mb-4">Login Admin</h3>
                        
                        @if($errors->any())
                            <div class="alert alert-danger py-2 small">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" placeholder="admin" required autofocus>
                            </div>
							
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Masuk ke Sistem</button>
							<div class="text-center mt-3">
							<span>Belum punya akun? </span><a href="{{ route('register') }}" class="small">Daftar di sini</a>
							</div>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted mt-3 small">&copy; 2026 Tugas UAS Saprila Wijaya</p>
            </div>
        </div>
    </div>
</body>
</html>
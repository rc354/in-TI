<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - In-TI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>body { background: linear-gradient(135deg, #1f2937, #2563eb); min-height: 100vh; }</style>
</head>
<body class="d-flex align-items-center">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <div class="text-center mb-4">
                        <i class="bi bi-hdd-network fs-1 text-primary"></i>
                        <h3 class="mt-2 mb-0 fw-bold">In-TI</h3>
                        <div class="fw-semibold">SIM Inventaris TI Kampus</div>
                        <small class="text-muted">Silakan login untuk melanjutkan</small>
                    </div>
                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="passwordInput">Password</label>
                            <input type="password" name="password" id="passwordInput" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="showPassword">
                            <label class="form-check-label" for="showPassword">Tampilkan password</label>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Login</button>
                    </form>
                    <hr>
                    <div class="small text-muted">
                        <div><strong>Demo Admin:</strong> admin@kampus.test / admin123</div>
                        <div><strong>Demo User:</strong> user@kampus.test / user123</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.getElementById('showPassword')?.addEventListener('change', function () {
    const input = document.getElementById('passwordInput');
    if (input) input.type = this.checked ? 'text' : 'password';
});
</script>
</body>
</html>

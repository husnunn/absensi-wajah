<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Presensi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; padding: 2rem; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); background: white; }
        .btn-toggle-password { border: 1px solid #dee2e6; border-left: none; background: transparent; color: #6c757d; }
        .btn-toggle-password:hover { color: #0d6efd; background: #f8f9fa; }
    </style>
</head>
<body>

    <div class="login-card">
        <h3 class="text-center mb-4">Login Admin<br><small class="text-muted fs-6">SMP DU 5 Jombang</small></h3>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger text-center py-2">
                <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= esc(rtrim((string) current_url(), '/') . '/process') ?>" method="post">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="input-password" class="form-control border-end-0" placeholder="Masukkan password" required>
                    <button class="btn btn-toggle-password px-3" type="button" id="btn-show-pass" tabindex="-1">
                        <i class="fas fa-eye" id="icon-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" name="remember" id="rememberMe" value="1">
                <label class="form-check-label text-muted user-select-none" style="cursor: pointer;" for="rememberMe">
                    Ingat Saya (Biarkan tetap login)
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100 fw-bold">LOGIN</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#btn-show-pass').click(function() {
                let passwordInput = $('#input-password');
                let iconEye = $('#icon-eye');
               
                if (passwordInput.attr('type') === 'password') {
                    passwordInput.attr('type', 'text');
                    iconEye.removeClass('fa-eye').addClass('fa-eye-slash text-primary');
                } else {
                    passwordInput.attr('type', 'password');
                    iconEye.removeClass('fa-eye-slash text-primary').addClass('fa-eye');
                }
            });
        });
    </script>
</body>
</html>
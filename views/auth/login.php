<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Arterion ERP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            background-color: #1e1e1e;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 30px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }
        .form-control {
            background-color: #2c2c2c;
            border: 1px solid #444;
            color: #fff;
        }
        .form-control:focus {
            background-color: #2c2c2c;
            color: #fff;
            border-color: #3f51b5;
            box-shadow: none;
        }
        .btn-primary {
            background-color: #3f51b5;
            border: none;
        }
        .btn-primary:hover {
            background-color: #303f9f;
        }
        .invalid-feedback {
            color: #ff5252;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 class="text-center mb-4">Arterion ERP</h2>
        <p class="text-center text-muted">Lütfen giriş yapın</p>

        <form action="<?php echo URLROOT; ?>/auth/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Email Adresi</label>
                <input type="email" name="email" class="form-control <?php echo (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['email']; ?>">
                <span class="invalid-feedback"><?php echo $data['email_err']; ?></span>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Şifre</label>
                <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>">
                <span class="invalid-feedback"><?php echo $data['password_err']; ?></span>
            </div>
            <div class="d-grid gap-2 mt-4">
                <button type="submit" class="btn btn-primary">Giriş Yap</button>
            </div>
        </form>

        <div class="mt-3 text-center">
            <small class="text-muted">Multi-tenant Kurumsal Çözüm</small>
        </div>
    </div>
</body>
</html>

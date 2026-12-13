<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-container {
            max-width: 400px;
            margin: auto;
            margin-top: 100px;
            padding: 25px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .login-container h2 {
            margin-bottom: 20px;
        }
        
    </style>
</head>
<body>

    <div class="login-container">
        <div class="text-center mb-3">
  <img src="WhatsApp Image 2026-10-20 at 18.41.41.jpeg" alt="Logo" class="img-fluid" style="max-height: 80px;">
</div>
        <h2 class="text-center fw-bold"><i class="fas fa-user-lock me-2"></i>Login</h2>


       <form method="POST" action="proses_login.php">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                </div>
          <div class="mb-3">
    <label for="role" class="form-label">Login Sebagai</label>
    <select class="form-select" id="role" name="role" required>
        <option value="admin">Admin/Pengurus</option>
        <option value="anggota">Anggota</option>
    </select>
</div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe">
                <label class="form-check-label" for="rememberMe">Ingat Saya</label>
            </div>
            <div id="loginError" class="text-danger small mb-2"></div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-sign-in-alt me-1"></i> Masuk
            </button>
        </form>
        <p class="text-center mt-3 mb-1">
            <a href="#" class="link-primary text-decoration-none">Lupa Password?</a>
        </p>
        <p class="text-center">
            Belum punya akun? <a href="pendaftaran.php" class="link-primary text-decoration-none">Daftar Sekarang</a>
        </p>
        <hr>
        <div class="text-center">
            
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</body>


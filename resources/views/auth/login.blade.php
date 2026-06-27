<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Stok ATK BBWS Sumatera II</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #0a3a5c, #1a5d7a);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding: 20px;
        }
        .login-card {
            max-width: 1100px;
            width: 100%;
            margin: 0 auto;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .left-panel {
            background: #0a3a5c;
            padding: 40px 30px;
            color: white;
            height: 100%;
        }
        .right-panel {
            background: white;
            padding: 50px 40px;
        }
        /* LOGO STYLING */
        .logo-area {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo-area img {
            max-width: 160px;
            width: 100%;
            height: auto;
            border-radius: 15px;
            background: white;
            padding: 8px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        .instansi {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        .instansi strong {
            font-size: 14px;
            display: block;
            margin-bottom: 5px;
        }
        .info-item {
            margin-bottom: 18px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            font-size: 13px;
            line-height: 1.5;
            text-align: left;
        }
        .info-item i {
            color: #f9b81b;
            font-size: 16px;
            margin-top: 3px;
            min-width: 20px;
        }
        .btn-login {
            background: #f9b81b;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            color: #0a3a5c;
            width: 100%;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: #e8a800;
            color: #0a3a5c;
            transform: translateY(-2px);
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #f9b81b;
            box-shadow: 0 0 0 3px rgba(249,184,27,0.2);
            outline: none;
        }
        .badge-login {
            background: #f9b81b;
            color: #0a3a5c;
            display: inline-block;
            padding: 5px 18px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { padding: 30px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row login-card">
            <!-- SISI KIRI - LOGO & INFO INSTANSI -->
            <div class="col-md-6 left-panel">
                <!-- LOGO -->
                <div class="logo-area">
                    <img src="{{ asset('images/logo.jpg') }}" alt="Logo BBWS Sumatera II">
                </div>

                <div class="instansi">
                    <strong>KEMENTERIAN PEKERJAAN UMUM</strong>
                    Direktorat Jenderal Sumber Daya Air<br>
                    Balai Besar Wilayah Sungai Sumatera II Medan
                </div>

                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Jl. Jenderal Besar A.H. Nasution No.30, Pangkalan Masyhur, Kec. Medan Johor, Kota Medan, Sumatera Utara 20143</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span>Telepon/Fax: (061) 7861522</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span>Email: sisda.bwss2@gmail.com</span>
                </div>
                <div class="info-item">
                    <i class="fas fa-database"></i>
                    <span>Dikelola Oleh Satker OP 2<br>BBWS SUMATERA II MEDAN</span>
                </div>
            </div>

            <!-- SISI KANAN - FORM LOGIN -->
            <div class="col-md-6 right-panel">
                <div class="text-center">
                    <div class="badge-login">
                        <i class="fas fa-key"></i> AKSES SISTEM
                    </div>
                    <h3 style="color: #0a3a5c; font-weight: bold;">Login Petugas</h3>
                    <p class="text-muted mb-4">Masukkan username dan password Anda</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" id="passwordInput" name="password" class="form-control" placeholder="Masukkan password" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword" style="border-top-right-radius: 10px; border-bottom-right-radius: 10px;">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i> LOGIN
                    </button>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <small class="text-muted">
                        <i class="fas fa-shield-alt"></i> Sistem Manajemen Stok ATK<br>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('passwordInput');

            if (togglePassword && passwordInput) {
                togglePassword.addEventListener('click', function () {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    this.querySelector('i').classList.toggle('fa-eye');
                    this.querySelector('i').classList.toggle('fa-eye-slash');
                });
            }
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
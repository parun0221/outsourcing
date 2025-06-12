<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/yourfontawesomekit.js" crossorigin="anonymous"></script>
    <title>TALMAS: Talent Manajement System</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .reset-container {
            max-width: 900px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .reset-left {
            background-color: #7f22f8;
            color: white;
            padding: 40px;
            text-align: center;
        }
        .reset-left img {
            width: 200px;
        }
        .reset-right {
            padding: 40px;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-primary {
            border-radius: 8px;
            background-color: #7f22f8;
            border: none;
        }
        .btn-primary:hover {
            background-color: #6b1ecf;
        }
        .text-reset-password {
            font-weight: 600;
            color: #7f22f8 !important;
        }
        .button-back a {
            font-size: 14px;
        }
        .password-container {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            opacity: 0.5;
        }
        .toggle-password img {
            width: 20px;
        }
        @media (max-width: 576px) {
            .container {
                margin-top: 400px;
            }
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="container">
        <div class="row reset-container mx-auto">
            <!-- Bagian Kiri - Gambar -->
            <div class="col-md-6 reset-left d-flex flex-column justify-content-center align-items-center">
                <h3 class="mb-3 fw-bold">Atur Ulang Kata Sandi</h3>
                <p>Masukkan kata sandi baru untuk akun Anda.</p>
                <img src="/images/gambar1.png" alt="gambar" style="width: 440px; height: auto;">
            </div>

            <!-- Bagian Kanan - Form Reset Password -->
            <div class="col-md-6 reset-right">
                <h3 class="text-reset-password text-center mt-3 mb-1 fw-bold">Reset Password</h3>
                <p class="text-center mb-4" style="font-size: 0.8rem;">Silahkan masukkan kata sandi baru Anda.</p>
                
                <form action="#" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="">

                    <div class="mb-3">
                        <label class="form-label" style="font-size: 15px;">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 15px;">Password Baru</label>
                        <div class="password-container">
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="toggle-password" onclick="togglePassword('password', 'icon-password')">
                                <img src="/images/hide.png" id="icon-password" alt="Show Password">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" style="font-size: 15px;">Konfirmasi Password</label>
                        <div class="password-container">
                            <input type="password" class="form-control" id="confirm-password" name="password_confirmation" required>
                            <div class="toggle-password" onclick="togglePassword('confirm-password', 'icon-confirm-password')">
                                <img src="/images/hide.png" id="icon-confirm-password" alt="Show Password">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3 w-100">Reset Password</button>
                </form>

                <div class="button-back text-center my-3">
                    <a href="#" class="text-muted text-decoration-none">Kembali ke Login</a>
                </div>                
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            let input = document.getElementById(inputId);
            let icon = document.getElementById(iconId);

            if (input.type === "password") {
                input.type = "text";
                icon.src = "/images/show.png"; // Ubah ikon ke mata terbuka
            } else {
                input.type = "password";
                icon.src = "/images/hide.png"; // Ubah ikon ke mata tertutup
            }
        }
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/yourfontawesomekit.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <title>TALMAS: Talent Management System - Registrasi</title>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .register-container {
            max-width: 900px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        .register-right {
            padding: 40px;
        }
        .register-left {
            background-color: #7f22f8;
            color: white;
            padding: 40px;
            text-align: center;
        }
        .register-left img {
            width: 200px;
        }
        .text-register {
            font-weight: 600;
            color: #7f22f8;
        }
        .form-control {
            border-radius: 8px;
        }
        .button-register {
            background-color: #7f22f8;
            color: white;
            border: none;
            padding: 6px 15px;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 15px;
            width: 100%;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .button-register:hover {
            background-color: #6b1ecf;
        }
    </style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">
    <div class="container">
        <div class="row register-container mx-auto">
            <!-- Bagian Kiri - Gambar -->
            <div class="col-md-6 register-left d-flex flex-column justify-content-center align-items-center">
                <h3 class="mb-3 fw-bold">Capai Karir Masa Depanmu</h3>
                <p>Manajemen talent dan talent pool</p>
                <img src="/images/gambar1.png" alt="gambar" style="width: 440px; height: auto;">
            </div>
            <!-- Bagian Kanan - Form Registrasi -->
            <div class="col-md-6 register-right">
                <h3 class="text-register text-center mt-3 mb-1 fw-bold">Buat Akun</h3>
                <p class="text-center mb-4" style="font-size: 0.8rem;">Silakan daftar untuk membuat akun baru!</p>
                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control pe-5" id="password" name="password" required>
                            <div class="position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                <img src="/images/hide.png" alt="Show Password" id="icon" style="width: 20px; cursor: pointer; opacity: 0.5;" onclick="togglePassword('password', 'icon')">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="position-relative">
                            <input type="password" class="form-control pe-5" id="password_confirmation" name="password_confirmation" required>
                            <div class="position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">
                                <img src="/images/hide.png" alt="Show Password" id="icon_confirm" style="width: 20px; cursor: pointer; opacity: 0.5;" onclick="togglePassword('password_confirmation', 'icon_confirm')">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="button-register">Daftar</button>
                </form>
                <div class="text-center my-3">
                    <a href="/" class="text-muted text-decoration-none">Kembali Ke Login</a>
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
                icon.src = "/images/show.png";
            } else {
                input.type = "password";
                icon.src = "/images/hide.png";
            }
        }
    </script>
</body>
</html>

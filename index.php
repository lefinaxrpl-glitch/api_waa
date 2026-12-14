
<?php
require_once 'config/database.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - API WhatsApp Fonnte</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f6fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .register-card {
            width: 100%;
            max-width: 520px;
            background: white;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        .logo {
            width: 65px;
            height: 65px;
            background: #dcfce7;
            color: #15803d;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: auto;
        }

        .btn-register {
            background: #15803d;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #166534;
            color: white;
        }

        .form-control {
            padding: 11px;
            border-radius: 9px;
        }
    </style>
</head>

<body>

<div class="register-card">

    <div class="text-center mb-4">

        <div class="logo mb-3">WA</div>

        <h3 class="fw-bold">Buat Akun Baru</h3>

        <p class="text-muted">
            Silakan isi formulir registrasi berikut.
        </p>

    </div>

    <form action="api/register.php" method="POST">

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Lengkap</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                placeholder="Masukkan nama lengkap"
                maxlength="100"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="contoh@email.com"
                maxlength="100"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nomor WhatsApp</label>
            <input
                type="tel"
                name="no_hp"
                class="form-control"
                placeholder="081234567890"
                maxlength="20"
                required
            >
            <small class="text-muted">
                Gunakan nomor WhatsApp yang aktif.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Alamat</label>
            <textarea
                name="alamat"
                class="form-control"
                rows="3"
                placeholder="Masukkan alamat"
                required
            ></textarea>
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Minimal 8 karakter"
                minlength="8"
                required
            >
        </div>

        <button
            type="submit"
            class="btn btn-register w-100"
        >
            Register
        </button>

    </form>

    <p class="text-center text-muted mt-4 mb-0">
        Project API WhatsApp Gateway - Fonnte
    </p>

</div>

</body>
</html>

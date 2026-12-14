
<?php

require_once '../config/database.php';
require_once '../functions/fonnte.php';

// Normalisasi nomor WhatsApp
function formatNomor($nomor)
{
    $nomor = preg_replace('/[^0-9]/', '', $nomor);

    if (substr($nomor, 0, 1) === '0') {
        $nomor = '62' . substr($nomor, 1);
    } elseif (substr($nomor, 0, 2) !== '62') {
        $nomor = '62' . $nomor;
    }

    return $nomor;
}

// Hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Mengambil data
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_hp = formatNomor($_POST['no_hp'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$password = $_POST['password'] ?? '';

// Validasi
if (
    $nama === '' ||
    $email === '' ||
    $no_hp === '' ||
    $alamat === '' ||
    $password === ''
) {
    die('Semua data wajib diisi.');
}

if (
    strlen($nama) > 100 ||
    strlen($email) > 100 ||
    strlen($alamat) > 1000
) {
    die('Data terlalu panjang.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Format email tidak valid.');
}

if (strlen($password) < 8) {
    die('Password minimal 8 karakter.');
}

if (!preg_match('/^62[0-9]{8,13}$/', $no_hp)) {
    die('Nomor WhatsApp tidak valid.');
}

try {

    // Cek email
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE email = ?"
    );
    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        die('Email sudah terdaftar.');
    }

    // Cek nomor WhatsApp
    $stmt = $pdo->prepare(
        "SELECT id FROM users WHERE no_hp = ?"
    );
    $stmt->execute([$no_hp]);

    if ($stmt->fetch()) {
        die('Nomor WhatsApp sudah terdaftar.');
    }

    // Hash password
    $password_hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Simpan pengguna ke database
    $stmt = $pdo->prepare("
        INSERT INTO users
        (nama, email, no_hp, alamat, password)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $nama,
        $email,
        $no_hp,
        $alamat,
        $password_hash
    ]);

    // Pastikan data sudah tersimpan
    $user_id = $pdo->lastInsertId();

    // Membuat pesan WhatsApp dinamis
    $pesan = "🎉 REGISTRASI BERHASIL

Selamat! Kak {$nama}!

Akun Anda berhasil dibuat.

Nama: {$nama}
Email: {$email}
Nomor WhatsApp: {$no_hp}
Alamat: {$alamat}

Terima kasih telah melakukan registrasi.";

    // Mengirim WhatsApp setelah INSERT berhasil
    $hasilWA = kirimWhatsApp($no_hp, $pesan);

    // Menentukan status pengiriman
    $statusWA = $hasilWA['success']
        ? 'success'
        : 'failed';

    $responseWA = $hasilWA['response'];

    // Simpan log WhatsApp
    try {

        $stmtLog = $pdo->prepare("
            INSERT INTO log_whatsapp
            (user_id, no_tujuan, pesan, status, response)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmtLog->execute([
            $user_id,
            $no_hp,
            $pesan,
            $statusWA,
            $responseWA
        ]);

    } catch (PDOException $e) {

        error_log('Log WhatsApp: ' . $e->getMessage());

    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    die('Registrasi gagal. Silakan periksa kembali data Anda.');

}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Berhasil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm mx-auto" style="max-width: 520px;">

        <div class="card-body p-4 text-center">

            <h2 class="text-success fw-bold">
                Registrasi Berhasil!
            </h2>

            <p class="text-muted">
                Akun Anda berhasil disimpan ke database.
            </p>

            <hr>

            <div class="text-start">

                <p>
                    <strong>Nama:</strong>
                    <?= htmlspecialchars($nama) ?>
                </p>

                <p>
                    <strong>Email:</strong>
                    <?= htmlspecialchars($email) ?>
                </p>

                <p>
                    <strong>Nomor WhatsApp:</strong>
                    <?= htmlspecialchars($no_hp) ?>
                </p>

            </div>

            <hr>

            <h5>Notifikasi WhatsApp</h5>

            <?php if ($hasilWA['success']): ?>

                <div class="alert alert-success">
                    WhatsApp berhasil diproses oleh API Fonnte.
                </div>

            <?php else: ?>

                <div class="alert alert-warning">
                    Registrasi berhasil, tetapi pengiriman WhatsApp gagal.
                    Silakan periksa konfigurasi Fonnte.
                </div>

            <?php endif; ?>

            <a href="../index.php" class="btn btn-success w-100">
                Kembali ke Form Registrasi
            </a>

        </div>

    </div>

</div>

</body>
</html>
                
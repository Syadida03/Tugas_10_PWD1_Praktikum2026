<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../model/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: registerForm.php');
    exit;
}

$namaLengkap = trim($_POST['nama_lengkap'] ?? '');
$username    = trim($_POST['username'] ?? '');
$password    = $_POST['password'] ?? '';

if ($namaLengkap === '' || $username === '' || strlen($password) < 6) {
    $_SESSION['flash_error'] = 'Lengkapi semua field (password minimal 6 karakter).';
    header('Location: registerForm.php');
    exit;
}

$db   = new Database();
$conn = $db->getConnection();

$check = $conn->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
if (!$check) {
    $_SESSION['flash_error'] = 'Query gagal disiapkan: ' . $conn->error;
    header('Location: registerForm.php');
    exit;
}

$check->bind_param('s', $username);
$check->execute();
$checkResult = $check->get_result();

if ($checkResult && $checkResult->num_rows > 0) {
    $_SESSION['flash_error'] = 'Username sudah digunakan.';
    header('Location: registerForm.php');
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);
$role = 'petugas';

$insert = $conn->prepare('INSERT INTO users (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)');
if (!$insert) {
    $_SESSION['flash_error'] = 'Query insert gagal disiapkan: ' . $conn->error;
    header('Location: registerForm.php');
    exit;
}

$insert->bind_param('ssss', $username, $passwordHash, $namaLengkap, $role);

if ($insert->execute()) {
    $_SESSION['flash_success'] = 'Registrasi berhasil. Silakan login.';
    header('Location: loginForm.php');
    exit;
}

$_SESSION['flash_error'] = 'Gagal mendaftarkan akun.';
header('Location: registerForm.php');
exit;

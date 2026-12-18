<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../model/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: loginForm.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['flash_error'] = 'Username dan password wajib diisi.';
    header('Location: loginForm.php');
    exit;
}

$db   = new Database();
$conn = $db->getConnection();

$stmt = $conn->prepare('SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ? LIMIT 1');
$stmt->bind_param('s', $username);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result ? $result->fetch_assoc() : null;

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['flash_error'] = 'Username atau password salah.';
    header('Location: loginForm.php');
    exit;
}

session_regenerate_id(true);
$_SESSION['user_id']      = (int) $user['id'];
$_SESSION['username']     = $user['username'];
$_SESSION['nama_lengkap'] = $user['nama_lengkap'];
$_SESSION['role']         = $user['role'];

header('Location: ../index.php');
exit;

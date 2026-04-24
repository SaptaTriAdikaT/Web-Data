<?php
// panggil di setiap halaman yang butuh login
// $require_admin = true  -> hanya admin yang boleh masuk
function cek_login($require_admin = false) {
    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
      exit;
    }
    if ($require_admin && $_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php?akses=ditolak");
      exit;
    }
}
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}
?>
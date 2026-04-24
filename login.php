<?php
session_start();
require 'db.php';

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_admin']);
    $pass = trim($_POST['password']);

    // Cek tabel admin
    $stmt = mysqli_prepare($conn, "SELECT *, 'admin' AS role FROM admin WHERE kode_admin = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $kode, $pass);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Jika tidak ada di admin, cek tabel user
    if (!$row) {
        $stmt2 = mysqli_prepare($conn, "SELECT kode_user AS kode_admin, nama, password, 'user' AS role FROM user WHERE kode_user = ? AND password = ?");
        mysqli_stmt_bind_param($stmt2, "ss", $kode, $pass);
        mysqli_stmt_execute($stmt2);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt2));
    }

    // Login berhasil
    if ($row) {
        $_SESSION['admin'] = $row['kode_admin'];
        $_SESSION['nama_admin'] = $row['nama'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        // Login gagal
        $error = "Kode atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

        /* Reset */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        /* Body */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f4f6fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Wrapper */
        .wrap {
            display: flex;
            width: 860px;
            min-height: 500px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
        }

        /* Left Side - Branding */
        .side {
            flex: 1;
            background: linear-gradient(145deg, #1a1a2e 0%, #16213e 60%, #0f3460 100%);
            padding: 52px 44px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .side::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(59, 130, 246, 0.15);
            border-radius: 50%;
            top: -80px;
            right: -80px;
        }

        .side::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 50%;
            bottom: -60px;
            left: -40px;
        }

        .side .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(59, 130, 246, 0.25);
            border: 1px solid rgba(59, 130, 246, 0.4);
            border-radius: 20px;
            padding: 5px 14px;
            font-size: 11.5px;
            font-weight: 600;
            letter-spacing: 0.5px;
            margin-bottom: 28px;
            width: fit-content;
            position: relative;
            z-index: 1;
        }

        .side h1 {
            font-size: 28px;
            font-weight: 700;
            line-height: 1.35;
            margin-bottom: 14px;
            position: relative;
            z-index: 1;
        }

        .side h1 span {
            color: #60a5fa;
        }

        .side p {
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.75;
            position: relative;
            z-index: 1;
        }

        .side .features {
            margin-top: 36px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            position: relative;
            z-index: 1;
        }

        .side .features .feat {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: rgba(255, 255, 255, 0.65);
        }

        .side .features .feat .dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #3b82f6;
            flex-shrink: 0;
        }

        /* Right Side - Form */
        .form-side {
            flex: 1;
            background: #fff;
            padding: 52px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-side .form-header {
            margin-bottom: 32px;
        }

        .form-side h2 {
            font-size: 22px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 6px;
        }

        .form-side .sub {
            font-size: 13px;
            color: #94a3b8;
        }

        /* Form Fields */
        .field {
            margin-bottom: 18px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            color: #1a1a2e;
            background: #f8fafc;
            font-family: inherit;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
        }

        .field input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* Error Message */
        .error-msg {
            font-size: 12.5px;
            color: #dc2626;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Submit Button */
        button[type=submit] {
            width: 100%;
            padding: 12px;
            background: #1a1a2e;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            font-family: inherit;
            margin-top: 4px;
        }

        button[type=submit]:hover {
            background: #0f3460;
        }

        button[type=submit]:active {
            transform: scale(0.99);
        }

        /* Footer */
        .footer-note {
            text-align: center;
            font-size: 11.5px;
            color: #cbd5e1;
            margin-top: 28px;
        }

        /* Responsive */
        @media (max-width: 680px) {
            .wrap {
                flex-direction: column;
                width: 92%;
            }

            .side {
                padding: 36px 28px;
            }

            .form-side {
                padding: 36px 28px;
            }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <!-- Branding Section -->
        <div class="side">
            <span class="badge">🏛️ Sistem Informasi</span>
            
            <h1>
                Data Kependudukan<br>
                <span>Desa</span>
            </h1>
            
            <p>
                Kelola data penduduk, KK, KTP, kelahiran,<br>
                kematian, dan perpindahan dalam satu sistem.
            </p>
            
            <div class="features">
                <div class="feat">
                    <span class="dot"></span> 
                    Manajemen data penduduk lengkap
                </div>
                <div class="feat">
                    <span class="dot"></span> 
                    Laporan kelahiran & kematian
                </div>
                <div class="feat">
                    <span class="dot"></span> 
                    Pengelolaan KK & KTP
                </div>
                <div class="feat">
                    <span class="dot"></span> 
                    Akses admin & user
                </div>
            </div>
        </div>

        <!-- Login Form Section -->
        <div class="form-side">
            <div class="form-header">
                <h2>Selamat datang 👋</h2>
                <p class="sub">Masuk menggunakan akun Anda untuk melanjutkan</p>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="error-msg">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" autocomplete="off">
                <div class="field">
                    <label for="kode_admin">Kode Pengguna</label>
                    <input 
                        type="text" 
                        id="kode_admin" 
                        name="kode_admin" 
                        placeholder="Masukkan kode" 
                        required 
                        autofocus>
                </div>
                
                <div class="field">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password" 
                        required>
                </div>
                
                <button type="submit">Masuk →</button>
            </form>

            <!-- Footer -->
            <p class="footer-note">
                Sistem Data Penduduk &copy; <?= date('Y') ?> — Semua hak dilindungi
            </p>
        </div>
    </div>
</body>
</html>
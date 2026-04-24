<aside class="sidebar">
    <div class="logo">
        <div class="logo-icon">🏛️</div>
        <span>Data Penduduk</span>
        <small>Sistem Informasi Desa</small>
    </div>

    <nav>
        <div class="nav-label">Menu</div>
        
        <a href="dashboard.php" <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'class="active"' : '' ?>>
            <span class="icon">🏠</span> Dashboard
        </a>
        
        <a href="penduduk.php" <?= basename($_SERVER['PHP_SELF']) === 'penduduk.php' ? 'class="active"' : '' ?>>
            <span class="icon">👥</span> Penduduk
        </a>
        
        <a href="kk.php" <?= basename($_SERVER['PHP_SELF']) === 'kk.php' ? 'class="active"' : '' ?>>
            <span class="icon">🏡</span> Kartu Keluarga
        </a>
        
        <a href="ktp.php" <?= basename($_SERVER['PHP_SELF']) === 'ktp.php' ? 'class="active"' : '' ?>>
            <span class="icon">🪪</span> KTP
        </a>

        <div class="nav-label">Peristiwa</div>
        
        <a href="kelahiran.php" <?= basename($_SERVER['PHP_SELF']) === 'kelahiran.php' ? 'class="active"' : '' ?>>
            <span class="icon">👶</span> Kelahiran
        </a>
        
        <a href="kematian.php" <?= basename($_SERVER['PHP_SELF']) === 'kematian.php' ? 'class="active"' : '' ?>>
            <span class="icon">🕊️</span> Kematian
        </a>
        
        <a href="pindah.php" <?= basename($_SERVER['PHP_SELF']) === 'pindah.php' ? 'class="active"' : '' ?>>
            <span class="icon">🚚</span> Pindah
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="user-role">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['nama_admin'], 0, 1)) ?>
            </div>
            
            <div class="user-info-side">
                <span class="role-name">
                    <?= htmlspecialchars($_SESSION['nama_admin']) ?>
                </span>
                
                <span class="role-badge <?= is_admin() ? 'badge-admin' : 'badge-user' ?>">
                    <?= is_admin() ? 'Admin' : 'User' ?>
                </span>
            </div>
        </div>
        
        <a href="logout.php" class="logout-link">🚪 Keluar</a>
    </div>
</aside>
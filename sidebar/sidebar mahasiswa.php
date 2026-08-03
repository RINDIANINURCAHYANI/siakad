<?php
$basePath = getBasePath();
$current = basename($_SERVER['SCRIPT_NAME']);
function activeIf(string $file, string $current): string { return $file === $current ? 'active' : ''; }
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= $basePath ?>/mahasiswa/dashboard.php" class="brand-link">
        <i class="fas fa-user-graduate ml-2 mr-2"></i>
        <span class="brand-text font-weight-light">SIAKAD Mahasiswa</span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= $basePath ?>/mahasiswa/dashboard.php" class="nav-link <?= activeIf('dashboard.php', $current) ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/mahasiswa/krs.php" class="nav-link <?= activeIf('krs.php', $current) ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Isi KRS</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/mahasiswa/khs.php" class="nav-link <?= activeIf('khs.php', $current) ?>">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Lihat KHS / Nilai</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/mahasiswa/ipk.php" class="nav-link <?= activeIf('ipk.php', $current) ?>">
                        <i class="nav-icon fas fa-chart-line"></i>
                        <p>Hitung IPK</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
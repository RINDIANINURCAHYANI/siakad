<?php
$basePath = getBasePath();
$current = basename($_SERVER['SCRIPT_NAME']);
function activeIf(string $file, string $current): string { return $file === $current ? 'active' : ''; }
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= $basePath ?>/dosen/dashboard.php" class="brand-link">
        <i class="fas fa-chalkboard-teacher ml-2 mr-2"></i>
        <span class="brand-text font-weight-light">SIAKAD Dosen</span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= $basePath ?>/dosen/dashboard.php" class="nav-link <?= activeIf('dashboard.php', $current) ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/dosen/matakuliah.php" class="nav-link <?= activeIf('matakuliah.php', $current) ?>">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Mata Kuliah Diampu</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/dosen/input_nilai.php" class="nav-link <?= activeIf('input_nilai.php', $current) ?>">
                        <i class="nav-icon fas fa-edit"></i>
                        <p>Input Nilai</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
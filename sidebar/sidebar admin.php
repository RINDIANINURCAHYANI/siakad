<?php
$basePath = getBasePath();
$current = basename($_SERVER['SCRIPT_NAME']);
function activeIf(string $file, string $current): string { return $file === $current ? 'active' : ''; }
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= $basePath ?>/admin/dashboard.php" class="brand-link">
        <i class="fas fa-graduation-cap ml-2 mr-2"></i>
        <span class="brand-text font-weight-light">SIAKAD Admin</span>
    </a>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="<?= $basePath ?>/admin/dashboard.php" class="nav-link <?= activeIf('dashboard.php', $current) ?>">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/admin/mahasiswa.php" class="nav-link <?= activeIf('mahasiswa.php', $current) || activeIf('mahasiswa_form.php', $current) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-user-graduate"></i>
                        <p>Data Mahasiswa</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/admin/dosen.php" class="nav-link <?= activeIf('dosen.php', $current) || activeIf('dosen_form.php', $current) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chalkboard-teacher"></i>
                        <p>Data Dosen</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/admin/matakuliah.php" class="nav-link <?= activeIf('matakuliah.php', $current) || activeIf('matakuliah_form.php', $current) ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Mata Kuliah</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $basePath ?>/admin/krs_monitoring.php" class="nav-link <?= activeIf('krs_monitoring.php', $current) ?>">
                        <i class="nav-icon fas fa-clipboard-list"></i>
                        <p>Monitoring KRS</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
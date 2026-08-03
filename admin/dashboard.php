<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$totalMahasiswa = $pdo->query("SELECT COUNT(*) FROM mahasiswa")->fetchColumn();
$totalDosen = $pdo->query("SELECT COUNT(*) FROM dosen")->fetchColumn();
$totalMatkul = $pdo->query("SELECT COUNT(*) FROM matakuliah")->fetchColumn();
$totalKrs = $pdo->query("SELECT COUNT(*) FROM krs")->fetchColumn();

$pageTitle = 'Dashboard Admin';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar_admin.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Dashboard Admin</h1>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= (int) $totalMahasiswa ?></h3>
                            <p>Mahasiswa</p>
                        </div>
                        <div class="icon"><i class="fas fa-user-graduate"></i></div>
                        <a href="mahasiswa.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= (int) $totalDosen ?></h3>
                            <p>Dosen</p>
                        </div>
                        <div class="icon"><i class="fas fa-chalkboard-teacher"></i></div>
                        <a href="dosen.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= (int) $totalMatkul ?></h3>
                            <p>Mata Kuliah</p>
                        </div>
                        <div class="icon"><i class="fas fa-book"></i></div>
                        <a href="matakuliah.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3><?= (int) $totalKrs ?></h3>
                            <p>Total Entri KRS</p>
                        </div>
                        <div class="icon"><i class="fas fa-clipboard-list"></i></div>
                        <a href="krs_monitoring.php" class="small-box-footer">Detail <i class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
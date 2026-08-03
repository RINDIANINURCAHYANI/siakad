<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$data = $pdo->query("
    SELECT mk.*, d.nama AS nama_dosen
    FROM matakuliah mk
    LEFT JOIN dosen d ON d.id = mk.dosen_id
    ORDER BY mk.tahun_ajaran DESC, mk.semester_ke ASC, mk.kode_mk ASC
")->fetchAll();

$pageTitle = 'Data Mata Kuliah';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar_admin.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Data Mata Kuliah</h1>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <?php if ($msg = flash('success')): ?>
                <div class="alert alert-success"><?= e($msg) ?></div>
            <?php endif; ?>
            <?php if ($msg = flash('error')): ?>
                <div class="alert alert-danger"><?= e($msg) ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Mata Kuliah</h3>
                    <a href="matakuliah_form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Mata Kuliah</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>SKS</th>
                            <th>Smt Ke</th>
                            <th>Dosen Pengampu</th>
                            <th>Tahun Ajaran</th>
                            <th>Periode</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($data)): ?>
                            <tr><td colspan="9" class="text-center">Belum ada data mata kuliah</td></tr>
                        <?php endif; ?>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e($row['kode_mk']) ?></td>
                                <td><?= e($row['nama_mk']) ?></td>
                                <td><?= (int) $row['sks'] ?></td>
                                <td><?= (int) $row['semester_ke'] ?></td>
                                <td><?= e($row['nama_dosen'] ?? '-') ?></td>
                                <td><?= e($row['tahun_ajaran']) ?></td>
                                <td><?= e($row['semester_ganjil_genap']) ?></td>
                                <td>
                                    <a href="matakuliah_form.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="matakuliah_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm btn-hapus"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
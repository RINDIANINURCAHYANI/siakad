<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$data = $pdo->query("SELECT * FROM dosen ORDER BY nama ASC")->fetchAll();

$pageTitle = 'Data Dosen';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar_admin.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1>Data Dosen</h1>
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
                    <h3 class="card-title">Daftar Dosen</h3>
                    <a href="dosen_form.php" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Dosen</a>
                </div>
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover text-nowrap">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>NIDN</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No HP</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($data)): ?>
                            <tr><td colspan="6" class="text-center">Belum ada data dosen</td></tr>
                        <?php endif; ?>
                        <?php foreach ($data as $i => $row): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= e($row['nidn']) ?></td>
                                <td><?= e($row['nama']) ?></td>
                                <td><?= e($row['email'] ?? '-') ?></td>
                                <td><?= e($row['no_hp'] ?? '-') ?></td>
                                <td>
                                    <a href="dosen_form.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                    <a href="dosen_delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm btn-hapus"><i class="fas fa-trash"></i></a>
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
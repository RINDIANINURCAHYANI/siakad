<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$id = $_GET['id'] ?? null;
$row = ['nim' => '', 'nama' => '', 'angkatan' => date('Y'), 'email' => '', 'no_hp' => ''];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM mahasiswa WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $row = $found;
        $isEdit = true;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $angkatan = trim($_POST['angkatan']);
    $email = trim($_POST['email']);
    $noHp = trim($_POST['no_hp']);
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nim === '' || $nama === '' || $angkatan === '') {
        $error = 'NIM, Nama, dan Angkatan wajib diisi.';
    } else {
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare("UPDATE mahasiswa SET nim=?, nama=?, angkatan=?, email=?, no_hp=? WHERE id=?");
                $stmt->execute([$nim, $nama, $angkatan, $email, $noHp, $id]);

                // Update nama di tabel users juga (jika ada)
                $pdo->prepare("UPDATE users SET nama=? WHERE role='mahasiswa' AND ref_id=?")->execute([$nama, $id]);

                flash('success', 'Data mahasiswa berhasil diperbarui.');
            } else {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, angkatan, email, no_hp) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nim, $nama, $angkatan, $email, $noHp]);
                $newId = $pdo->lastInsertId();

                // Buat akun login otomatis jika username diisi
                if ($username !== '' && $password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt2 = $pdo->prepare("INSERT INTO users (username, password, role, nama, ref_id) VALUES (?, ?, 'mahasiswa', ?, ?)");
                    $stmt2->execute([$username, $hash, $nama, $newId]);
                }
                $pdo->commit();
                flash('success', 'Data mahasiswa berhasil ditambahkan.');
            }
            header("Location: mahasiswa.php");
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Gagal menyimpan data. Pastikan NIM/Username belum dipakai. (' . $e->getMessage() . ')';
        }
    }
}

$pageTitle = $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar_admin.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1><?= $isEdit ? 'Edit' : 'Tambah' ?> Mahasiswa</h1>
        </div>
    </div>
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary">
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= e($error) ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label>NIM</label>
                            <input type="text" name="nim" class="form-control" value="<?= e($row['nim']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= e($row['nama']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Angkatan</label>
                            <input type="number" name="angkatan" class="form-control" value="<?= e($row['angkatan']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($row['email'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>No HP</label>
                            <input type="text" name="no_hp" class="form-control" value="<?= e($row['no_hp'] ?? '') ?>">
                        </div>

                        <?php if (!$isEdit): ?>
                        <hr>
                        <p class="text-muted">Buat akun login untuk mahasiswa ini (opsional, bisa dikosongkan):</p>
                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control">
                        </div>
                        <?php endif; ?>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="mahasiswa.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$id = $_GET['id'] ?? null;
$row = ['nidn' => '', 'nama' => '', 'email' => '', 'no_hp' => ''];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM dosen WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $row = $found;
        $isEdit = true;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nidn = trim($_POST['nidn']);
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $noHp = trim($_POST['no_hp']);
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nidn === '' || $nama === '') {
        $error = 'NIDN dan Nama wajib diisi.';
    } else {
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare("UPDATE dosen SET nidn=?, nama=?, email=?, no_hp=? WHERE id=?");
                $stmt->execute([$nidn, $nama, $email, $noHp, $id]);
                $pdo->prepare("UPDATE users SET nama=? WHERE role='dosen' AND ref_id=?")->execute([$nama, $id]);
                flash('success', 'Data dosen berhasil diperbarui.');
            } else {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("INSERT INTO dosen (nidn, nama, email, no_hp) VALUES (?, ?, ?, ?)");
                $stmt->execute([$nidn, $nama, $email, $noHp]);
                $newId = $pdo->lastInsertId();

                if ($username !== '' && $password !== '') {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $stmt2 = $pdo->prepare("INSERT INTO users (username, password, role, nama, ref_id) VALUES (?, ?, 'dosen', ?, ?)");
                    $stmt2->execute([$username, $hash, $nama, $newId]);
                }
                $pdo->commit();
                flash('success', 'Data dosen berhasil ditambahkan.');
            }
            header("Location: dosen.php");
            exit;
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $error = 'Gagal menyimpan data. Pastikan NIDN/Username belum dipakai. (' . $e->getMessage() . ')';
        }
    }
}

$pageTitle = $isEdit ? 'Edit Dosen' : 'Tambah Dosen';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar_admin.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1><?= $isEdit ? 'Edit' : 'Tambah' ?> Dosen</h1>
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
                            <label>NIDN</label>
                            <input type="text" name="nidn" class="form-control" value="<?= e($row['nidn']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?= e($row['nama']) ?>" required>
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
                        <p class="text-muted">Buat akun login untuk dosen ini (opsional, bisa dikosongkan):</p>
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
                        <a href="dosen.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
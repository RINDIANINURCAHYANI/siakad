<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$dosenList = $pdo->query("SELECT id, nama FROM dosen ORDER BY nama")->fetchAll();

$id = $_GET['id'] ?? null;
$row = [
    'kode_mk' => '', 'nama_mk' => '', 'sks' => 3, 'semester_ke' => 1,
    'dosen_id' => '', 'tahun_ajaran' => '2024/2025', 'semester_ganjil_genap' => 'Ganjil', 'kuota' => 40
];
$isEdit = false;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM matakuliah WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();
    if ($found) {
        $row = $found;
        $isEdit = true;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode = trim($_POST['kode_mk']);
    $nama = trim($_POST['nama_mk']);
    $sks = (int) $_POST['sks'];
    $smt = (int) $_POST['semester_ke'];
    $dosenId = $_POST['dosen_id'] !== '' ? (int) $_POST['dosen_id'] : null;
    $tahunAjaran = trim($_POST['tahun_ajaran']);
    $periode = $_POST['semester_ganjil_genap'];
    $kuota = (int) $_POST['kuota'];

    if ($kode === '' || $nama === '' || $sks <= 0) {
        $error = 'Kode, Nama, dan SKS wajib diisi dengan benar.';
    } else {
        try {
            if ($isEdit) {
                $stmt = $pdo->prepare("UPDATE matakuliah SET kode_mk=?, nama_mk=?, sks=?, semester_ke=?, dosen_id=?, tahun_ajaran=?, semester_ganjil_genap=?, kuota=? WHERE id=?");
                $stmt->execute([$kode, $nama, $sks, $smt, $dosenId, $tahunAjaran, $periode, $kuota, $id]);
                flash('success', 'Data mata kuliah berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare("INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester_ke, dosen_id, tahun_ajaran, semester_ganjil_genap, kuota) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$kode, $nama, $sks, $smt, $dosenId, $tahunAjaran, $periode, $kuota]);
                flash('success', 'Data mata kuliah berhasil ditambahkan.');
            }
            header("Location: matakuliah.php");
            exit;
        } catch (Exception $e) {
            $error = 'Gagal menyimpan data: ' . $e->getMessage();
        }
    }
}

$pageTitle = $isEdit ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/sidebar_admin.php';
?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <h1><?= $isEdit ? 'Edit' : 'Tambah' ?> Mata Kuliah</h1>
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
                        <div class="form-row">
                            <div class="form-group col-md-4">
                                <label>Kode Mata Kuliah</label>
                                <input type="text" name="kode_mk" class="form-control" value="<?= e($row['kode_mk']) ?>" required>
                            </div>
                            <div class="form-group col-md-8">
                                <label>Nama Mata Kuliah</label>
                                <input type="text" name="nama_mk" class="form-control" value="<?= e($row['nama_mk']) ?>" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-3">
                                <label>SKS</label>
                                <input type="number" name="sks" class="form-control" value="<?= e($row['sks']) ?>" min="1" max="6" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Semester Ke (kurikulum)</label>
                                <input type="number" name="semester_ke" class="form-control" value="<?= e($row['semester_ke']) ?>" min="1" max="8" required>
                            </div>
                            <div class="form-group col-md-3">
                                <label>Kuota</label>
                                <input type="number" name="kuota" class="form-control" value="<?= e($row['kuota']) ?>" min="1">
                            </div>
                            <div class="form-group col-md-3">
                                <label>Dosen Pengampu</label>
                                <select name="dosen_id" class="form-control">
                                    <option value="">- Pilih Dosen -</option>
                                    <?php foreach ($dosenList as $d): ?>
                                        <option value="<?= $d['id'] ?>" <?= ((string) $row['dosen_id'] === (string) $d['id']) ? 'selected' : '' ?>><?= e($d['nama']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control" placeholder="2024/2025" value="<?= e($row['tahun_ajaran']) ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Periode</label>
                                <select name="semester_ganjil_genap" class="form-control">
                                    <option value="Ganjil" <?= $row['semester_ganjil_genap'] === 'Ganjil' ? 'selected' : '' ?>>Ganjil</option>
                                    <option value="Genap" <?= $row['semester_ganjil_genap'] === 'Genap' ? 'selected' : '' ?>>Genap</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                        <a href="matakuliah.php" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
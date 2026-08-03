<?php
// ============================================
// SCRIPT SEED DATA AWAL
// Jalankan SEKALI lewat browser: http://localhost/siakad/seed.php
// Berguna untuk generate password_hash() & data contoh sekaligus
// ============================================
require_once __DIR__ . '/config/database.php';

try {
    $pdo->beginTransaction();

    // --- Data Dosen ---
    $dosenList = [
        ['nidn' => '0001018001', 'nama' => 'Budi Santoso', 'email' => 'budi.santoso@kampus.ac.id'],
        ['nidn' => '0002028002', 'nama' => 'Siti Aminah', 'email' => 'siti.aminah@kampus.ac.id'],
    ];
    $dosenIds = [];
    foreach ($dosenList as $i => $d) {
        $stmt = $pdo->prepare("INSERT INTO dosen (nidn, nama, email) VALUES (?, ?, ?)");
        $stmt->execute([$d['nidn'], $d['nama'], $d['email']]);
        $dosenIds[] = $pdo->lastInsertId();
    }

    // --- Data Mahasiswa ---
    $mhsList = [
        ['nim' => '2023010001', 'nama' => 'Ahmad Fauzi', 'angkatan' => 2023],
        ['nim' => '2023010002', 'nama' => 'Dewi Lestari', 'angkatan' => 2023],
        ['nim' => '2022010003', 'nama' => 'Rizky Pratama', 'angkatan' => 2022],
    ];
    $mhsIds = [];
    foreach ($mhsList as $m) {
        $stmt = $pdo->prepare("INSERT INTO mahasiswa (nim, nama, angkatan) VALUES (?, ?, ?)");
        $stmt->execute([$m['nim'], $m['nama'], $m['angkatan']]);
        $mhsIds[] = $pdo->lastInsertId();
    }

    // --- Data Mata Kuliah ---
    $mkList = [
        ['kode' => 'IF101', 'nama' => 'Algoritma & Pemrograman', 'sks' => 3, 'smt' => 1, 'dosen' => $dosenIds[0]],
        ['kode' => 'IF102', 'nama' => 'Basis Data', 'sks' => 3, 'smt' => 1, 'dosen' => $dosenIds[1]],
        ['kode' => 'IF103', 'nama' => 'Matematika Diskrit', 'sks' => 2, 'smt' => 1, 'dosen' => $dosenIds[0]],
        ['kode' => 'IF201', 'nama' => 'Pemrograman Web', 'sks' => 3, 'smt' => 2, 'dosen' => $dosenIds[1]],
    ];
    foreach ($mkList as $mk) {
        $stmt = $pdo->prepare("INSERT INTO matakuliah (kode_mk, nama_mk, sks, semester_ke, dosen_id, tahun_ajaran, semester_ganjil_genap) VALUES (?, ?, ?, ?, ?, '2024/2025', 'Ganjil')");
        $stmt->execute([$mk['kode'], $mk['nama'], $mk['sks'], $mk['smt'], $mk['dosen']]);
    }

    // --- Akun Users (login) ---
    $users = [
        ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin', 'nama' => 'Administrator', 'ref_id' => null],
        ['username' => 'dosen1', 'password' => 'dosen123', 'role' => 'dosen', 'nama' => 'Budi Santoso', 'ref_id' => $dosenIds[0]],
        ['username' => 'dosen2', 'password' => 'dosen123', 'role' => 'dosen', 'nama' => 'Siti Aminah', 'ref_id' => $dosenIds[1]],
        ['username' => 'mhs1', 'password' => 'mhs123', 'role' => 'mahasiswa', 'nama' => 'Ahmad Fauzi', 'ref_id' => $mhsIds[0]],
        ['username' => 'mhs2', 'password' => 'mhs123', 'role' => 'mahasiswa', 'nama' => 'Dewi Lestari', 'ref_id' => $mhsIds[1]],
        ['username' => 'mhs3', 'password' => 'mhs123', 'role' => 'mahasiswa', 'nama' => 'Rizky Pratama', 'ref_id' => $mhsIds[2]],
    ];
    foreach ($users as $u) {
        $hash = password_hash($u['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role, nama, ref_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$u['username'], $hash, $u['role'], $u['nama'], $u['ref_id']]);
    }

    $pdo->commit();
    echo "<h3>Seed data berhasil dibuat!</h3>";
    echo "<p>Akun demo:</p>";
    echo "<ul>";
    echo "<li>Admin: <b>admin</b> / admin123</li>";
    echo "<li>Dosen: <b>dosen1</b> / dosen123 (Budi Santoso), <b>dosen2</b> / dosen123 (Siti Aminah)</li>";
    echo "<li>Mahasiswa: <b>mhs1</b> / mhs123 (Ahmad Fauzi), <b>mhs2</b> / mhs123, <b>mhs3</b> / mhs123</li>";
    echo "</ul>";
    echo "<p><b>PENTING:</b> Hapus atau kunci file seed.php ini setelah dipakai, jangan dibawa ke production.</p>";
    echo '<p><a href="auth/login.php">Ke halaman Login &raquo;</a></p>';

} catch (Exception $e) {
    $pdo->rollBack();
    echo "Gagal seeding: " . $e->getMessage();
}
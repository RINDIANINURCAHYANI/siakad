<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireRole('admin');

$id = $_GET['id'] ?? null;

if ($id) {
    try {
        $pdo->beginTransaction();
        $pdo->prepare("DELETE FROM users WHERE role='mahasiswa' AND ref_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM mahasiswa WHERE id=?")->execute([$id]);
        $pdo->commit();
        flash('success', 'Data mahasiswa berhasil dihapus.');
    } catch (Exception $e) {
        $pdo->rollBack();
        flash('error', 'Gagal menghapus data: ' . $e->getMessage());
    }
}

header("Location: mahasiswa.php");
exit;
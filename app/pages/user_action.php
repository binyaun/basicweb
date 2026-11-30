<?php
session_start();
require_once __DIR__ . '/../../config/connect.php';

function redirectUser(string $status, string $message): void
{
    header('Location: ../dashboard.php?p=manuser&status=' . urlencode($status) . '&msg=' . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (int) ($_SESSION['level'] ?? 0) < 3) {
    redirectUser('error', 'Akses ditolak.');
}
if (!isset($_SESSION['user_csrf_token'], $_POST['csrf_token']) || !hash_equals($_SESSION['user_csrf_token'], $_POST['csrf_token'])) {
    redirectUser('error', 'Token keamanan tidak valid.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$aksi = $_POST['aksi'] ?? '';
if (!$id || $id === (int) ($_SESSION['user_id'] ?? 0)) {
    redirectUser('warning', 'User sendiri tidak dapat dinonaktifkan atau diubah levelnya.');
}

try {
    if ($aksi === 'level') {
        $level = filter_input(INPUT_POST, 'level', FILTER_VALIDATE_INT);
        if (!in_array($level, [1, 2, 3], true)) redirectUser('error', 'Level tidak valid.');
        $statement = $connect->prepare('UPDATE `user` SET level = ? WHERE id = ?');
        $statement->bind_param('ii', $level, $id);
        $statement->execute();
        redirectUser('success', 'Level user berhasil diperbarui.');
    }
    if (in_array($aksi, ['aktif', 'nonaktif'], true)) {
        $aktif = $aksi === 'aktif' ? 1 : 0;
        $statement = $connect->prepare('UPDATE `user` SET aktif = ?, hapus = ? WHERE id = ?');
        $hapus = $aktif === 0 ? 1 : 0;
        $statement->bind_param('iii', $aktif, $hapus, $id);
        $statement->execute();
        redirectUser('success', 'Status user berhasil diperbarui.');
    }
    redirectUser('error', 'Aksi tidak valid.');
} catch (mysqli_sql_exception $exception) {
    error_log('Gagal mengelola user: ' . $exception->getMessage());
    redirectUser('error', 'Terjadi kesalahan saat memperbarui user.');
}

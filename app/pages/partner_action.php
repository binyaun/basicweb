<?php
session_start();
require_once __DIR__ . '/../../config/connect.php';

$jenis = $_POST['jenis'] ?? '';
if (!in_array($jenis, ['supplier', 'customer'], true)) exit;

function redirectPartner(string $jenis, string $status, string $message): void
{
    header('Location: ../dashboard.php?p=' . $jenis . '&status=' . urlencode($status) . '&msg=' . urlencode($message));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (int) ($_SESSION['level'] ?? 0) < 2) redirectPartner($jenis, 'error', 'Akses ditolak.');
if (!isset($_SESSION['partner_csrf'], $_POST['csrf_token']) || !hash_equals($_SESSION['partner_csrf'], $_POST['csrf_token'])) {
    redirectPartner($jenis, 'error', 'Token keamanan tidak valid.');
}

$table = $jenis === 'supplier' ? 'supplier' : 'customer';
$codeField = $jenis === 'supplier' ? 'kode_supplier' : 'kode_customer';
$nameField = $jenis === 'supplier' ? 'nama_supplier' : 'nama_customer';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$aksi = $_POST['aksi'] ?? '';

try {
    if ($aksi === 'hapus') {
        $statement = $connect->prepare("DELETE FROM `{$table}` WHERE id = ?");
        $statement->bind_param('i', $id);
        $statement->execute();
        redirectPartner($jenis, 'success', ucfirst($jenis) . ' berhasil dihapus.');
    }

    $kode = trim($_POST['kode'] ?? '');
    $nama = trim($_POST['nama'] ?? '');
    $hp = trim($_POST['no_hp'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    if ($kode === '' || $nama === '') redirectPartner($jenis, 'warning', 'Kode dan nama wajib diisi.');
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) redirectPartner($jenis, 'warning', 'Format email tidak valid.');

    if ($id) {
        $statement = $connect->prepare("UPDATE `{$table}` SET {$codeField}=?, {$nameField}=?, no_hp=?, email=?, alamat=? WHERE id=?");
        $statement->bind_param('sssssi', $kode, $nama, $hp, $email, $alamat, $id);
        $statement->execute();
        redirectPartner($jenis, 'success', ucfirst($jenis) . ' berhasil diperbarui.');
    }

    $statement = $connect->prepare("INSERT INTO `{$table}` ({$codeField}, {$nameField}, no_hp, email, alamat) VALUES (?, ?, ?, ?, ?)");
    $statement->bind_param('sssss', $kode, $nama, $hp, $email, $alamat);
    $statement->execute();
    redirectPartner($jenis, 'success', ucfirst($jenis) . ' berhasil ditambahkan.');
} catch (mysqli_sql_exception $exception) {
    if ($exception->getCode() === 1062) redirectPartner($jenis, 'warning', 'Kode sudah digunakan.');
    error_log('Gagal menyimpan partner: ' . $exception->getMessage());
    redirectPartner($jenis, 'error', 'Terjadi kesalahan saat menyimpan data.');
}

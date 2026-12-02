<?php
session_start();
require_once __DIR__ . '/../../config/connect.php';

function redirectTransaction(string $status, string $message): void
{
    header('Location: ../dashboard.php?p=transaksi&status=' . urlencode($status) . '&msg=' . urlencode($message));
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['username'])) redirectTransaction('error', 'Permintaan tidak valid.');
if (!isset($_SESSION['transaction_csrf'], $_POST['csrf_token']) || !hash_equals($_SESSION['transaction_csrf'], $_POST['csrf_token'])) {
    redirectTransaction('error', 'Token keamanan tidak valid.');
}

$jenis = $_POST['jenis'] ?? '';
$barangId = filter_input(INPUT_POST, 'barang_id', FILTER_VALIDATE_INT);
$jumlah = filter_input(INPUT_POST, 'jumlah', FILTER_VALIDATE_INT);
$tanggal = trim($_POST['tanggal'] ?? '');
$keterangan = trim($_POST['keterangan'] ?? '');
$supplierId = filter_input(INPUT_POST, 'supplier_id', FILTER_VALIDATE_INT) ?: null;
$customerId = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT) ?: null;
if (!in_array($jenis, ['masuk', 'keluar'], true) || !$barangId || !$jumlah || $jumlah < 1 || $tanggal === '') {
    redirectTransaction('warning', 'Jenis, barang, jumlah, dan tanggal wajib diisi.');
}
$tanggalDb = date('Y-m-d H:i:s', strtotime($tanggal));
$noTransaksi = strtoupper($jenis === 'masuk' ? 'BM' : 'BK') . '-' . date('Ymd-His') . '-' . random_int(100, 999);

try {
    $connect->begin_transaction();
    $barang = $connect->prepare('SELECT id, stok_tersedia, harga_beli, harga_jual FROM `barang` WHERE id=? FOR UPDATE');
    $barang->bind_param('i', $barangId);
    $barang->execute();
    $dataBarang = $barang->get_result()->fetch_assoc();
    if (!$dataBarang) throw new RuntimeException('Barang tidak ditemukan.');
    $hargaSatuan = $jenis === 'masuk' ? $dataBarang['harga_beli'] : $dataBarang['harga_jual'];
    if ($hargaSatuan === null || !is_numeric($hargaSatuan) || (float) $hargaSatuan < 0) {
        throw new RuntimeException('Harga barang tidak valid. Periksa harga pada data barang.');
    }

    $stok = (int) $dataBarang['stok_tersedia'];
    $stokBaru = $jenis === 'masuk' ? $stok + $jumlah : $stok - $jumlah;
    if ($stokBaru < 0) throw new RuntimeException('Stok barang tidak mencukupi.');

    $insert = $connect->prepare('INSERT INTO `transaksi` (no_transaksi, jenis, tanggal, barang_id, jumlah, harga_satuan, supplier_id, customer_id, keterangan, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $insert->bind_param('sssiisiisi', $noTransaksi, $jenis, $tanggalDb, $barangId, $jumlah, $hargaSatuan, $supplierId, $customerId, $keterangan, $_SESSION['user_id']);
    $insert->execute();
    $update = $connect->prepare('UPDATE `barang` SET stok_tersedia=? WHERE id=?');
    $update->bind_param('ii', $stokBaru, $barangId);
    $update->execute();
    $connect->commit();
    redirectTransaction('success', 'Transaksi ' . $noTransaksi . ' berhasil disimpan.');
} catch (mysqli_sql_exception | RuntimeException $exception) {
    $connect->rollback();
    redirectTransaction('error', $exception->getMessage());
}

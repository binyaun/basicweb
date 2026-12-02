<?php
if (!isset($connect)) require_once __DIR__ . '/../../config/connect.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['username'])) { echo '<div class="alert alert-warning">Silakan login terlebih dahulu.</div>'; return; }
$jenis = $_GET['jenis'] ?? 'stok';
?>
<h3>Laporan <?php echo $jenis === 'stok' ? 'Stok Barang' : 'Mutasi Transaksi'; ?></h3>
<div class="mb-3 d-flex gap-2">
<a class="btn btn-sm <?php echo $jenis === 'stok' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="dashboard.php?p=laporan&jenis=stok">Stok Barang</a>
<a class="btn btn-sm <?php echo $jenis === 'transaksi' ? 'btn-primary' : 'btn-outline-primary'; ?>" href="dashboard.php?p=laporan&jenis=transaksi">Mutasi Transaksi</a>
<button class="btn btn-sm btn-outline-secondary" onclick="window.print()">Cetak</button>
</div>
<?php if ($jenis === 'stok'): ?>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped table-bordered mb-0">
<thead class="table-dark"><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th class="text-end">Harga Beli</th><th class="text-end">Harga Jual</th><th class="text-end">Stok</th></tr></thead><tbody>
<?php $rows = $connect->query('SELECT b.kode_barang,b.nama_barang,b.satuan_kecil,b.harga_beli,b.harga_jual,b.stok_tersedia,k.nama_kategori FROM barang b JOIN kategori k ON k.id=b.kategori_id ORDER BY b.nama_barang');
if ($rows && $rows->num_rows): while ($row = $rows->fetch_assoc()):
?><tr><td><?php echo htmlspecialchars($row['kode_barang']); ?></td><td><?php echo htmlspecialchars($row['nama_barang']); ?></td><td><?php echo htmlspecialchars($row['nama_kategori']); ?></td><td><?php echo htmlspecialchars($row['satuan_kecil']); ?></td><td class="text-end">Rp <?php echo number_format((float) $row['harga_beli'], 2, ',', '.'); ?></td><td class="text-end">Rp <?php echo number_format((float) $row['harga_jual'], 2, ',', '.'); ?></td><td class="text-end fw-bold"><?php echo (int) $row['stok_tersedia']; ?></td></tr><?php endwhile; else: ?><tr><td colspan="7" class="text-center text-muted py-4">Belum ada data stok.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php else: ?>
<?php
$summary = $connect->query(
    "SELECT
        COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah * harga_satuan ELSE 0 END), 0) AS total_pembelian,
        COALESCE(SUM(CASE WHEN jenis = 'keluar' THEN jumlah * harga_satuan ELSE 0 END), 0) AS total_penjualan
     FROM transaksi
     WHERE harga_satuan IS NOT NULL"
)->fetch_assoc();
$rows = $connect->query('SELECT t.*,b.kode_barang,b.nama_barang,b.satuan_kecil,u.username FROM transaksi t JOIN barang b ON b.id=t.barang_id LEFT JOIN user u ON u.id=t.user_id ORDER BY t.tanggal DESC');
?>
<div class="row g-3 mb-3">
    <div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Total nilai barang masuk</div><div class="fs-5 fw-bold">Rp <?php echo number_format((float) $summary['total_pembelian'], 2, ',', '.'); ?></div></div></div></div>
    <div class="col-md-6"><div class="card border-0 shadow-sm"><div class="card-body"><div class="text-muted">Total nilai barang keluar</div><div class="fs-5 fw-bold">Rp <?php echo number_format((float) $summary['total_penjualan'], 2, ',', '.'); ?></div></div></div></div>
</div>
<p class="small text-muted">Total dihitung dari transaksi yang memiliki harga tercatat. Transaksi lama sebelum pencatatan harga ditambahkan akan ditandai “Belum dicatat”.</p>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped table-bordered mb-0">
<thead class="table-dark"><tr><th>No. Transaksi</th><th>Tanggal</th><th>Jenis</th><th>Barang</th><th class="text-end">Jumlah</th><th class="text-end">Harga Satuan</th><th class="text-end">Total</th><th>User</th></tr></thead><tbody>
<?php if ($rows && $rows->num_rows): while ($row = $rows->fetch_assoc()): ?>
<tr><td><?php echo htmlspecialchars($row['no_transaksi']); ?></td><td><?php echo htmlspecialchars($row['tanggal']); ?></td><td><?php echo ucfirst($row['jenis']); ?></td><td><?php echo htmlspecialchars($row['kode_barang'].' - '.$row['nama_barang']); ?></td><td class="text-end"><?php echo (int) $row['jumlah'].' '.htmlspecialchars($row['satuan_kecil']); ?></td><td class="text-end"><?php echo $row['harga_satuan'] === null ? '<span class="text-muted">Belum dicatat</span>' : 'Rp '.number_format((float) $row['harga_satuan'], 2, ',', '.'); ?></td><td class="text-end"><?php echo $row['harga_satuan'] === null ? '<span class="text-muted">-</span>' : 'Rp '.number_format((float) $row['harga_satuan'] * (int) $row['jumlah'], 2, ',', '.'); ?></td><td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td></tr><?php endwhile; else: ?><tr><td colspan="8" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php endif; ?>

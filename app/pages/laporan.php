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
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped table-bordered mb-0">
<?php if ($jenis === 'stok'): ?>
<thead class="table-dark"><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Satuan</th><th class="text-end">Stok</th></tr></thead><tbody>
<?php $rows = $connect->query('SELECT b.kode_barang,b.nama_barang,b.satuan_kecil,b.stok_tersedia,k.nama_kategori FROM barang b JOIN kategori k ON k.id=b.kategori_id ORDER BY b.nama_barang');
if ($rows && $rows->num_rows): while ($row = $rows->fetch_assoc()):
?><tr><td><?php echo htmlspecialchars($row['kode_barang']); ?></td><td><?php echo htmlspecialchars($row['nama_barang']); ?></td><td><?php echo htmlspecialchars($row['nama_kategori']); ?></td><td><?php echo htmlspecialchars($row['satuan_kecil']); ?></td><td class="text-end fw-bold"><?php echo (int) $row['stok_tersedia']; ?></td></tr><?php endwhile; else: ?><tr><td colspan="5" class="text-center text-muted py-4">Belum ada data stok.</td></tr><?php endif; ?>
<?php else: ?>
<thead class="table-dark"><tr><th>No. Transaksi</th><th>Tanggal</th><th>Jenis</th><th>Barang</th><th class="text-end">Jumlah</th><th>User</th></tr></thead><tbody>
<?php $rows = $connect->query('SELECT t.*,b.kode_barang,b.nama_barang,b.satuan_kecil,u.username FROM transaksi t JOIN barang b ON b.id=t.barang_id LEFT JOIN user u ON u.id=t.user_id ORDER BY t.tanggal DESC');
if ($rows && $rows->num_rows): while ($row = $rows->fetch_assoc()):
?><tr><td><?php echo htmlspecialchars($row['no_transaksi']); ?></td><td><?php echo htmlspecialchars($row['tanggal']); ?></td><td><?php echo ucfirst($row['jenis']); ?></td><td><?php echo htmlspecialchars($row['kode_barang'].' - '.$row['nama_barang']); ?></td><td class="text-end"><?php echo (int) $row['jumlah'].' '.htmlspecialchars($row['satuan_kecil']); ?></td><td><?php echo htmlspecialchars($row['username']); ?></td></tr><?php endwhile; else: ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif; ?>
<?php endif; ?>
</tbody></table></div></div>

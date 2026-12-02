<?php
if (!isset($connect)) require_once __DIR__ . '/../../config/connect.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['username'])) { echo '<div class="alert alert-warning">Silakan login terlebih dahulu.</div>'; return; }
if (empty($_SESSION['transaction_csrf'])) $_SESSION['transaction_csrf'] = bin2hex(random_bytes(32));
$barang = $connect->query('SELECT id, kode_barang, nama_barang, satuan_kecil, stok_tersedia, harga_beli, harga_jual FROM `barang` ORDER BY nama_barang');
$supplier = $connect->query('SELECT id, nama_supplier FROM `supplier` ORDER BY nama_supplier');
$customer = $connect->query('SELECT id, nama_customer FROM `customer` ORDER BY nama_customer');
$riwayat = $connect->query('SELECT t.*, b.kode_barang, b.nama_barang, b.satuan_kecil, u.username FROM `transaksi` t JOIN `barang` b ON b.id=t.barang_id LEFT JOIN `user` u ON u.id=t.user_id ORDER BY t.tanggal DESC, t.id DESC');
?>
<h3>Transaksi Barang Masuk dan Keluar</h3>
<?php if (isset($_GET['status'], $_GET['msg'])): ?>
<div class="alert alert-<?php echo $_GET['status'] === 'success' ? 'success' : 'danger'; ?>"><?php echo htmlspecialchars($_GET['msg']); ?></div>
<?php endif; ?>
<div class="card border-0 shadow-sm mb-4"><div class="card-body">
<form method="post" action="pages/transaksi_action.php" class="row g-3">
<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['transaction_csrf']; ?>">
<div class="col-md-3"><label class="form-label">Jenis Transaksi</label><select class="form-select" id="jenis-transaksi" name="jenis" required><option value="masuk">Barang Masuk</option><option value="keluar">Barang Keluar</option></select></div>
<div class="col-md-3"><label class="form-label">Tanggal</label><input type="datetime-local" class="form-control" name="tanggal" value="<?php echo date('Y-m-d\TH:i'); ?>" required></div>
<div class="col-md-3"><label class="form-label">Barang</label><select class="form-select" id="barang-transaksi" name="barang_id" required><option value="">Pilih barang</option><?php while ($row = $barang->fetch_assoc()) echo '<option value="'.(int)$row['id'].'" data-harga-beli="'.htmlspecialchars($row['harga_beli'], ENT_QUOTES, 'UTF-8').'" data-harga-jual="'.htmlspecialchars($row['harga_jual'], ENT_QUOTES, 'UTF-8').'">'.htmlspecialchars($row['kode_barang'].' - '.$row['nama_barang'].' (stok '.$row['stok_tersedia'].' '.$row['satuan_kecil'].')').'</option>'; ?></select></div>
<div class="col-md-3"><label class="form-label">Jumlah</label><input type="number" min="1" class="form-control" id="jumlah-transaksi" name="jumlah" required></div>
<div class="col-md-6"><label class="form-label" for="harga-satuan-preview">Harga Satuan</label><div class="input-group"><span class="input-group-text">Rp</span><input type="text" class="form-control" id="harga-satuan-preview" readonly placeholder="Pilih barang"><span class="input-group-text" id="jenis-harga-label">Harga beli</span></div></div>
<div class="col-md-6"><label class="form-label" for="total-harga-preview">Perkiraan Total</label><div class="input-group"><span class="input-group-text">Rp</span><input type="text" class="form-control" id="total-harga-preview" readonly placeholder="Pilih barang dan masukkan jumlah"></div></div>
<div class="col-md-6"><label class="form-label">Supplier <span class="text-muted">(khusus barang masuk)</span></label><select class="form-select" name="supplier_id"><option value="">Tidak dipilih</option><?php while ($row = $supplier->fetch_assoc()) echo '<option value="'.(int)$row['id'].'">'.htmlspecialchars($row['nama_supplier']).'</option>'; ?></select></div>
<div class="col-md-6"><label class="form-label">Customer <span class="text-muted">(khusus barang keluar)</span></label><select class="form-select" name="customer_id"><option value="">Tidak dipilih</option><?php while ($row = $customer->fetch_assoc()) echo '<option value="'.(int)$row['id'].'">'.htmlspecialchars($row['nama_customer']).'</option>'; ?></select></div>
<div class="col-12"><label class="form-label">Keterangan</label><textarea class="form-control" name="keterangan" rows="2"></textarea></div>
<div class="col-12"><button class="btn btn-primary">Simpan Transaksi</button></div>
</form></div></div>
<div class="card border-0 shadow-sm"><div class="card-header bg-dark text-white"><h5 class="mb-0">Riwayat Transaksi</h5></div><div class="table-responsive"><table class="table table-striped table-bordered mb-0">
<thead class="table-light"><tr><th>No.</th><th>Tanggal</th><th>Jenis</th><th>Barang</th><th>Jumlah</th><th class="text-end">Harga Satuan</th><th class="text-end">Total</th><th>User</th><th>Keterangan</th></tr></thead><tbody>
<?php if ($riwayat && $riwayat->num_rows): while ($row = $riwayat->fetch_assoc()): ?>
<tr><td><?php echo htmlspecialchars($row['no_transaksi']); ?></td><td><?php echo htmlspecialchars($row['tanggal']); ?></td><td><span class="badge <?php echo $row['jenis'] === 'masuk' ? 'bg-success' : 'bg-danger'; ?>"><?php echo ucfirst($row['jenis']); ?></span></td><td><?php echo htmlspecialchars($row['kode_barang'].' - '.$row['nama_barang']); ?></td><td><?php echo (int)$row['jumlah'].' '.htmlspecialchars($row['satuan_kecil']); ?></td><td class="text-end"><?php echo $row['harga_satuan'] === null ? '<span class="text-muted">Belum dicatat</span>' : 'Rp '.number_format((float) $row['harga_satuan'], 2, ',', '.'); ?></td><td class="text-end"><?php echo $row['harga_satuan'] === null ? '<span class="text-muted">-</span>' : 'Rp '.number_format((float) $row['harga_satuan'] * (int) $row['jumlah'], 2, ',', '.'); ?></td><td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td><td><?php echo htmlspecialchars($row['keterangan'] ?? ''); ?></td></tr>
<?php endwhile; else: ?><tr><td colspan="9" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif; ?>
</tbody></table></div></div>
<script>
(() => {
    const typeInput = document.getElementById('jenis-transaksi');
    const itemInput = document.getElementById('barang-transaksi');
    const quantityInput = document.getElementById('jumlah-transaksi');
    const pricePreview = document.getElementById('harga-satuan-preview');
    const totalPreview = document.getElementById('total-harga-preview');
    const priceTypeLabel = document.getElementById('jenis-harga-label');
    const formatCurrency = new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    function updatePricePreview() {
        const selectedItem = itemInput.options[itemInput.selectedIndex];
        const priceValue = typeInput.value === 'masuk' ? selectedItem.dataset.hargaBeli : selectedItem.dataset.hargaJual;
        const price = Number(priceValue);
        const quantity = Number(quantityInput.value);
        priceTypeLabel.textContent = typeInput.value === 'masuk' ? 'Harga beli' : 'Harga jual';
        pricePreview.value = Number.isFinite(price) ? formatCurrency.format(price) : '';
        totalPreview.value = Number.isFinite(price) && Number.isInteger(quantity) && quantity > 0
            ? formatCurrency.format(price * quantity)
            : '';
    }

    typeInput.addEventListener('change', updatePricePreview);
    itemInput.addEventListener('change', updatePricePreview);
    quantityInput.addEventListener('input', updatePricePreview);
})();
</script>

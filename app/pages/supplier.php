<?php
if (!isset($connect)) require_once __DIR__ . '/../../config/connect.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if ((int) ($_SESSION['level'] ?? 0) < 2) { echo '<div class="alert alert-warning">Hanya admin yang dapat mengelola supplier.</div>'; return; }
if (empty($_SESSION['partner_csrf'])) $_SESSION['partner_csrf'] = bin2hex(random_bytes(32));
$edit = null;
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
if ($editId) { $s = $connect->prepare('SELECT * FROM `supplier` WHERE id=?'); $s->bind_param('i', $editId); $s->execute(); $edit = $s->get_result()->fetch_assoc(); }
$rows = $connect->query('SELECT * FROM `supplier` ORDER BY nama_supplier');
?>
<h3>Data Supplier</h3>
<?php if (isset($_GET['msg'])): ?><div class="alert alert-<?php echo $_GET['status'] === 'success' ? 'success' : 'danger'; ?>"><?php echo htmlspecialchars($_GET['msg']); ?></div><?php endif; ?>
<div class="card shadow-sm border-0 mb-4"><div class="card-body">
<form method="post" action="pages/partner_action.php" class="row g-3">
<input type="hidden" name="jenis" value="supplier"><input type="hidden" name="csrf_token" value="<?php echo $_SESSION['partner_csrf']; ?>"><input type="hidden" name="aksi" value="simpan">
<?php if ($edit): ?><input type="hidden" name="id" value="<?php echo (int) $edit['id']; ?>"><?php endif; ?>
<div class="col-md-4"><label class="form-label">Kode</label><input class="form-control" name="kode" required value="<?php echo htmlspecialchars($edit['kode_supplier'] ?? ''); ?>"></div>
<div class="col-md-8"><label class="form-label">Nama Supplier</label><input class="form-control" name="nama" required value="<?php echo htmlspecialchars($edit['nama_supplier'] ?? ''); ?>"></div>
<div class="col-md-6"><label class="form-label">No. HP</label><input class="form-control" name="no_hp" value="<?php echo htmlspecialchars($edit['no_hp'] ?? ''); ?>"></div>
<div class="col-md-6"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($edit['email'] ?? ''); ?>"></div>
<div class="col-12"><label class="form-label">Alamat</label><textarea class="form-control" name="alamat" rows="2"><?php echo htmlspecialchars($edit['alamat'] ?? ''); ?></textarea></div>
<div class="col-12"><button class="btn btn-primary"><?php echo $edit ? 'Simpan Perubahan' : 'Tambah Supplier'; ?></button></div>
</form></div></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-striped table-bordered mb-0">
<thead class="table-dark"><tr><th>Kode</th><th>Nama</th><th>No. HP</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr></thead><tbody>
<?php if ($rows && $rows->num_rows): while ($row = $rows->fetch_assoc()):
?>
<tr>
<td><?php echo htmlspecialchars($row['kode_supplier']); ?></td>
<td><?php echo htmlspecialchars($row['nama_supplier']); ?></td>
<td><?php echo htmlspecialchars($row['no_hp']); ?></td>
<td><?php echo htmlspecialchars($row['email']); ?></td>
<td><?php echo htmlspecialchars($row['alamat']); ?></td>
<td class="text-nowrap">
<a class="btn btn-sm btn-outline-primary" href="dashboard.php?p=supplier&edit=<?php echo (int) $row['id']; ?>">Ubah</a>
<form method="post" action="pages/partner_action.php" class="d-inline" onsubmit="return confirm('Hapus supplier ini?');">
<input type="hidden" name="jenis" value="supplier"><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>"><input type="hidden" name="csrf_token" value="<?php echo $_SESSION['partner_csrf']; ?>">
<button class="btn btn-sm btn-outline-danger">Hapus</button>
</form></td>
</tr>
<?php endwhile; else: ?><tr><td colspan="6" class="text-center text-muted py-4">Belum ada supplier.</td></tr><?php endif; ?>
</tbody></table></div></div>

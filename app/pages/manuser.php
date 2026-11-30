<?php
require_once __DIR__ . '/../../config/connect.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if ((int) ($_SESSION['level'] ?? 0) < 3) {
    echo '<div class="alert alert-warning">Hanya Super Admin yang dapat mengelola user.</div>';
    return;
}

if (empty($_SESSION['user_csrf_token'])) {
    $_SESSION['user_csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['user_csrf_token'];
$users = $connect->query('SELECT id, level, username, nama_lengkap, nim, email, aktif, hapus FROM `user` ORDER BY nama_lengkap');
?>
<h3>Manajemen User</h3>
<p class="text-muted">Kelola status aktif dan level akses akun pengguna.</p>

<?php if (isset($_GET['status'], $_GET['msg'])): ?>
<div class="alert alert-<?php echo $_GET['status'] === 'success' ? 'success' : 'danger'; ?>">
    <?php echo htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8'); ?>
</div>
<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-bordered mb-0 align-middle">
            <thead class="table-dark text-center">
                <tr><th>Username</th><th>Nama</th><th>NIM</th><th>Email</th><th>Level</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php if ($users && $users->num_rows): ?>
                <?php while ($row = $users->fetch_assoc()):
                    $roleName = [1 => 'User', 2 => 'Admin', 3 => 'Super Admin'][(int) $row['level']] ?? 'Tidak diketahui';
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                    <td><?php echo htmlspecialchars($row['nim']); ?></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td>
                        <form method="post" action="pages/user_action.php" class="d-flex gap-1">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                            <input type="hidden" name="aksi" value="level">
                            <select name="level" class="form-select form-select-sm">
                                <option value="1" <?php echo (int) $row['level'] === 1 ? 'selected' : ''; ?>>User</option>
                                <option value="2" <?php echo (int) $row['level'] === 2 ? 'selected' : ''; ?>>Admin</option>
                                <option value="3" <?php echo (int) $row['level'] === 3 ? 'selected' : ''; ?>>Super Admin</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Simpan</button>
                        </form>
                    </td>
                    <td class="text-center"><?php echo (int) $row['aktif'] === 1 && (int) $row['hapus'] === 0 ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>'; ?></td>
                    <td class="text-center">
                        <form method="post" action="pages/user_action.php" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo $csrf; ?>">
                            <input type="hidden" name="id" value="<?php echo (int) $row['id']; ?>">
                            <input type="hidden" name="aksi" value="<?php echo (int) $row['aktif'] === 1 ? 'nonaktif' : 'aktif'; ?>">
                            <button class="btn btn-sm <?php echo (int) $row['aktif'] === 1 ? 'btn-outline-danger' : 'btn-outline-success'; ?>" <?php echo (int) $row['id'] === (int) $_SESSION['user_id'] ? 'disabled' : ''; ?>>
                                <?php echo (int) $row['aktif'] === 1 ? 'Nonaktifkan' : 'Aktifkan'; ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data user.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$dashboard_summary = $connect->query(
    'SELECT
        (SELECT COUNT(*) FROM `barang`) AS total_barang,
        (SELECT COALESCE(SUM(stok_tersedia), 0) FROM `barang`) AS total_stok,
        (SELECT COUNT(*) FROM `kategori`) AS total_kategori,
        (SELECT COUNT(*) FROM `transaksi` WHERE tanggal >= CURDATE() AND tanggal < CURDATE() + INTERVAL 1 DAY) AS transaksi_hari_ini'
)->fetch_assoc();
?>

<section class="welcome-panel">
    <div class="welcome-copy">
        <p class="eyebrow">Ruang kerja inventory</p>
        <h2>Selamat datang, <?php echo htmlspecialchars((string) ($get['nama'] ?: $get['user']), ENT_QUOTES, 'UTF-8'); ?>.</h2>
        <p>Kelola barang, transaksi, dan mitra bisnis dalam satu tempat yang tertata. Pilih aktivitas untuk mulai bekerja.</p>
    </div>
    <div class="welcome-chip">Semua operasional, lebih teratur</div>
</section>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <article class="card stat-card h-100">
            <div class="card-body">
                <span class="stat-icon stat-icon-blue" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 7 8 4v10l-8-4V7Zm16 0-8 4v10l8-4V7Z"/></svg>
                </span>
                <p class="stat-label">Total barang</p>
                <p class="stat-value"><?php echo number_format((int) $dashboard_summary['total_barang']); ?></p>
                <p class="stat-note">Item terdaftar</p>
            </div>
        </article>
    </div>
    <div class="col-6 col-xl-3">
        <article class="card stat-card h-100">
            <div class="card-body">
                <span class="stat-icon stat-icon-violet" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h16"/><path d="m7 15 4-4 3 2 5-6"/></svg>
                </span>
                <p class="stat-label">Stok tersedia</p>
                <p class="stat-value"><?php echo number_format((int) $dashboard_summary['total_stok']); ?></p>
                <p class="stat-note">Unit di seluruh barang</p>
            </div>
        </article>
    </div>
    <div class="col-6 col-xl-3">
        <article class="card stat-card h-100">
            <div class="card-body">
                <span class="stat-icon stat-icon-amber" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M20 13 13 20a2 2 0 0 1-3 0l-6-6V4h10l6 6a2 2 0 0 1 0 3Z"/><circle cx="8.5" cy="8.5" r="1"/></svg>
                </span>
                <p class="stat-label">Kategori</p>
                <p class="stat-value"><?php echo number_format((int) $dashboard_summary['total_kategori']); ?></p>
                <p class="stat-note">Kelompok inventaris</p>
            </div>
        </article>
    </div>
    <div class="col-6 col-xl-3">
        <article class="card stat-card h-100">
            <div class="card-body">
                <span class="stat-icon stat-icon-green" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><path d="M12 5v14m-6-6 6 6 6-6"/><path d="M5 5h14"/></svg>
                </span>
                <p class="stat-label">Transaksi hari ini</p>
                <p class="stat-value"><?php echo number_format((int) $dashboard_summary['transaksi_hari_ini']); ?></p>
                <p class="stat-note">Barang masuk dan keluar</p>
            </div>
        </article>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-6 col-xl-4">
        <a class="card h-100 text-decoration-none" href="dashboard.php?p=barang">
            <div class="card-body">
                <span class="brand-mark mb-3" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 7 8 4v10l-8-4V7Zm16 0-8 4v10l8-4V7Z"/></svg>
                </span>
                <h5 class="mb-2">Kelola barang</h5>
                <p class="mb-0 text-muted">Perbarui katalog barang, satuan, dan kategori inventaris.</p>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-4">
        <a class="card h-100 text-decoration-none" href="dashboard.php?p=transaksi">
            <div class="card-body">
                <span class="brand-mark brand-mark-violet mb-3" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14m-6-6 6 6 6-6"/><path d="M5 5h14"/></svg>
                </span>
                <h5 class="mb-2">Catat transaksi</h5>
                <p class="mb-0 text-muted">Rekam pergerakan barang masuk dan keluar dengan mudah.</p>
            </div>
        </a>
    </div>
    <div class="col-md-6 col-xl-4">
        <a class="card h-100 text-decoration-none" href="dashboard.php?p=laporan">
            <div class="card-body">
                <span class="brand-mark brand-mark-green mb-3" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5m0 14h16"/><path d="m7 15 4-4 3 2 5-6"/></svg>
                </span>
                <h5 class="mb-2">Lihat laporan</h5>
                <p class="mb-0 text-muted">Tinjau ringkasan stok dan riwayat mutasi transaksi.</p>
            </div>
        </a>
    </div>
</div>

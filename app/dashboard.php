<?php

  session_start();
  require_once __DIR__ . '/../config/connect.php';

  if (!isset($_SESSION['username'])) {
      header('Location: ../public/index.php?status=warning&msg=' . urlencode('Silakan login terlebih dahulu!'));
      exit;
  }

  $get = [
    'user' => $_SESSION['username'] ?? '',
    'level' => $_SESSION['level'] ?? '',
    'nim' => $_SESSION['nim'] ?? '',
    'nama' => $_SESSION['nama'] ?? '',
    'email' => $_SESSION['email'] ?? '',
    'foto' => $_SESSION['foto'] ?? ''
  ];

$requested_page = $_GET['p'] ?? $_GET['P'] ?? '';
$page_titles = [
  'kategori' => 'Kategori Barang',
  'barang' => 'Data Barang',
  'user_verification' => 'Verifikasi Pengguna',
  'supplier' => 'Data Supplier',
  'customer' => 'Data Customer',
  'manuser' => 'Manajemen Pengguna',
  'transaksi' => 'Transaksi Barang',
  'laporan' => 'Laporan'
];
$header_title = $page_titles[$requested_page] ?? 'Ringkasan';
$profile_name = trim((string) ($get['nama'] ?: $get['user']));
$profile_initial = strtoupper(substr($profile_name, 0, 1));
$level_names = [1 => 'Pengguna', 2 => 'Admin', 3 => 'Super Admin'];
$profile_level = $level_names[(int) $get['level']] ?? 'Pengguna';

?>

<!DOCTYPE html>
<html lang="id">
<head>
  <title><?php echo htmlspecialchars($header_title, ENT_QUOTES, 'UTF-8'); ?> · Inventory Workspace</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/png" href="../assets/images/ks.png">
  <link rel="shortcut icon" type="image/png" href="../assets/images/ks.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/style.css?v=<?php echo filemtime(__DIR__ . '/../css/style.css'); ?>">
</head>
<body class="app-shell">
  <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
  <aside class="app-sidebar" id="appSidebar" aria-label="Navigasi utama">
    <a class="brand-lockup" href="dashboard.php">
      <span class="brand-mark brand-logo" aria-hidden="true">
        <img src="../assets/images/ks.png" alt="">
      </span>
      <span><strong>Stockroom</strong><small>Inventory workspace</small></span>
    </a>

    <p class="sidebar-label">Workspace</p>
    <nav class="sidebar-nav">
      <a href="dashboard.php" class="<?php echo $requested_page === '' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg></span><span>Overview</span>
      </a>
      <a href="dashboard.php?p=barang" class="<?php echo $requested_page === 'barang' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 7 8 4v10l-8-4V7Zm16 0-8 4v10l8-4V7Z"/></svg></span><span>Data Barang</span>
      </a>
      <a href="dashboard.php?p=kategori" class="<?php echo $requested_page === 'kategori' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M20 13 13 20a2 2 0 0 1-3 0l-6-6V4h10l6 6a2 2 0 0 1 0 3Z"/><circle cx="8.5" cy="8.5" r="1"/></svg></span><span>Kategori</span>
      </a>
      <a href="dashboard.php?p=transaksi" class="<?php echo $requested_page === 'transaksi' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M12 5v14m-6-6 6 6 6-6"/><path d="M5 5h14"/></svg></span><span>Transaksi</span>
      </a>
      <a href="dashboard.php?p=laporan" class="<?php echo $requested_page === 'laporan' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M4 19V5m0 14h16"/><path d="m7 15 4-4 3 2 5-6"/></svg></span><span>Laporan</span>
      </a>
    </nav>

    <p class="sidebar-label mt-4">Direktori</p>
    <nav class="sidebar-nav">
      <a href="dashboard.php?p=supplier" class="<?php echo $requested_page === 'supplier' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M3 21V8l9-5 9 5v13"/><path d="M9 21v-7h6v7M3 10h18"/></svg></span><span>Supplier</span>
      </a>
      <a href="dashboard.php?p=customer" class="<?php echo $requested_page === 'customer' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1m2-12a3 3 0 0 1 0 6m1 2a5 5 0 0 1 3 4v1"/></svg></span><span>Customer</span>
      </a>
      <a href="dashboard.php?p=user_verification" class="<?php echo $requested_page === 'user_verification' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 11-3m2 1 2 2 4-4"/></svg></span><span>Verifikasi User</span>
      </a>
      <a href="dashboard.php?p=manuser" class="<?php echo $requested_page === 'manuser' ? 'active' : ''; ?>">
        <span class="nav-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"/><path d="M5 20v-1a7 7 0 0 1 14 0v1m-2-15 1 1m1 4h2"/></svg></span><span>Manajemen User</span>
      </a>
    </nav>

    <div class="sidebar-spacer"></div>
    <?php
      $username = $_SESSION['username'] ?? '';
      $level = $_SESSION['level'] ?? 0;
      $profile = $connect->prepare('SELECT username, level, nim, nama_lengkap, email FROM `user` WHERE level = ? AND username = ?');
      $profile->bind_param('is', $level, $username);
      $profile->execute();
      $result = $profile->get_result();

      if ($row = $result->fetch_assoc()) {
          $get['user'] = $row['username'];
          $get['level'] = $row['level'];
          $get['nim'] = $row['nim'];
          $get['nama'] = $row['nama_lengkap'];
          $get['email'] = $row['email'];
          $get['foto'] = $row['foto'] ?? '../assets/images/default.jpg';
      }
      $profile_name = trim((string) ($get['nama'] ?: $get['user']));
      $profile_initial = strtoupper(substr($profile_name, 0, 1));
      $profile_level = $level_names[(int) $get['level']] ?? 'Pengguna';
    ?>
    <div class="profile-mini">
      <span class="profile-avatar">
        <?php if (!empty($get['foto'])): ?>
          <img src="<?php echo htmlspecialchars($get['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
        <?php else: ?>
          <?php echo htmlspecialchars($profile_initial, ENT_QUOTES, 'UTF-8'); ?>
        <?php endif; ?>
      </span>
      <span class="profile-mini-copy">
        <strong><?php echo htmlspecialchars($profile_name, ENT_QUOTES, 'UTF-8'); ?></strong>
        <small><?php echo htmlspecialchars($profile_level, ENT_QUOTES, 'UTF-8'); ?></small>
      </span>
    </div>
    <a class="sidebar-logout" href="../logout.php">
      <span class="nav-icon"><svg viewBox="0 0 24 24"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg></span><span>Keluar</span>
    </a>
  </aside>

  <main class="app-main">
    <header class="app-topbar">
      <div class="topbar-heading">
        <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Buka navigasi" aria-expanded="false">
          <svg viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div>
          <h1><?php echo htmlspecialchars($header_title, ENT_QUOTES, 'UTF-8'); ?></h1>
          <p>Ruang kerja inventory Anda</p>
        </div>
      </div>
      <div class="dropdown">
        <button class="topbar-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <span class="profile-avatar">
            <?php if (!empty($get['foto'])): ?>
              <img src="<?php echo htmlspecialchars($get['foto'], ENT_QUOTES, 'UTF-8'); ?>" alt="">
            <?php else: ?>
              <?php echo htmlspecialchars($profile_initial, ENT_QUOTES, 'UTF-8'); ?>
            <?php endif; ?>
          </span>
          <span class="topbar-user-copy">
            <strong><?php echo htmlspecialchars($profile_name, ENT_QUOTES, 'UTF-8'); ?></strong>
            <small><?php echo htmlspecialchars($profile_level, ENT_QUOTES, 'UTF-8'); ?></small>
          </span>
        </button>
        <div class="dropdown-menu dropdown-menu-end profile-dropdown">
          <p class="profile-dropdown-title">Informasi akun</p>
          <div class="profile-detail"><span>Username</span><strong><?php echo htmlspecialchars((string) $get['user'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
          <div class="profile-detail"><span>NIM</span><strong><?php echo htmlspecialchars((string) $get['nim'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
          <div class="profile-detail"><span>Email</span><strong><?php echo htmlspecialchars((string) $get['email'], ENT_QUOTES, 'UTF-8'); ?></strong></div>
          <a class="dropdown-item profile-signout" href="../logout.php">Keluar dari akun</a>
        </div>
      </div>
    </header>

    <section class="app-content">
      <?php 
        $pages_dir = 'pages';
        $p = $_GET['p'] ?? $_GET['P'] ?? '';

        if (!empty($p)) {
          if (is_dir($pages_dir)) {
            $pages = scandir($pages_dir, 0);
            unset($pages[0], $pages[1]);
            if (in_array($p . '.php', $pages)) {
              include($pages_dir . '/' . $p . '.php');
            } elseif (file_exists('../' . $p . '.php')) {
              include('../' . $p . '.php');
            } elseif (file_exists($p . '.php')) {
              include($p . '.php');
            } else {
              echo "<p>Halaman tidak ditemukan</p>";
            }
          } else {
            if (file_exists($p . '.php')) {
              include($p . '.php');
            } elseif (file_exists('../' . $p . '.php')) {
              include('../' . $p . '.php');
            } else {
              echo "<p>Halaman tidak ditemukan</p>";
            }
          }
        } else {
          if (file_exists('home.php')) {
            include('home.php');
          } else {
            echo "<h2>Selamat Datang</h2><p>Selamat Datang di Aplikasi Inventory</p>";
          }
        }
      ?>
    </section>
    <footer class="app-footer">Stockroom <span aria-hidden="true">·</span> Inventory workspace</footer>
  </main>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function () {
      const toggle = document.getElementById('sidebarToggle');
      const backdrop = document.getElementById('sidebarBackdrop');
      if (!toggle || !backdrop) return;

      function closeSidebar() {
        document.body.classList.remove('sidebar-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.setAttribute('aria-label', 'Buka navigasi');
      }

      toggle.addEventListener('click', function () {
        if (window.innerWidth < 992) {
          const isOpen = document.body.classList.toggle('sidebar-open');
          toggle.setAttribute('aria-expanded', String(isOpen));
          toggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');
        } else {
          document.body.classList.toggle('sidebar-collapsed');
        }
      });

      backdrop.addEventListener('click', closeSidebar);
      document.querySelectorAll('.sidebar-nav a, .sidebar-logout').forEach(function (link) {
        link.addEventListener('click', closeSidebar);
      });
      window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) closeSidebar();
      });
    }());
  </script>
</body>
</html>
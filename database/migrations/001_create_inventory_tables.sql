USE `dbs3alatih`;

CREATE TABLE IF NOT EXISTS `kategori` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_kategori` VARCHAR(30) NOT NULL UNIQUE,
    `nama_kategori` VARCHAR(100) NOT NULL,
    `keterangan` TEXT DEFAULT NULL,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `barang` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kategori_id` INT UNSIGNED NOT NULL,
    `kode_barang` VARCHAR(30) NOT NULL UNIQUE,
    `nama_barang` VARCHAR(150) NOT NULL,
    `satuan_kecil` VARCHAR(30) NOT NULL,
    `harga_beli` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `harga_jual` DECIMAL(15,2) NOT NULL DEFAULT 0,
    `keterangan` TEXT DEFAULT NULL,
    `stok_tersedia` INT NOT NULL DEFAULT 0,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diperbarui_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_barang_kategori_id` (`kategori_id`),
    CONSTRAINT `fk_barang_kategori`
        FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @kolom_stok = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'barang'
      AND column_name = 'stok_tersedia'
);
SET @sql_stok = IF(
    @kolom_stok = 0,
    'ALTER TABLE `barang` ADD COLUMN `stok_tersedia` INT NOT NULL DEFAULT 0 AFTER `keterangan`',
    'SELECT 1'
);
PREPARE statement_stok FROM @sql_stok;
EXECUTE statement_stok;
DEALLOCATE PREPARE statement_stok;

SET @kolom_harga_beli = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'barang'
      AND column_name = 'harga_beli'
);
SET @sql_harga_beli = IF(
    @kolom_harga_beli = 0,
    'ALTER TABLE `barang` ADD COLUMN `harga_beli` DECIMAL(15,2) NOT NULL DEFAULT 0 AFTER `satuan_kecil`',
    'SELECT 1'
);
PREPARE statement_harga_beli FROM @sql_harga_beli;
EXECUTE statement_harga_beli;
DEALLOCATE PREPARE statement_harga_beli;

SET @kolom_harga_jual = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'barang'
      AND column_name = 'harga_jual'
);
SET @sql_harga_jual = IF(
    @kolom_harga_jual = 0,
    'ALTER TABLE `barang` ADD COLUMN `harga_jual` DECIMAL(15,2) NOT NULL DEFAULT 0 AFTER `harga_beli`',
    'SELECT 1'
);
PREPARE statement_harga_jual FROM @sql_harga_jual;
EXECUTE statement_harga_jual;
DEALLOCATE PREPARE statement_harga_jual;

CREATE TABLE IF NOT EXISTS `supplier` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_supplier` VARCHAR(30) NOT NULL UNIQUE,
    `nama_supplier` VARCHAR(150) NOT NULL,
    `no_hp` VARCHAR(20) DEFAULT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `alamat` TEXT DEFAULT NULL,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `customer` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `kode_customer` VARCHAR(30) NOT NULL UNIQUE,
    `nama_customer` VARCHAR(150) NOT NULL,
    `no_hp` VARCHAR(20) DEFAULT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `alamat` TEXT DEFAULT NULL,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `transaksi` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `no_transaksi` VARCHAR(40) NOT NULL UNIQUE,
    `jenis` ENUM('masuk','keluar') NOT NULL,
    `tanggal` DATETIME NOT NULL,
    `barang_id` INT UNSIGNED NOT NULL,
    `jumlah` INT NOT NULL,
    `harga_satuan` DECIMAL(15,2) DEFAULT NULL,
    `supplier_id` INT UNSIGNED DEFAULT NULL,
    `customer_id` INT UNSIGNED DEFAULT NULL,
    `keterangan` TEXT DEFAULT NULL,
    `user_id` INT DEFAULT NULL,
    `dibuat_pada` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_transaksi_barang` FOREIGN KEY (`barang_id`) REFERENCES `barang` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_transaksi_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `supplier` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_transaksi_customer` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT `fk_transaksi_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @kolom_harga_satuan = (
    SELECT COUNT(*)
    FROM information_schema.columns
    WHERE table_schema = DATABASE()
      AND table_name = 'transaksi'
      AND column_name = 'harga_satuan'
);
SET @sql_harga_satuan = IF(
    @kolom_harga_satuan = 0,
    'ALTER TABLE `transaksi` ADD COLUMN `harga_satuan` DECIMAL(15,2) DEFAULT NULL AFTER `jumlah`',
    'SELECT 1'
);
PREPARE statement_harga_satuan FROM @sql_harga_satuan;
EXECUTE statement_harga_satuan;
DEALLOCATE PREPARE statement_harga_satuan;

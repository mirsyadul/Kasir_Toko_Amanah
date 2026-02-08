-- =====================================
-- DATABASE KASIR TOKO AMANAH
-- =====================================

-- =====================
-- TABEL USERS
-- =====================
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(255) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','petugas','user') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- =====================
-- TABEL PELANGGAN
-- =====================
CREATE TABLE `pelanggan` (
  `PelangganID` INT AUTO_INCREMENT PRIMARY KEY,
  `NamaPelanggan` VARCHAR(255) NOT NULL,
  `Alamat` TEXT,
  `NomorTelepon` VARCHAR(20)
) ENGINE=InnoDB;


-- =====================
-- TABEL PRODUK
-- =====================
CREATE TABLE `produk` (
  `ProdukID` INT AUTO_INCREMENT PRIMARY KEY,
  `NamaProduk` VARCHAR(255) NOT NULL,
  `Harga` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `Stok` INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;


-- =====================
-- TABEL PENJUALAN
-- =====================
CREATE TABLE `penjualan` (
  `PenjualanID` INT AUTO_INCREMENT PRIMARY KEY,
  `TanggalPenjualan` DATE NOT NULL,
  `TotalHarga` DECIMAL(10,2) NOT NULL DEFAULT 0,
  `PelangganID` INT NOT NULL,
  `UserID` INT NOT NULL,

  INDEX (`PelangganID`),
  INDEX (`UserID`),

  CONSTRAINT `fk_penjualan_pelanggan`
    FOREIGN KEY (`PelangganID`)
    REFERENCES `pelanggan` (`PelangganID`)
    ON DELETE CASCADE,

  CONSTRAINT `fk_penjualan_user`
    FOREIGN KEY (`UserID`)
    REFERENCES `users` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB;


-- =====================
-- TABEL DETAIL PENJUALAN
-- =====================
CREATE TABLE `detailpenjualan` (
  `DetailID` INT AUTO_INCREMENT PRIMARY KEY,
  `PenjualanID` INT NOT NULL,
  `ProdukID` INT NOT NULL,
  `JumlahProduk` INT NOT NULL,
  `Subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0,

  INDEX (`PenjualanID`),
  INDEX (`ProdukID`),

  CONSTRAINT `fk_detail_penjualan`
    FOREIGN KEY (`PenjualanID`)
    REFERENCES `penjualan` (`PenjualanID`)
    ON DELETE CASCADE,

  CONSTRAINT `fk_detail_produk`
    FOREIGN KEY (`ProdukID`)
    REFERENCES `produk` (`ProdukID`)
    ON DELETE CASCADE
) ENGINE=InnoDB;


-- =====================
-- DATA DEFAULT USERS
-- =====================
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
(1, 'admin', '$2y$10$ybJxtYHwSClgesEpckEY.ewDp9Uk.N.7vOJNq3Ok7qtuor1YHqgj2', 'admin'), -- password: admin123
(2, 'petugas1', '$2y$10$sR19txUvr/ln3o0XOPx8cuDzXLFF./MjYnxluvA4gWQkkVDqU8FgO', 'petugas'); -- password: petugas123


-- =====================
-- TRIGGER
-- =====================
DELIMITER $$

CREATE TRIGGER `hapus_penjualan_jika_detail_kosong`
AFTER DELETE ON `detailpenjualan`
FOR EACH ROW
BEGIN
    DELETE FROM `penjualan`
    WHERE `PenjualanID` = OLD.`PenjualanID`
    AND NOT EXISTS (
        SELECT 1 FROM `detailpenjualan`
        WHERE `PenjualanID` = OLD.`PenjualanID`
    );
END$$

DELIMITER ;

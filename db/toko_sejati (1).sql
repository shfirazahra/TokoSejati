-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 15, 2022 at 01:54 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.0.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `toko_sejati`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_menu`
--

CREATE TABLE `admin_menu` (
  `id` int(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `url` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_menu`
--

INSERT INTO `admin_menu` (`id`, `nama`, `harga`, `url`) VALUES
(1, 'Wardah Colorfit Velvet Matte Lip', 32000, 'admin_menu');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `harga` int(11) NOT NULL,
  `satuan` int(20) NOT NULL,
  `gambar` int(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(20) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `as_id` int(30) NOT NULL,
  `gambar` varchar(20) NOT NULL,
  `date_created` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `email`, `password`, `as_id`, `gambar`, `date_created`) VALUES
(1, 'Shafira Zahra', 'shafira.zahra999@gmail.com', '$2y$10$wzDMPjYWmXbwWbGeW1fSq.SL.J4LV2kUBVpE84OncUWrsuZQGZrJe', 1, 'user.png', 1657721084),
(2, 'Anna', 'anna123@gmail.com', '$2y$10$.OlQkReYh3RR93NPnW.5iu2V71UJVa1REHoz/1UwVqot9nsm2FQH.', 2, 'user.png', 1657810912);

-- --------------------------------------------------------

--
-- Table structure for table `web_barang`
--

CREATE TABLE `web_barang` (
  `kode` char(10) NOT NULL,
  `merk` varchar(200) DEFAULT NULL,
  `kategori` char(30) DEFAULT NULL,
  `satuan` char(20) DEFAULT NULL,
  `hargabeli` double DEFAULT NULL,
  `diskonbeli` double DEFAULT NULL,
  `hargapokok` double DEFAULT NULL,
  `hargajual` double DEFAULT NULL,
  `diskonjual` double DEFAULT NULL,
  `stok` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `web_barang`
--

INSERT INTO `web_barang` (`kode`, `merk`, `kategori`, `satuan`, `hargabeli`, `diskonbeli`, `hargapokok`, `hargajual`, `diskonjual`, `stok`, `foto`, `deskripsi`) VALUES
('B001', 'Pixy \r\nGlowssential\r\ns Soft & \r\nBright Whip \r\nFoam', 'Pixy', 'Unit', 16400, 0, 16400, 16400, 0, 10, '1.png', NULL),
('B002', 'Emina Lip Mask', 'Emina', 'Unit', 32000, 0, 32000, 32000, 0, 11, 'Eminabeauty.jpg', NULL),
('B003', 'YOU Radiance Up Deep Moisturizing', 'YOU', 'Unit', 75000, 2, 125000, 125000, 0, 20, '6.jpg', NULL),
('B004', 'YOU Tone Up UV Elixir', 'YOU', 'Unit', NULL, NULL, NULL, 72000, 0, 4, '7.jpg', NULL),
('B005', 'Pixy Twin Blush', 'Pixy', 'Unit', NULL, NULL, NULL, 50000, 0, 3, '17.png', NULL),
('B006', 'Wardah Colorfit Velvet Matte Lip', 'Wardah', 'Unit', NULL, NULL, NULL, 67000, 0, 14, '14.jpg', NULL),
('B007', 'Emina Bright Stuff Face Toner', 'Emina', 'Unit', NULL, NULL, NULL, 26000, 0, 9, '4.jpeg', NULL),
('B008', 'Wardah Instaperfect Eyeliner', 'Wardah', 'unit', NULL, NULL, NULL, 94000, NULL, 15, '15.jpg', NULL),
('B009', 'Make Over Highlighter', 'Make Over', 'unit', NULL, NULL, NULL, 193000, NULL, 7, '16.jpg', NULL),
('B010', 'Make Over Cover Ultra Liquid Matte', 'Make Over', 'unit', NULL, NULL, NULL, 152000, NULL, 10, '19.jpg', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `web_kategori`
--

CREATE TABLE `web_kategori` (
  `id` int(11) NOT NULL,
  `kategori` char(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `web_kategori`
--

INSERT INTO `web_kategori` (`id`, `kategori`) VALUES
(1, 'Wardah'),
(2, 'Emina'),
(3, 'Pixy'),
(4, 'YOU'),
(5, 'Make Over');

-- --------------------------------------------------------

--
-- Table structure for table `web_order`
--

CREATE TABLE `web_order` (
  `trans_id` char(100) NOT NULL,
  `id_plg` char(20) DEFAULT NULL,
  `tgl_order` date DEFAULT NULL,
  `subtotal` double NOT NULL,
  `ongkir` double NOT NULL,
  `total_bayar` double DEFAULT NULL,
  `alamat_kirim` varchar(100) NOT NULL,
  `kota` varchar(30) NOT NULL,
  `provinsi` varchar(30) NOT NULL,
  `kodepos` varchar(20) NOT NULL,
  `metodebayar` varchar(200) NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `web_order`
--

INSERT INTO `web_order` (`trans_id`, `id_plg`, `tgl_order`, `subtotal`, `ongkir`, `total_bayar`, `alamat_kirim`, `kota`, `provinsi`, `kodepos`, `metodebayar`, `status`) VALUES
('4-15072022-015126', '4', '2022-07-15', 72000, 0, 72000, 'Asr Spoorland No 101 F RT 01 RW 02', 'Semarang Timur', 'Semarang', '50128', '1', 0),
('4-15072022-085757', '4', '2022-07-15', 50000, 0, 50000, 'Asr Spoorland No 101 F RT 01 RW 02', 'Semarang Timur', 'Semarang', '50128', '1', 0),
('4-15072022-092423', '4', '2022-07-15', 136000, 0, 136000, 'Asr Spoorland No 101 F RT 01 RW 02', 'Semarang Timur', 'Semarang', '50128', '1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `web_order_detail`
--

CREATE TABLE `web_order_detail` (
  `trans_id` char(100) NOT NULL DEFAULT '',
  `kode_brg` char(20) NOT NULL DEFAULT '',
  `harga_jual` double DEFAULT NULL,
  `qty` int(11) DEFAULT NULL,
  `bayar` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `web_order_detail`
--

INSERT INTO `web_order_detail` (`trans_id`, `kode_brg`, `harga_jual`, `qty`, `bayar`) VALUES
('4-15072022-015126', 'B004', 72000, 1, 72000),
('4-15072022-085757', 'B005', 50000, 1, 50000),
('4-15072022-092423', 'B002', 32000, 2, 64000),
('4-15072022-092423', 'B004', 72000, 1, 72000);

-- --------------------------------------------------------

--
-- Table structure for table `web_pelanggan`
--

CREATE TABLE `web_pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(200) DEFAULT NULL,
  `alamat` varchar(200) DEFAULT NULL,
  `kota` char(100) DEFAULT NULL,
  `provinsi` char(100) DEFAULT NULL,
  `kodepos` char(20) NOT NULL,
  `email` char(100) DEFAULT NULL,
  `telp` char(20) DEFAULT NULL,
  `userID` char(20) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `web_pelanggan`
--

INSERT INTO `web_pelanggan` (`id`, `nama`, `alamat`, `kota`, `provinsi`, `kodepos`, `email`, `telp`, `userID`, `PASSWORD`) VALUES
(4, '3', 'Asr Spoorland No 101 F RT 01 RW 02', 'Semarang Timur', 'Semarang', '50128', 'saferabright@gmail.com', '', '3', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_menu`
--
ALTER TABLE `admin_menu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_barang`
--
ALTER TABLE `web_barang`
  ADD PRIMARY KEY (`kode`);

--
-- Indexes for table `web_kategori`
--
ALTER TABLE `web_kategori`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `web_order`
--
ALTER TABLE `web_order`
  ADD PRIMARY KEY (`trans_id`);

--
-- Indexes for table `web_order_detail`
--
ALTER TABLE `web_order_detail`
  ADD PRIMARY KEY (`trans_id`,`kode_brg`);

--
-- Indexes for table `web_pelanggan`
--
ALTER TABLE `web_pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_menu`
--
ALTER TABLE `admin_menu`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `web_kategori`
--
ALTER TABLE `web_kategori`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `web_pelanggan`
--
ALTER TABLE `web_pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

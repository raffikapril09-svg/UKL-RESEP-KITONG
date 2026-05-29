-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2026 at 05:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `resep kitong`
--

-- --------------------------------------------------------

--
-- Table structure for table `favorit`
--

CREATE TABLE `favorit` (
  `id_favorit` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_resep` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorit`
--

INSERT INTO `favorit` (`id_favorit`, `id_user`, `id_resep`) VALUES
(4, 1, 8),
(5, 1, 9);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama_kategori`) VALUES
(0, ''),
(2, 'Makanan Berat'),
(3, 'Makanan Ringan'),
(4, 'Minuman');

-- --------------------------------------------------------

--
-- Table structure for table `keranjang`
--

CREATE TABLE `keranjang` (
  `id_keranjang` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_resep` int(11) NOT NULL,
  `jumlah` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pembelian`
--

CREATE TABLE `pembelian` (
  `id_pemebelian` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_resep` int(11) NOT NULL,
  `tanggal_pembelian` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pembelian`
--

INSERT INTO `pembelian` (`id_pemebelian`, `id_user`, `id_resep`, `tanggal_pembelian`) VALUES
(14, 1, 8, '2026-05-20'),
(15, 1, 10, '2026-05-20'),
(16, 1, 9, '2026-05-20'),
(17, 1, 8, '2026-05-20'),
(18, 1, 10, '2026-05-20'),
(19, 1, 10, '2026-05-20'),
(20, 1, 8, '2026-05-20'),
(21, 1, 10, '2026-05-20'),
(22, 1, 9, '2026-05-20'),
(23, 1, 8, '2026-05-20'),
(24, 1, 10, '2026-05-21'),
(25, 1, 9, '2026-05-21'),
(26, 1, 8, '2026-05-26'),
(27, 1, 8, '2026-05-26'),
(28, 1, 8, '2026-05-26'),
(29, 1, 9, '2026-05-26'),
(30, 1, 8, '2026-05-29'),
(31, 1, 10, '2026-05-29'),
(32, 1, 8, '2026-05-29');

-- --------------------------------------------------------

--
-- Table structure for table `resep`
--

CREATE TABLE `resep` (
  `id_resep` int(11) NOT NULL,
  `nama_makanan` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `harga` int(11) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `resep_lengkap` text NOT NULL,
  `cara_memasak` text NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `link_video` varchar(255) DEFAULT NULL,
  `rekomendasi_beli` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resep`
--

INSERT INTO `resep` (`id_resep`, `nama_makanan`, `deskripsi`, `harga`, `gambar`, `resep_lengkap`, `cara_memasak`, `id_kategori`, `id_admin`, `link_video`, `rekomendasi_beli`) VALUES
(8, 'Bakso', 'Bakso adalah makanan khas Indonesia yang terkenal dengan kuah kaldu sapi yang gurih dan hangat serta bola-bola daging bertekstur kenyal dan lembut. Rasanya gurih, sedikit asin, dan semakin nikmat saat ditambah saus, sambal, kecap, atau jeruk nipis. Bentuknya berupa bulatan daging berwarna cokelat keabu-abuan yang disajikan dalam mangkuk bersama mie, bihun, tahu, dan taburan bawang goreng serta daun seledri sehingga terlihat menggugah selera.', 5000, 'd5f5f9da41e253b585f254cb258255d9.jpg', 'Bahan-bahan\r\n- 500 gram daging sapi\r\n- 100 gram tepung tapioka\r\n- 4 siung bawang putih\r\n- 1 butir telur\r\n- 1 sdt garam\r\n- 1 sdt merica\r\n- Es batu secukupnya', 'Cara memasak:\r\n1. Haluskan daging sapi bersama bawang putih dan es batu.\r\n2. Tambahkan telur, garam, merica, dan tepung tapioka.\r\n3. Bentuk bulatan bakso lalu rebus hingga mengapung.\r\n4. Sajikan bersama kuah kaldu sapi dan mie.', 2, 5, 'https://www.youtube.com/shorts/8H0xDsQ4vmk?utm_source=chatgpt.com', 'Rekomendasi membeli bakso di Bakso Solo Pak Min Sidoarjo dengan kuah gurih dan bakso daging sapi asli.'),
(9, 'Dadar Gulung', 'Dadar Gulung adalah jajanan tradisional Indonesia yang memiliki kulit tipis berwarna hijau dengan tekstur lembut dan lentur. Rasanya manis dan gurih karena berisi campuran kelapa parut dan gula merah yang dimasak hingga harum. Bentuknya berupa gulungan lonjong kecil yang tampak rapi dan menggugah selera, dengan aroma pandan yang khas sehingga terasa lebih nikmat saat dimakan.', 3000, '03d04fa027e83305dc1f5341a73af0e5.jpg', 'Bahan-bahan\r\n- 250 gram tepung terigu\r\n- 4 butir telur\r\n- 350 ml santan\r\n- 1/2 sdt pasta pandan\r\n- Kelapa parut\r\n- 150 gram gula merah\r\n- 2 lembar daun pandan', 'Cara memasak:\r\n1. Campur tepung, telur, santan, dan pandan hingga halus.\r\n2. Buat kulit tipis di wajan.\r\n3. Masak kelapa parut bersama gula merah dan daun pandan.\r\n4. Isi kulit dadar dengan unti lalu gulung.', 3, 5, 'https://www.youtube.com/watch?v=uUw1CojPyP4&utm_source=chatgpt.com', 'Dadar gulung bisa ditemukan di Pasar Larangan Sidoarjo yang terkenal dengan jajanan tradisionalnya.'),
(10, 'Es Cendol', 'Es Cendol adalah minuman tradisional Indonesia yang memiliki rasa manis, gurih, dan segar karena perpaduan santan, gula merah cair, dan es batu. Isi utamanya berupa cendol berwarna hijau dengan tekstur kenyal dan lembut yang terbuat dari tepung beras atau tepung hunkwe. Bentuknya terlihat menarik dengan campuran warna hijau dari cendol, putih dari santan, dan cokelat dari gula merah, sehingga tampak menyegarkan dan cocok dinikmati saat cuaca panas.', 2000, '6c02a7628365ab634df9d999b62fa8c1.jpg', 'Bahan-bahan:\r\n- 100 gram tepung hunkwe\r\n- 500 ml air pandan\r\n- 200 gram gula merah\r\n- 400 ml santan\r\n- Es batu secukupnya', 'Cara membuat:\r\n1. Masak tepung hunkwe dan air pandan hingga mengental.\r\n2. Cetak cendol ke air es.\r\n3. Rebus gula merah dan daun pandan menjadi sirup.\r\n4. Sajikan cendol dengan santan, sirup gula merah, dan es batu.', 4, 5, 'https://www.youtube.com/watch?v=NabVFd28QJQ&utm_source=chatgpt.com', 'Es cendol segar dapat dibeli di kawasan Alun-Alun Sidoarjo pada sore hingga malam hari.'),
(11, 'Soto betawi', 'Soto Betawi adalah makanan khas Jakarta yang memiliki kuah kental berwarna putih kekuningan dari campuran santan dan susu, dengan rasa gurih, creamy, dan hangat karena rempah-rempah seperti pala, cengkeh, dan kayu manis. Isiannya berupa potongan daging sapi yang empuk, terkadang ditambah jeroan, lalu disajikan bersama tomat, daun bawang, bawang goreng, dan emping. Bentuknya menyerupai sup berkuah kental yang tampak menggoda, apalagi saat masih panas dan mengeluarkan aroma rempah yang khas.', 10000, 'f380ce84bab60653bba44fc2d44cf53f.jpg', 'Bahan-bahan:\r\n- 500 gram daging sapi\r\n- 200 ml santan\r\n- 200 ml susu cair\r\n- 4 siung bawang putih\r\n- 6 siung bawang merah\r\n- Kayu manis dan cengkeh\r\n- Garam dan merica', 'Cara memasak:\r\n1. Rebus daging hingga empuk lalu potong kecil.\r\n2. Tumis bawang halus dan rempah hingga harum.\r\n3. Masukkan ke kuah bersama santan dan susu.\r\n4. Tambahkan daging lalu masak hingga matang.', 2, 5, 'https://www.youtube.com/watch?v=5rK6XK5N0yQ&utm_source=chatgpt.com', 'Soto Betawi dapat dicoba di Warung Soto Betawi Haji Mamat daerah Buduran Sidoarjo.'),
(12, 'Es Pisang Hijau', 'Es Pisang Ijo adalah minuman pencuci mulut khas Makassar yang memiliki rasa manis, gurih, dan segar dari perpaduan pisang, saus santan, sirup merah, dan es batu. Pisang yang digunakan dibalut adonan hijau bertekstur lembut dan kenyal dengan aroma pandan yang khas. Bentuknya terlihat menarik karena potongan pisang hijau disajikan bersama kuah putih dan sirup merah sehingga tampak berwarna-warni dan menyegarkan, terutama saat dinikmati dingin.', 5000, '611881b8bc9b886ac14590c95a81bef5.jpg', 'Bahan-bahan:\r\n- 5 buah pisang raja\r\n- 250 gram tepung beras\r\n- Santan secukupnya\r\n- Sirup merah\r\n- Es batu', 'Cara membuat:\r\n1. Buat adonan hijau dari tepung dan pandan.\r\n2. Bungkus pisang dengan adonan lalu kukus.\r\n3. Potong pisang hijau setelah matang.\r\n4. Sajikan dengan santan, sirup merah, dan es batu.', 4, 5, 'https://www.youtube.com/watch?v=0nJmR0d7qXQ&utm_source=chatgpt.com', 'Es Pisang Hijau tersedia di beberapa kedai dessert tradisional sekitar Taman Pinang Sidoarjo.');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id_user`, `username`, `password`, `role`) VALUES
(1, 'fyy', '$2y$10$HO4XNhicU1i0ehsft4dmm.GNUnEbShT4lNcABxpsVwYeIXWOUXG32', 'user'),
(5, 'admin', '$2y$10$Am9WSAIUUGDOC42N7VMg8eBQLuVU796/Alp5NPNN2lXy5RLCmfuFq', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `favorit`
--
ALTER TABLE `favorit`
  ADD PRIMARY KEY (`id_favorit`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_resep` (`id_resep`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indexes for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD PRIMARY KEY (`id_keranjang`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_resep` (`id_resep`);

--
-- Indexes for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD PRIMARY KEY (`id_pemebelian`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_resep` (`id_resep`);

--
-- Indexes for table `resep`
--
ALTER TABLE `resep`
  ADD PRIMARY KEY (`id_resep`),
  ADD KEY `id_kategori` (`id_kategori`),
  ADD KEY `id_admin` (`id_admin`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `favorit`
--
ALTER TABLE `favorit`
  MODIFY `id_favorit` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `keranjang`
--
ALTER TABLE `keranjang`
  MODIFY `id_keranjang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `pembelian`
--
ALTER TABLE `pembelian`
  MODIFY `id_pemebelian` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `resep`
--
ALTER TABLE `resep`
  MODIFY `id_resep` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorit`
--
ALTER TABLE `favorit`
  ADD CONSTRAINT `favorit_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `favorit_ibfk_2` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`);

--
-- Constraints for table `keranjang`
--
ALTER TABLE `keranjang`
  ADD CONSTRAINT `keranjang_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `keranjang_ibfk_2` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`);

--
-- Constraints for table `pembelian`
--
ALTER TABLE `pembelian`
  ADD CONSTRAINT `pembelian_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`),
  ADD CONSTRAINT `pembelian_ibfk_2` FOREIGN KEY (`id_resep`) REFERENCES `resep` (`id_resep`);

--
-- Constraints for table `resep`
--
ALTER TABLE `resep`
  ADD CONSTRAINT `resep_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`),
  ADD CONSTRAINT `resep_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `user` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

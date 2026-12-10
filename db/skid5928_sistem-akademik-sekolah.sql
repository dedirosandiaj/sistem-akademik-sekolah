-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Waktu pembuatan: 03 Agu 2023 pada 08.19
-- Versi server: 10.6.14-MariaDB-cll-lve
-- Versi PHP: 8.1.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `skid5928_sistem-akademik-sekolah`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_data`
--

CREATE TABLE `tb_data` (
  `id` int(50) NOT NULL,
  `id_siswa` varchar(150) NOT NULL,
  `id_kurikulum` int(50) NOT NULL,
  `id_tahun_akademik` int(50) NOT NULL,
  `id_kelas` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_data`
--

INSERT INTO `tb_data` (`id`, `id_siswa`, `id_kurikulum`, `id_tahun_akademik`, `id_kelas`) VALUES
(9, 'S001', 4, 5, 17),
(10, 'S002', 4, 5, 18),
(11, 'S003', 4, 5, 17),
(12, 'S004', 4, 5, 18);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_dokumen`
--

CREATE TABLE `tb_dokumen` (
  `id` int(50) NOT NULL,
  `nama_dokumen` varchar(100) NOT NULL,
  `file_dokumen` varchar(255) NOT NULL,
  `id_user` varchar(150) NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_dokumen`
--

INSERT INTO `tb_dokumen` (`id`, `nama_dokumen`, `file_dokumen`, `id_user`, `create_at`) VALUES
(10, 'format penulisan skripsi', '1338782851_format penulisan update maret 2023.pdf', 'A002', '2023-06-04 15:26:19'),
(12, 'gambar', '1705041313_colorful minimalist welcome back to school facebook cover.jpg', 'A001', '2023-07-19 15:05:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_gedung`
--

CREATE TABLE `tb_gedung` (
  `id` int(50) NOT NULL,
  `kode_gedung` varchar(150) NOT NULL,
  `nama_gedung` varchar(150) NOT NULL,
  `jumlah_lantai` varchar(150) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_gedung`
--

INSERT INTO `tb_gedung` (`id`, `kode_gedung`, `nama_gedung`, `jumlah_lantai`, `status`) VALUES
(12, 'G001', 'Gedung A', '1', '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_guru_pelajaran_2`
--

CREATE TABLE `tb_guru_pelajaran_2` (
  `id` int(50) NOT NULL,
  `id_guru` varchar(150) NOT NULL,
  `id_mata_pelajaran` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_guru_pelajaran_2`
--

INSERT INTO `tb_guru_pelajaran_2` (`id`, `id_guru`, `id_mata_pelajaran`) VALUES
(23, 'G001', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_info_guru`
--

CREATE TABLE `tb_info_guru` (
  `id` int(50) NOT NULL,
  `tempat_lahir` varchar(150) NOT NULL,
  `tanggal_lahir` varchar(150) NOT NULL,
  `jenis_kelamin` varchar(150) NOT NULL,
  `agama` varchar(150) NOT NULL,
  `no_hp` varchar(150) NOT NULL,
  `alamat_email` varchar(150) NOT NULL,
  `rt_rw` varchar(150) NOT NULL,
  `kelurahan` varchar(150) NOT NULL,
  `kecamatan` varchar(150) NOT NULL,
  `kota` varchar(150) NOT NULL,
  `kode_pos` varchar(150) NOT NULL,
  `bidang_studi` varchar(150) NOT NULL,
  `status_nikah` varchar(150) NOT NULL,
  `nik` varchar(150) NOT NULL,
  `kewarganegaraan` varchar(150) NOT NULL,
  `npwp` varchar(150) NOT NULL,
  `foto` varchar(150) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_user` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_info_guru`
--

INSERT INTO `tb_info_guru` (`id`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `no_hp`, `alamat_email`, `rt_rw`, `kelurahan`, `kecamatan`, `kota`, `kode_pos`, `bidang_studi`, `status_nikah`, `nik`, `kewarganegaraan`, `npwp`, `foto`, `timestamp`, `id_user`) VALUES
(16, 'Tangerang', '1988-02-18', 'Laki Laki', 'Islam', '08213243423', 'hartono@gmail.com', '00/00', 'Kedaung', 'Pamulang', 'TANGERANG SELATAN', '15412', 'komputer jaringan', 'Sudah', '36131313131313', 'Indonesia', '', '1742355575_aby.png', '2023-06-07 00:00:00', 'G001'),
(17, 'tangerang', '2023-06-10', 'Laki Laki', 'Islam', '40928', 'djhkdjskjf@gmail.com', '08/04', 'Kedaung', 'Pamulang', 'Tangerang', '4729847', 'hskjhfs', 'Sudah', '3672222222222223', 'Indonesia', '', '1056880009_5fee1a2f-df41-43ea-b680-f1a3e8cd34e8.jpeg', '2023-06-07 00:00:00', 'G002');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_info_siswa`
--

CREATE TABLE `tb_info_siswa` (
  `id` int(50) NOT NULL,
  `nisn` varchar(150) NOT NULL,
  `tahun_masuk` varchar(150) NOT NULL,
  `alamat` longtext NOT NULL,
  `rt_rw` varchar(150) NOT NULL,
  `kelurahan` varchar(150) NOT NULL,
  `kecamatan` varchar(150) NOT NULL,
  `kota` varchar(150) NOT NULL,
  `kode_pos` varchar(150) NOT NULL,
  `status_awal` varchar(150) NOT NULL,
  `nik` varchar(150) NOT NULL,
  `tempat_lahir` varchar(150) NOT NULL,
  `tanggal_lahir` varchar(150) NOT NULL,
  `jenis_kelamin` varchar(150) NOT NULL,
  `agama` varchar(150) NOT NULL,
  `no_tlp` varchar(150) NOT NULL,
  `alamat_email` varchar(150) NOT NULL,
  `skhun` varchar(150) NOT NULL,
  `nama_ayah` varchar(150) NOT NULL,
  `tahun_lahir_ayah` varchar(150) NOT NULL,
  `pendidikan_terakhir_ayah` varchar(150) NOT NULL,
  `pekerjaan_ayah` varchar(150) NOT NULL,
  `penghasilan_ayah` varchar(150) NOT NULL,
  `no_tlp_ayah` varchar(150) NOT NULL,
  `nama_ibu` varchar(150) NOT NULL,
  `tahun_lahir_ibu` varchar(150) NOT NULL,
  `pendidikan_terakhir_ibu` varchar(150) NOT NULL,
  `pekerjaan_ibu` varchar(150) NOT NULL,
  `penghasilan_ibu` varchar(150) NOT NULL,
  `no_tlp_ibu` varchar(150) NOT NULL,
  `foto` varchar(150) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `id_user` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_info_siswa`
--

INSERT INTO `tb_info_siswa` (`id`, `nisn`, `tahun_masuk`, `alamat`, `rt_rw`, `kelurahan`, `kecamatan`, `kota`, `kode_pos`, `status_awal`, `nik`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `no_tlp`, `alamat_email`, `skhun`, `nama_ayah`, `tahun_lahir_ayah`, `pendidikan_terakhir_ayah`, `pekerjaan_ayah`, `penghasilan_ayah`, `no_tlp_ayah`, `nama_ibu`, `tahun_lahir_ibu`, `pendidikan_terakhir_ibu`, `pekerjaan_ibu`, `penghasilan_ibu`, `no_tlp_ibu`, `foto`, `timestamp`, `id_user`) VALUES
(13, '007998504466', '2023', 'JL. WAHID 2', '08/04', 'Kedaung1', 'Kedaung1', 'south tangerang', '15415', 'Baru', '36798728282828298', 'Tangerang', '2007-01-19', 'Laki Laki', 'Islam', '08962727272722', 'fahri@gmail.com', '121212', 'Marwan', '1982-01-07', 'SMA', 'Teknisi', '7000000', '082383829292', 'Umyati', '1986-06-10', 'SMA', 'Boss Kontrakan', '20000000', '08373627277', '873732551_5fee1a2f-df41-43ea-b680-f1a3e8cd34e8.jpeg', '2023-06-07 00:00:00', 'S001'),
(14, '0079985044', '2023', 'ruko sing asri plaza', '00/00', 'Kedaung', 'Pamulang', 'south tangerang', '15415', 'Baru', '367111111111111', 'Jakarta', '2007-07-12', 'Laki Laki', 'Islam', '089646779800899', 'arif@gmail.com', '64566364525', 'azis', '1991-01-29', 'SMA', 'Teknisi', '5000000', '08212321313', 'Umyati', '1994-07-07', 'SMA', 'ART', '3000000', '08373254657', '', '2023-06-07 16:23:29', 'S002'),
(15, '0398474738', '2023', 'ruko sing asri plaza', '00/00', 'Kedaung', 'Pamulang', 'south tangerang', '15415', 'Baru', '3673333333333333', 'Tangerang', '2007-02-08', 'Laki Laki', 'Islam', '08927373737', 'fahmiramadhan786@gmail.com', '3333333333', 'yasin', '1987-02-12', 'SMA', 'Pengusaha', '7000000', '08233433434', 'surti', '1998-02-07', 'SMA', 'Boss Kontrakan', '20000000', '0837366547678', '', '2023-06-07 16:44:56', 'S003'),
(16, '007998504463', '2023', 'ruko sing asri plaza', '00/00', 'kedaung', 'kedaung', 'Tangerang', '15415', 'Baru', '5343645746', 'Tangerang', '2023-06-09', 'Laki Laki', 'Islam', '0826818772', 'fahmiramadhan786@gmail.com', '', 'abi', '1980', 'SMA', 'Teknisi', '7000000', '089273366278', 'yuli', '2023-07-06', 'SMA', 'ART', '-', '089366277272', '', '2023-06-07 00:00:00', 'S004');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jadwal_pelajaran_2`
--

CREATE TABLE `tb_jadwal_pelajaran_2` (
  `id` int(50) NOT NULL,
  `kelas` int(50) NOT NULL,
  `mata_pelajaran` int(50) NOT NULL,
  `tahun_akademik` int(50) NOT NULL,
  `guru` varchar(150) NOT NULL,
  `jam_mulai` varchar(150) NOT NULL,
  `jam_selesai` varchar(150) NOT NULL,
  `hari` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_jadwal_pelajaran_2`
--

INSERT INTO `tb_jadwal_pelajaran_2` (`id`, `kelas`, `mata_pelajaran`, `tahun_akademik`, `guru`, `jam_mulai`, `jam_selesai`, `hari`) VALUES
(21, 17, 11, 5, 'G001', '07:30', '08:30', 'Senin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_jurusan`
--

CREATE TABLE `tb_jurusan` (
  `id` int(50) NOT NULL,
  `nama_jurusan` varchar(150) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_jurusan`
--

INSERT INTO `tb_jurusan` (`id`, `nama_jurusan`, `status`) VALUES
(5, 'Teknik Komputer &amp; Jaringan', '1'),
(8, 'Multimedia', '1'),
(9, 'Tata Kelola Perkantoran', '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kartu_ujian`
--

CREATE TABLE `tb_kartu_ujian` (
  `id` int(50) NOT NULL,
  `id_kelas` int(50) NOT NULL,
  `id_tahun_akademik` int(50) NOT NULL,
  `id_mata_pelajaran` int(50) NOT NULL,
  `kartu` enum('UTS','UAS') NOT NULL,
  `hari` varchar(150) NOT NULL,
  `jam_mulai` varchar(150) NOT NULL,
  `jam_selesai` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_kartu_ujian`
--

INSERT INTO `tb_kartu_ujian` (`id`, `id_kelas`, `id_tahun_akademik`, `id_mata_pelajaran`, `kartu`, `hari`, `jam_mulai`, `jam_selesai`) VALUES
(47, 17, 5, 10, 'UTS', 'Senin', '01:46', '01:46'),
(48, 17, 5, 11, 'UTS', 'Selasa', '01:48', '04:46'),
(49, 17, 5, 10, 'UTS', 'Senin', '01:46', '01:46'),
(50, 17, 5, 11, 'UTS', 'Selasa', '01:48', '04:46'),
(51, 17, 5, 12, 'UTS', 'Selasa', '01:46', '01:46'),
(52, 17, 5, 10, 'UAS', 'Senin', '20:48', '21:49'),
(53, 17, 5, 11, 'UAS', 'Selasa', '20:49', '21:49'),
(54, 17, 5, 12, 'UAS', 'Selasa', '20:50', '22:49'),
(55, 17, 5, 13, 'UAS', 'Kamis', '20:52', '23:49'),
(56, 17, 5, 15, 'UAS', 'Jum&#039;at', '20:53', '00:49'),
(57, 17, 5, 15, 'UAS', 'Senin', '20:54', '02:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kelas`
--

CREATE TABLE `tb_kelas` (
  `id` int(50) NOT NULL,
  `nama_kelas` varchar(150) NOT NULL,
  `wali_kelas` varchar(150) NOT NULL,
  `jurusan` int(50) NOT NULL,
  `ruangan` int(50) NOT NULL,
  `tahun_akademik` int(50) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_kelas`
--

INSERT INTO `tb_kelas` (`id`, `nama_kelas`, `wali_kelas`, `jurusan`, `ruangan`, `tahun_akademik`, `status`) VALUES
(17, 'Kelas 10 TKJ 1', 'G001', 5, 7, 5, '1'),
(18, 'Kelas 12 TKJ 2', 'G002', 5, 8, 5, '1'),
(19, 'Kelas 10 MM 1', 'G002', 8, 8, 5, '1'),
(20, 'Kelas 11 TKJ 1', 'G001', 5, 9, 5, '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_kurikulum`
--

CREATE TABLE `tb_kurikulum` (
  `id` int(50) NOT NULL,
  `nama_kurikulum` varchar(150) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_kurikulum`
--

INSERT INTO `tb_kurikulum` (`id`, `nama_kurikulum`, `status`) VALUES
(4, 'Kurikulum 2013', '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_mata_pelajaran_2`
--

CREATE TABLE `tb_mata_pelajaran_2` (
  `id` int(50) NOT NULL,
  `nama_mata_pelajaran` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_mata_pelajaran_2`
--

INSERT INTO `tb_mata_pelajaran_2` (`id`, `nama_mata_pelajaran`) VALUES
(10, 'MATEMATIKA'),
(11, 'Komputer Jaringan'),
(12, 'Bahasa Indonesia'),
(13, 'IPS'),
(15, 'Bahasa Indonesia'),
(16, 'Bahasa Inggris');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_nilai`
--

CREATE TABLE `tb_nilai` (
  `id` int(50) NOT NULL,
  `id_siswa` varchar(150) NOT NULL,
  `id_tahun_akademik` int(50) NOT NULL,
  `id_kelas` int(50) NOT NULL,
  `tugas` varchar(150) NOT NULL,
  `ulangan_harian` varchar(150) NOT NULL,
  `uts` varchar(150) NOT NULL,
  `uas` varchar(150) NOT NULL,
  `grade` varchar(150) NOT NULL,
  `keterangan` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_nilai`
--

INSERT INTO `tb_nilai` (`id`, `id_siswa`, `id_tahun_akademik`, `id_kelas`, `tugas`, `ulangan_harian`, `uts`, `uas`, `grade`, `keterangan`) VALUES
(13, 'S001', 5, 17, '80', '80', '80', '80', 'A', 'Terlampaui'),
(14, 'S003', 5, 17, '90', '90', '90', '90', 'A', 'Terlampaui'),
(15, 'S002', 5, 18, '70', '70', '70', '70', 'B', 'Tuntas'),
(16, 'S004', 5, 18, '60', '50', '60', '60', 'D', 'Tidak Tuntas');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pembayaran`
--

CREATE TABLE `tb_pembayaran` (
  `id` int(50) NOT NULL,
  `nama_pembayaran` varchar(150) NOT NULL,
  `kat_pembayaran` enum('LAINYA','UTS','UAS','SPP') NOT NULL,
  `tanggal_pembayaran` date NOT NULL,
  `nominal` varchar(150) NOT NULL,
  `kelas` int(50) NOT NULL,
  `tahun_akademik` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_pembayaran`
--

INSERT INTO `tb_pembayaran` (`id`, `nama_pembayaran`, `kat_pembayaran`, `tanggal_pembayaran`, `nominal`, `kelas`, `tahun_akademik`) VALUES
(19, 'SPP Juli 2', 'SPP', '2023-07-07', '200000', 17, 5),
(20, 'SPP Agustus 2', 'LAINYA', '2023-06-09', '200000', 17, 5),
(22, 'SPP Agustus', 'LAINYA', '2023-06-09', '200000', 18, 5),
(23, 'Pembayaran SPP', 'SPP', '2023-07-20', '500000', 17, 5),
(24, 'Pembayaran Studitour', 'LAINYA', '2023-07-29', '5000000', 17, 5),
(25, 'Pembayaran UTS', 'UAS', '2023-07-22', '1500000', 17, 5),
(26, 'Pembayaran UAS', 'UTS', '2023-07-21', '1500000', 17, 5);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_pengumuman`
--

CREATE TABLE `tb_pengumuman` (
  `id` int(50) NOT NULL,
  `nama_pengumuman` varchar(150) NOT NULL,
  `gambar` varchar(150) NOT NULL,
  `status` enum('aktif','tidak') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_pengumuman`
--

INSERT INTO `tb_pengumuman` (`id`, `nama_pengumuman`, `gambar`, `status`) VALUES
(2, 'libur waisak', '24642900_mike-yukhtenko-zuueig1w8WI-unsplash.jpg', 'aktif'),
(3, 'Tahun Ajaran Baru 2023/2024', '1488468531_1705041313_colorful minimalist welcome back to school facebook cover.jpg', 'aktif');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_ruangan`
--

CREATE TABLE `tb_ruangan` (
  `id` int(50) NOT NULL,
  `kode_ruangan` varchar(150) NOT NULL,
  `nama_gedung` varchar(150) NOT NULL,
  `nama_ruangan` varchar(150) NOT NULL,
  `kapasitas` varchar(150) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_ruangan`
--

INSERT INTO `tb_ruangan` (`id`, `kode_ruangan`, `nama_gedung`, `nama_ruangan`, `kapasitas`, `status`) VALUES
(7, 'R001', '12', 'Ruang 001', '40', '1'),
(8, 'R002', '12', 'Ruang 002', '40', '1'),
(9, 'R003', '12', 'Ruang 003', '40', '1'),
(10, 'R004', '12', 'Ruang 004', '40', '1'),
(11, 'R005', '12', 'Ruang 005', '40', '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_tahun_akademik`
--

CREATE TABLE `tb_tahun_akademik` (
  `id` int(50) NOT NULL,
  `tahun` varchar(150) NOT NULL,
  `nama_tahun` varchar(150) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_tahun_akademik`
--

INSERT INTO `tb_tahun_akademik` (`id`, `tahun`, `nama_tahun`, `status`) VALUES
(5, '2023', 'Tahun Akademik 2023/2024 - Genap', '1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_transaksi_pembayaran`
--

CREATE TABLE `tb_transaksi_pembayaran` (
  `id` int(50) NOT NULL,
  `order_id` varchar(150) NOT NULL,
  `id_pembayaran` int(50) NOT NULL,
  `nama_user` varchar(150) NOT NULL,
  `nama_pembayaran` varchar(150) NOT NULL,
  `nominal_pembayaran` varchar(150) NOT NULL,
  `transaction_status` varchar(150) NOT NULL,
  `transaction_id` text NOT NULL,
  `metode_pembayaran` varchar(150) NOT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_transaksi_pembayaran`
--

INSERT INTO `tb_transaksi_pembayaran` (`id`, `order_id`, `id_pembayaran`, `nama_user`, `nama_pembayaran`, `nominal_pembayaran`, `transaction_status`, `transaction_id`, `metode_pembayaran`, `tanggal`) VALUES
(259, '2023071602530624', 19, 'S001', 'SPP Juli 2', '200000', '3', '5bb9bdb6-69c3-46bc-a7a2-4ad8cc071952', 'bank_transfer', '2023-07-16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_user`
--

CREATE TABLE `tb_user` (
  `id` varchar(50) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `username` varchar(150) NOT NULL,
  `password` varchar(150) NOT NULL,
  `role` enum('admin','siswa','staff','guru','kepsek') NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data untuk tabel `tb_user`
--

INSERT INTO `tb_user` (`id`, `nama`, `username`, `password`, `role`, `status`) VALUES
('A001', 'admin', 'admin', '$2y$10$/mlvSXryNx5.EBDarUCcBehIqW28TNER5spljU899j5ZlA/9uEER2', 'admin', '1'),
('A002', 'admin lagi', 'adminlagi', '$2y$10$ARlYhdQTFv7SeZpeRD2FT.OaD72qmTTWlT1xSPcoaV8iiFHltGXdW', 'admin', '1'),
('A003', 'admin3', 'admin3', '$2y$10$oatsQjNUWZfNxzFkJ/1ezOwKfR3Xu57yn4tDaagsdHi/XpzxveOyS', 'admin', '1'),
('G001', 'hartono', '2023060704152101', '$2y$10$un4o7EheLuyor.5/HzLHruKrKhV6GGz./MNisIsvXGqbpJ2agghx2', 'guru', '1'),
('G002', 'Aryo', '2023060704174324', '$2y$10$1P3vlRKcPUlQaHIC7alF5.nh26AVLscerwAzg2kAAK84Zpr.qbCdO', 'guru', '1'),
('K001', 'Achmad buchori', 'kepsek', '$2y$10$/TxFvjstBJMbVfVKk.GjvOuKGp7CkhKcSkcY.K6LN12x7kA5APqoi', 'kepsek', '1'),
('S001', 'Fahri Yanuari hafiz', '2023060703174801', '$2y$10$IKN6AxvRkznM8fPoNO./b.2ljlvEA9wQ/TApEQh3u5gN8B9Gb/6kW', 'siswa', '1'),
('S002', 'Arif', '2023060704204724', '$2y$10$f0r4V/awAE1t/Ser2X.VJ.CFilZ65kAev00/.pJecEoAVCIBt2mAa', 'siswa', '1'),
('S003', 'Dedi Rosandi', '2023060704404524', '$2y$10$.TMI81MW3He9d3E4gg1g7uZnJYvTkMmQqivAiIJywww9u1Rnhec6i', 'siswa', '1'),
('S004', 'Asep Sutrisna', '2023060910540824', '$2y$10$NmdS.uAGGhQziFC82yUjeeSq6UMyfwJEG2sqoc.bRbgp4eb6nqklO', 'siswa', '1');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tb_data`
--
ALTER TABLE `tb_data`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_dokumen`
--
ALTER TABLE `tb_dokumen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_gedung`
--
ALTER TABLE `tb_gedung`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_guru_pelajaran_2`
--
ALTER TABLE `tb_guru_pelajaran_2`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_info_guru`
--
ALTER TABLE `tb_info_guru`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_info_siswa`
--
ALTER TABLE `tb_info_siswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_jadwal_pelajaran_2`
--
ALTER TABLE `tb_jadwal_pelajaran_2`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_kartu_ujian`
--
ALTER TABLE `tb_kartu_ujian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_kelas`
--
ALTER TABLE `tb_kelas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_kurikulum`
--
ALTER TABLE `tb_kurikulum`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_mata_pelajaran_2`
--
ALTER TABLE `tb_mata_pelajaran_2`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_nilai`
--
ALTER TABLE `tb_nilai`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pembayaran`
--
ALTER TABLE `tb_pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_pengumuman`
--
ALTER TABLE `tb_pengumuman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_ruangan`
--
ALTER TABLE `tb_ruangan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_tahun_akademik`
--
ALTER TABLE `tb_tahun_akademik`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_transaksi_pembayaran`
--
ALTER TABLE `tb_transaksi_pembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tb_data`
--
ALTER TABLE `tb_data`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_dokumen`
--
ALTER TABLE `tb_dokumen`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_gedung`
--
ALTER TABLE `tb_gedung`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tb_guru_pelajaran_2`
--
ALTER TABLE `tb_guru_pelajaran_2`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `tb_info_guru`
--
ALTER TABLE `tb_info_guru`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `tb_info_siswa`
--
ALTER TABLE `tb_info_siswa`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `tb_jadwal_pelajaran_2`
--
ALTER TABLE `tb_jadwal_pelajaran_2`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `tb_jurusan`
--
ALTER TABLE `tb_jurusan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tb_kartu_ujian`
--
ALTER TABLE `tb_kartu_ujian`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT untuk tabel `tb_kelas`
--
ALTER TABLE `tb_kelas`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `tb_kurikulum`
--
ALTER TABLE `tb_kurikulum`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `tb_mata_pelajaran_2`
--
ALTER TABLE `tb_mata_pelajaran_2`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `tb_nilai`
--
ALTER TABLE `tb_nilai`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `tb_pembayaran`
--
ALTER TABLE `tb_pembayaran`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT untuk tabel `tb_pengumuman`
--
ALTER TABLE `tb_pengumuman`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tb_ruangan`
--
ALTER TABLE `tb_ruangan`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `tb_tahun_akademik`
--
ALTER TABLE `tb_tahun_akademik`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tb_transaksi_pembayaran`
--
ALTER TABLE `tb_transaksi_pembayaran`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=265;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

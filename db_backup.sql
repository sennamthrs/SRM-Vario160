-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 27, 2025 at 06:30 AM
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
-- Database: `kbs_vario`
--
CREATE DATABASE IF NOT EXISTS `kbs_vario` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `kbs_vario`;

-- --------------------------------------------------------

--
-- Table structure for table `aturan`
--

CREATE TABLE `aturan` (
  `id` int(11) NOT NULL,
  `kondisi` varchar(500) NOT NULL,
  `aksi` varchar(500) NOT NULL,
  `penjelasan` text DEFAULT NULL,
  `prioritas_level` int(11) DEFAULT 1,
  `kategori` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aturan`
--

INSERT INTO `aturan` (`id`, `kondisi`, `aksi`, `penjelasan`, `prioritas_level`, `kategori`) VALUES
(1, 'tujuan=tenaga AND kondisi=standar AND budget>=500000 AND budget<1000000', 'kategori: busi, filter', 'Upgrade tenaga entry level - fokus pembakaran optimal dengan budget minimal', 8, 'TENAGA_STANDAR_500K_1JT'),
(2, 'tujuan=tenaga AND kondisi=standar AND budget>=1000000 AND budget<1500000', 'kategori: busi, filter, oli_mesin', 'Upgrade tenaga dasar - pembakaran + pelumasan optimal', 8, 'TENAGA_STANDAR_1JT_1.5JT'),
(3, 'tujuan=tenaga AND kondisi=standar AND budget>=1500000 AND budget<2000000', 'kategori: filter, koil, busi', 'Upgrade tenaga menengah bawah - intake + ignition system', 8, 'TENAGA_STANDAR_1.5JT_2JT'),
(4, 'tujuan=tenaga AND kondisi=standar AND budget>=2000000 AND budget<2500000', 'kategori: filter, koil, knalpot', 'Upgrade tenaga menengah - intake + ignition + exhaust awal', 8, 'TENAGA_STANDAR_2JT_2.5JT'),
(5, 'tujuan=tenaga AND kondisi=standar AND budget>=2500000 AND budget<3000000', 'kategori: knalpot, filter, koil', 'Upgrade tenaga menengah atas - full intake + exhaust + ignition', 8, 'TENAGA_STANDAR_2.5JT_3JT'),
(6, 'tujuan=tenaga AND kondisi=standar AND budget>=3000000 AND budget<4000000', 'kategori: knalpot, filter, cvt_roller', 'Upgrade tenaga tinggi awal - exhaust + intake + transmisi', 8, 'TENAGA_STANDAR_3JT_4JT'),
(7, 'tujuan=tenaga AND kondisi=standar AND budget>=4000000 AND budget<5000000', 'kategori: knalpot, cvt_roller, cvt_vbelt', 'Upgrade tenaga tinggi - full exhaust + CVT upgrade', 8, 'TENAGA_STANDAR_4JT_5JT'),
(8, 'tujuan=tenaga AND kondisi=standar AND budget>=5000000 AND budget<6000000', 'kategori: knalpot, cvt_roller, throttle_body', 'Upgrade tenaga sangat tinggi - exhaust + CVT + throttle body', 8, 'TENAGA_STANDAR_5JT_6JT'),
(9, 'tujuan=tenaga AND kondisi=standar AND budget>=6000000 AND budget<8000000', 'kategori: bore_up, knalpot, cvt_roller', 'Upgrade tenaga ekstrim awal - bore up + supporting parts', 8, 'TENAGA_STANDAR_6JT_8JT'),
(10, 'tujuan=tenaga AND kondisi=standar AND budget>=8000000 AND budget<10000000', 'kategori: bore_up, camshaft, knalpot', 'Upgrade tenaga ekstrim menengah - bore up + camshaft + exhaust', 8, 'TENAGA_STANDAR_8JT_10JT'),
(11, 'tujuan=tenaga AND kondisi=standar AND budget>=10000000', 'kategori: bore_up, camshaft, porting', 'Upgrade tenaga maksimal - full engine build racing spec', 8, 'TENAGA_STANDAR_10JT_PLUS'),
(12, 'tujuan=tenaga AND kondisi=sudah_modif AND budget>=1000000 AND budget<2000000', 'kategori: cvt_roller, oli_mesin', 'Fine tuning untuk motor modif - optimasi CVT + pelumasan', 8, 'TENAGA_MODIF_1JT_2JT'),
(13, 'tujuan=tenaga AND kondisi=sudah_modif AND budget>=2000000 AND budget<3000000', 'kategori: cvt_vbelt, cvt_roller, koil', 'Upgrade lanjutan motor modif - CVT + ignition upgrade', 8, 'TENAGA_MODIF_2JT_3JT'),
(14, 'tujuan=tenaga AND kondisi=sudah_modif AND budget>=3000000 AND budget<5000000', 'kategori: ecu, injector, throttle_body', 'Upgrade advanced motor modif - ECU tuning + fuel system', 8, 'TENAGA_MODIF_3JT_5JT'),
(15, 'tujuan=tenaga AND kondisi=sudah_modif AND budget>=5000000 AND budget<8000000', 'kategori: ecu, radiator, kampas_rem', 'Upgrade safety motor modif - cooling + braking system', 8, 'TENAGA_MODIF_5JT_8JT'),
(16, 'tujuan=tenaga AND kondisi=sudah_modif AND budget>=8000000', 'kategori: ecu, radiator, disc_rem', 'Upgrade pro motor modif - full safety + cooling system', 8, 'TENAGA_MODIF_8JT_PLUS'),
(17, 'tujuan=hemat AND kondisi=standar AND budget>=300000 AND budget<700000', 'kategori: busi, filter', 'Hemat BBM minimal - pembakaran efisien dengan budget terbatas', 7, 'HEMAT_STANDAR_300K_700K'),
(18, 'tujuan=hemat AND kondisi=standar AND budget>=700000 AND budget<1000000', 'kategori: busi, filter, oli_mesin', 'Hemat BBM dasar - pembakaran + pelumasan optimal', 7, 'HEMAT_STANDAR_700K_1JT'),
(19, 'tujuan=hemat AND kondisi=standar AND budget>=1000000 AND budget<1500000', 'kategori: filter, oli_mesin, cvt_roller', 'Hemat BBM menengah bawah - intake + transmisi efisien', 7, 'HEMAT_STANDAR_1JT_1.5JT'),
(20, 'tujuan=hemat AND kondisi=standar AND budget>=1500000 AND budget<2000000', 'kategori: filter, cvt_roller, oli_gardan', 'Hemat BBM menengah - full intake + CVT optimization', 7, 'HEMAT_STANDAR_1.5JT_2JT'),
(21, 'tujuan=hemat AND kondisi=standar AND budget>=2000000 AND budget<3000000', 'kategori: injector, filter, cvt_roller', 'Hemat BBM tinggi - fuel injection + intake + CVT', 7, 'HEMAT_STANDAR_2JT_3JT'),
(22, 'tujuan=hemat AND kondisi=standar AND budget>=3000000', 'kategori: ecu, injector, filter', 'Hemat BBM maksimal - ECU tuning + full fuel system', 7, 'HEMAT_STANDAR_3JT_PLUS'),
(23, 'tujuan=harian AND kondisi=standar AND budget>=500000 AND budget<1000000', 'kategori: oli_mesin, kampas_rem', 'Harian dasar - maintenance rutin untuk keamanan', 7, 'HARIAN_STANDAR_500K_1JT'),
(24, 'tujuan=harian AND kondisi=standar AND budget>=1000000 AND budget<1500000', 'kategori: kampas_rem, ban, oli_mesin', 'Harian menengah bawah - safety + comfort dasar', 7, 'HARIAN_STANDAR_1JT_1.5JT'),
(25, 'tujuan=harian AND kondisi=standar AND budget>=1500000 AND budget<2500000', 'kategori: shock, kampas_rem, ban', 'Harian menengah - kenyamanan + keamanan optimal', 7, 'HARIAN_STANDAR_1.5JT_2.5JT'),
(26, 'tujuan=harian AND kondisi=standar AND budget>=2500000 AND budget<3500000', 'kategori: shock, jok, kampas_rem', 'Harian tinggi - full comfort + safety', 7, 'HARIAN_STANDAR_2.5JT_3.5JT'),
(27, 'tujuan=harian AND kondisi=standar AND budget>=3500000 AND budget<5000000', 'kategori: shock, jok, disc_rem', 'Harian premium - luxury comfort + advanced safety', 7, 'HARIAN_STANDAR_3.5JT_5JT'),
(28, 'tujuan=harian AND kondisi=standar AND budget>=5000000', 'kategori: shock, velg, lampu', 'Harian maksimal - full premium upgrade', 7, 'HARIAN_STANDAR_5JT_PLUS'),
(29, 'tujuan=touring AND kondisi=standar AND budget>=1000000 AND budget<2000000', 'kategori: oli_mesin, ban, kampas_rem', 'Touring entry - persiapan dasar perjalanan jauh', 6, 'TOURING_STANDAR_1JT_2JT'),
(30, 'tujuan=touring AND kondisi=standar AND budget>=2000000 AND budget<3000000', 'kategori: shock, jok, ban', 'Touring menengah - kenyamanan perjalanan jauh', 6, 'TOURING_STANDAR_2JT_3JT'),
(31, 'tujuan=touring AND kondisi=standar AND budget>=3000000 AND budget<4000000', 'kategori: shock, jok, radiator', 'Touring tinggi - comfort + cooling system', 6, 'TOURING_STANDAR_3JT_4JT'),
(32, 'tujuan=touring AND kondisi=standar AND budget>=4000000 AND budget<6000000', 'kategori: shock, jok, aki', 'Touring premium - full comfort + reliability', 6, 'TOURING_STANDAR_4JT_6JT'),
(33, 'tujuan=touring AND kondisi=standar AND budget>=6000000', 'kategori: shock, velg, lampu', 'Touring maksimal - luxury touring setup', 6, 'TOURING_STANDAR_6JT_PLUS'),
(34, 'tujuan=suara AND kondisi=standar AND budget>=500000 AND budget<1000000', 'kategori: knalpot', 'Suara entry - knalpot aftermarket dasar', 6, 'SUARA_STANDAR_500K_1JT'),
(35, 'tujuan=suara AND kondisi=standar AND budget>=1000000 AND budget<2000000', 'kategori: knalpot, spion', 'Suara menengah - exhaust + aksesoris racing', 6, 'SUARA_STANDAR_1JT_2JT'),
(36, 'tujuan=suara AND kondisi=standar AND budget>=2000000 AND budget<3000000', 'kategori: knalpot, velg, spion', 'Suara tinggi - full exhaust + racing look', 6, 'SUARA_STANDAR_2JT_3JT'),
(37, 'tujuan=suara AND kondisi=standar AND budget>=3000000 AND budget<5000000', 'kategori: knalpot, velg, body', 'Suara premium - custom exhaust + body kit', 6, 'SUARA_STANDAR_3JT_5JT'),
(38, 'tujuan=suara AND kondisi=standar AND budget>=5000000', 'kategori: knalpot, body, lampu', 'Suara maksimal - full custom racing spec', 6, 'SUARA_STANDAR_5JT_PLUS'),
(39, 'tujuan=maintenance AND budget>=300000 AND budget<700000', 'kategori: oli_mesin, filter', 'Maintenance minimal - service rutin dasar', 5, 'MAINTENANCE_300K_700K'),
(40, 'tujuan=maintenance AND budget>=700000 AND budget<1500000', 'kategori: oli_mesin, oli_gardan, filter', 'Maintenance standar - full oil change', 5, 'MAINTENANCE_700K_1.5JT'),
(41, 'tujuan=maintenance AND budget>=1500000 AND budget<2500000', 'kategori: oli_mesin, oli_gardan, kampas_rem', 'Maintenance lengkap - oil + brake service', 5, 'MAINTENANCE_1.5JT_2.5JT'),
(42, 'tujuan=maintenance AND budget>=2500000', 'kategori: oli_mesin, oli_shock, coolant', 'Maintenance premium - full service + cooling', 5, 'MAINTENANCE_2.5JT_PLUS'),
(43, 'kondisi=overheat AND budget>=1000000 AND budget<2000000', 'kategori: coolant, tutup_radiator', 'KRITIS: Overheat ringan - coolant + tutup radiator', 10, 'KRITIS_OVERHEAT_1JT_2JT'),
(44, 'kondisi=overheat AND budget>=2000000 AND budget<3000000', 'kategori: radiator, coolant, tutup_radiator', 'KRITIS: Overheat sedang - upgrade radiator + coolant', 10, 'KRITIS_OVERHEAT_2JT_3JT'),
(45, 'kondisi=overheat AND budget>=3000000', 'kategori: radiator, kipas_radiator, coolant', 'KRITIS: Overheat parah - full cooling system upgrade', 10, 'KRITIS_OVERHEAT_3JT_PLUS'),
(46, 'kondisi=rusak AND bagian=mesin AND budget>=1000000 AND budget<2000000', 'kategori: oli_mesin, filter, busi', 'KRITIS: Perbaikan mesin ringan - service + tune up', 10, 'KRITIS_MESIN_1JT_2JT'),
(47, 'kondisi=rusak AND bagian=mesin AND budget>=2000000 AND budget<3000000', 'kategori: oli_mesin, koil, radiator', 'KRITIS: Perbaikan mesin sedang - ignition + cooling', 10, 'KRITIS_MESIN_2JT_3JT'),
(48, 'kondisi=rusak AND bagian=mesin AND budget>=3000000', 'kategori: bore_up, radiator, oli_mesin', 'KRITIS: Perbaikan mesin berat - overhaul + cooling', 10, 'KRITIS_MESIN_3JT_PLUS'),
(49, 'kondisi=rusak AND bagian=sasis AND budget>=1000000 AND budget<2000000', 'kategori: kampas_rem, minyak_rem', 'KRITIS: Perbaikan rem ringan - kampas + minyak rem', 10, 'KRITIS_SASIS_1JT_2JT'),
(50, 'kondisi=rusak AND bagian=sasis AND budget>=2000000 AND budget<3000000', 'kategori: disc_rem, kampas_rem, minyak_rem', 'KRITIS: Perbaikan rem sedang - disc + kampas + minyak', 10, 'KRITIS_SASIS_2JT_3JT'),
(51, 'kondisi=rusak AND bagian=sasis AND budget>=3000000', 'kategori: disc_rem, master_rem, shock', 'KRITIS: Perbaikan sasis berat - full brake + suspension', 10, 'KRITIS_SASIS_3JT_PLUS'),
(52, 'kondisi=high_mileage AND mileage>=20000 AND mileage<30000 AND budget>=1000000 AND budget<2000000', 'kategori: oli_mesin, oli_gardan, filter', 'Maintenance 20-30rb km - full oil change', 9, 'MILEAGE_20K_30K_1JT_2JT'),
(53, 'kondisi=high_mileage AND mileage>=30000 AND mileage<40000 AND budget>=1500000 AND budget<2500000', 'kategori: oli_mesin, oli_gardan, kampas_rem', 'Maintenance 30-40rb km - oil + brake service', 9, 'MILEAGE_30K_40K_1.5JT_2.5JT'),
(54, 'kondisi=high_mileage AND mileage>=40000 AND mileage<50000 AND budget>=2000000 AND budget<3000000', 'kategori: oli_mesin, cvt_vbelt, kampas_rem', 'Maintenance 40-50rb km - oil + CVT belt + brake', 9, 'MILEAGE_40K_50K_2JT_3JT'),
(55, 'kondisi=high_mileage AND mileage>=50000 AND budget>=3000000', 'kategori: cvt_vbelt, cvt_roller, kampas_rem', 'Maintenance 50rb+ km - full CVT overhaul + brake', 9, 'MILEAGE_50K_PLUS_3JT_PLUS'),
(56, 'bagian=mesin AND budget>=1000000 AND budget<2000000', 'kategori: filter, busi, oli_mesin', 'Upgrade mesin entry - intake + ignition + oil', 7, 'BAGIAN_MESIN_1JT_2JT'),
(57, 'bagian=mesin AND budget>=2000000 AND budget<4000000', 'kategori: koil, filter, throttle_body', 'Upgrade mesin menengah - ignition + intake system', 7, 'BAGIAN_MESIN_2JT_4JT'),
(58, 'bagian=mesin AND budget>=4000000 AND budget<7000000', 'kategori: bore_up, koil, filter', 'Upgrade mesin tinggi - bore up + supporting', 7, 'BAGIAN_MESIN_4JT_7JT'),
(59, 'bagian=mesin AND budget>=7000000', 'kategori: bore_up, camshaft, porting', 'Upgrade mesin maksimal - full engine build', 7, 'BAGIAN_MESIN_7JT_PLUS'),
(60, 'bagian=cvt AND budget>=500000 AND budget<1000000', 'kategori: oli_gardan', 'Upgrade CVT minimal - ganti oli gardan', 7, 'BAGIAN_CVT_500K_1JT'),
(61, 'bagian=cvt AND budget>=1000000 AND budget<2000000', 'kategori: cvt_roller, oli_gardan', 'Upgrade CVT entry - roller + oli gardan', 7, 'BAGIAN_CVT_1JT_2JT'),
(62, 'bagian=cvt AND budget>=2000000 AND budget<3000000', 'kategori: cvt_vbelt, cvt_roller, oli_gardan', 'Upgrade CVT menengah - vbelt + roller + oli', 7, 'BAGIAN_CVT_2JT_3JT'),
(63, 'bagian=cvt AND budget>=3000000 AND budget<4000000', 'kategori: cvt_kopling, cvt_vbelt, cvt_roller', 'Upgrade CVT tinggi - kopling + vbelt + roller', 7, 'BAGIAN_CVT_3JT_4JT'),
(64, 'bagian=cvt AND budget>=4000000', 'kategori: cvt_pulley, cvt_kopling, cvt_vbelt', 'Upgrade CVT maksimal - full CVT racing spec', 7, 'BAGIAN_CVT_4JT_PLUS'),
(65, 'bagian=knalpot AND budget>=500000 AND budget<1500000', 'kategori: knalpot', 'Upgrade knalpot entry - aftermarket standar', 7, 'BAGIAN_KNALPOT_500K_1.5JT'),
(66, 'bagian=knalpot AND budget>=1500000 AND budget<3000000', 'kategori: knalpot, filter', 'Upgrade knalpot menengah - exhaust + intake', 7, 'BAGIAN_KNALPOT_1.5JT_3JT'),
(67, 'bagian=knalpot AND budget>=3000000 AND budget<5000000', 'kategori: knalpot, filter, throttle_body', 'Upgrade knalpot tinggi - full exhaust + intake system', 7, 'BAGIAN_KNALPOT_3JT_5JT'),
(68, 'bagian=knalpot AND budget>=5000000', 'kategori: knalpot, throttle_body, ecu', 'Upgrade knalpot maksimal - custom racing + ECU', 7, 'BAGIAN_KNALPOT_5JT_PLUS'),
(69, 'bagian=sasis AND budget>=1000000 AND budget<2000000', 'kategori: kampas_rem, ban', 'Upgrade sasis entry - brake + tire', 7, 'BAGIAN_SASIS_1JT_2JT'),
(70, 'bagian=sasis AND budget>=2000000 AND budget<3000000', 'kategori: shock, kampas_rem, ban', 'Upgrade sasis menengah - suspension + brake + tire', 7, 'BAGIAN_SASIS_2JT_3JT'),
(71, 'bagian=sasis AND budget>=3000000 AND budget<5000000', 'kategori: shock, disc_rem, velg', 'Upgrade sasis tinggi - full suspension + brake + wheel', 7, 'BAGIAN_SASIS_3JT_5JT'),
(72, 'bagian=sasis AND budget>=5000000', 'kategori: shock, swing_arm, velg', 'Upgrade sasis maksimal - racing suspension + swingarm', 7, 'BAGIAN_SASIS_5JT_PLUS'),
(73, 'bagian=kelistrikan AND budget>=500000 AND budget<1500000', 'kategori: aki, lampu', 'Upgrade kelistrikan entry - battery + lighting', 6, 'BAGIAN_KELISTRIKAN_500K_1.5JT'),
(74, 'bagian=kelistrikan AND budget>=1500000 AND budget<3000000', 'kategori: koil, kabel_busi, aki', 'Upgrade kelistrikan menengah - ignition system', 6, 'BAGIAN_KELISTRIKAN_1.5JT_3JT'),
(75, 'bagian=kelistrikan AND budget>=3000000', 'kategori: ecu, koil, alarm', 'Upgrade kelistrikan tinggi - ECU + full electrical', 6, 'BAGIAN_KELISTRIKAN_3JT_PLUS'),
(76, 'bagian=filter AND budget>=300000 AND budget<1000000', 'kategori: filter', 'Upgrade filter entry - air filter replacement', 6, 'BAGIAN_FILTER_300K_1JT'),
(77, 'bagian=filter AND budget>=1000000 AND budget<2000000', 'kategori: filter, oli_mesin', 'Upgrade filter menengah - air + oil filter', 6, 'BAGIAN_FILTER_1JT_2JT'),
(78, 'bagian=filter AND budget>=2000000', 'kategori: filter, throttle_body, injector', 'Upgrade filter tinggi - full intake system', 6, 'BAGIAN_FILTER_2JT_PLUS'),
(79, 'tujuan=tenaga AND bagian=mesin AND kondisi=standar AND budget>=3000000 AND budget<5000000', 'kategori: bore_up, filter, koil', 'Upgrade tenaga mesin menengah - bore up + supporting', 9, 'TENAGA_MESIN_STANDAR_3JT_5JT'),
(80, 'tujuan=tenaga AND bagian=mesin AND kondisi=standar AND budget>=5000000 AND budget<8000000', 'kategori: bore_up, camshaft, koil', 'Upgrade tenaga mesin tinggi - bore up + camshaft', 9, 'TENAGA_MESIN_STANDAR_5JT_8JT'),
(81, 'tujuan=tenaga AND bagian=mesin AND kondisi=standar AND budget>=8000000', 'kategori: bore_up, camshaft, porting', 'Upgrade tenaga mesin maksimal - full race engine', 9, 'TENAGA_MESIN_STANDAR_8JT_PLUS'),
(82, 'tujuan=tenaga AND bagian=cvt AND kondisi=standar AND budget>=1500000 AND budget<3000000', 'kategori: cvt_roller, cvt_vbelt, oli_gardan', 'Upgrade tenaga CVT menengah - roller + vbelt', 9, 'TENAGA_CVT_STANDAR_1.5JT_3JT'),
(83, 'tujuan=tenaga AND bagian=cvt AND kondisi=standar AND budget>=3000000', 'kategori: cvt_kopling, cvt_pulley, cvt_vbelt', 'Upgrade tenaga CVT tinggi - full CVT racing', 9, 'TENAGA_CVT_STANDAR_3JT_PLUS'),
(84, 'tujuan=tenaga AND bagian=knalpot AND kondisi=standar AND budget>=1500000 AND budget<3000000', 'kategori: knalpot, filter', 'Upgrade tenaga knalpot menengah - exhaust + intake', 9, 'TENAGA_KNALPOT_STANDAR_1.5JT_3JT'),
(85, 'tujuan=tenaga AND bagian=knalpot AND kondisi=standar AND budget>=3000000', 'kategori: knalpot, throttle_body, filter', 'Upgrade tenaga knalpot tinggi - full exhaust system', 9, 'TENAGA_KNALPOT_STANDAR_3JT_PLUS'),
(86, 'tujuan=harian AND bagian=sasis AND kondisi=standar AND budget>=2000000 AND budget<4000000', 'kategori: shock, kampas_rem, disc_rem', 'Upgrade harian sasis menengah - suspension + brake', 9, 'HARIAN_SASIS_STANDAR_2JT_4JT'),
(87, 'tujuan=harian AND bagian=sasis AND kondisi=standar AND budget>=4000000', 'kategori: shock, velg, steering_damper', 'Upgrade harian sasis tinggi - full handling upgrade', 9, 'HARIAN_SASIS_STANDAR_4JT_PLUS'),
(88, 'tujuan=hemat AND bagian=mesin AND kondisi=standar AND budget>=1500000 AND budget<3000000', 'kategori: filter, injector, busi', 'Optimasi hemat mesin menengah - intake + fuel', 9, 'HEMAT_MESIN_STANDAR_1.5JT_3JT'),
(89, 'tujuan=hemat AND bagian=mesin AND kondisi=standar AND budget>=3000000', 'kategori: ecu, injector, filter', 'Optimasi hemat mesin tinggi - ECU tuning + fuel system', 9, 'HEMAT_MESIN_STANDAR_3JT_PLUS'),
(90, 'tujuan=hemat AND bagian=cvt AND kondisi=standar AND budget>=1000000 AND budget<2000000', 'kategori: cvt_roller, oli_gardan', 'Optimasi hemat CVT menengah - roller + oli', 9, 'HEMAT_CVT_STANDAR_1JT_2JT'),
(91, 'tujuan=hemat AND bagian=cvt AND kondisi=standar AND budget>=2000000', 'kategori: cvt_vbelt, cvt_roller, oli_gardan', 'Optimasi hemat CVT tinggi - full CVT efficiency', 9, 'HEMAT_CVT_STANDAR_2JT_PLUS');

-- --------------------------------------------------------

--
-- Table structure for table `upgrades`
--

CREATE TABLE `upgrades` (
  `id` int(11) NOT NULL,
  `nama` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `biaya` int(11) NOT NULL,
  `tenaga_ps` int(11) DEFAULT 0,
  `bbm_persen` int(11) DEFAULT 0,
  `syarat` varchar(500) DEFAULT NULL,
  `pro` text DEFAULT NULL,
  `kontra` text DEFAULT NULL,
  `prioritas` varchar(255) DEFAULT NULL,
  `kategori` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `upgrades`
--

INSERT INTO `upgrades` (`id`, `nama`, `deskripsi`, `biaya`, `tenaga_ps`, `bbm_persen`, `syarat`, `pro`, `kontra`, `prioritas`, `kategori`, `created_at`) VALUES
(1, 'Busi NGK Iridium IX', 'Busi iridium dengan elektroda lebih tajam, pembakaran lebih sempurna. Cocok untuk harian dan touring.', 85000, 0, 3, '', 'Irit BBM 3-5%, Akselerasi lebih responsif, Tahan 30.000-40.000 km', 'Harga 3x lipat busi standar', 'tinggi', 'busi', '2025-11-19 08:00:10'),
(2, 'Busi Denso Iridium Power', 'Busi premium dari Denso dengan teknologi iridium alloy. Pembakaran optimal di segala kondisi.', 95000, 0, 4, NULL, 'Tarikan enteng, Mesin lebih halus, Hemat BBM hingga 5%', 'Perlu ganti setiap 30.000 km', 'tinggi', 'busi', '2025-11-19 08:00:10'),
(3, 'Busi Racing Brisk', 'Busi racing untuk performa maksimal. Cocok untuk motor yang sudah dimodifikasi.', 120000, 1, -2, NULL, 'Tenaga naik 0.5-1 PS, Akselerasi lebih agresif', 'Lebih boros 2-3%, Umur lebih pendek', 'sedang', 'busi', '2025-11-19 08:00:10'),
(4, 'Filter Udara K&N Replacement', 'Filter udara replacement berbahan cotton gauze yang bisa dicuci ulang. Aliran udara 50% lebih baik dari standar.', 450000, 1, 2, NULL, 'Bisa dicuci (lifetime), Tarikan lebih enteng, Suara intake lebih sporty', 'Harga mahal, Perlu cleaning kit khusus', 'tinggi', 'filter', '2025-11-19 08:00:10'),
(5, 'Filter Udara Ferrox', 'Filter stainless steel washable dengan mesh halus. Produk lokal berkualitas tinggi.', 280000, 1, 1, NULL, 'Lifetime warranty, Mudah dibersihkan, Harga terjangkau', 'Suara intake agak berisik', 'tinggi', 'filter', '2025-11-19 08:00:10'),
(6, 'Filter Udara BMC', 'Filter premium dari Italia dengan teknologi Full Moulded. Digunakan di MotoGP.', 520000, 2, 3, NULL, 'Performa maksimal, Kualitas terbaik, Hemat BBM', 'Harga sangat mahal', 'sedang', 'filter', '2025-11-19 08:00:10'),
(7, 'Filter Udara Hurricane', 'Filter replacement lokal dengan busa polyurethane. Value for money terbaik.', 180000, 0, 1, NULL, 'Harga murah, Bisa dicuci, Mudah didapat', 'Durabilitas kurang dari K&N', 'rendah', 'filter', '2025-11-19 08:00:10'),
(8, 'Oli Motul 7100 10W-40', 'Oli semi synthetic untuk motor 4-tak. Cocok untuk penggunaan harian dan touring jarak jauh.', 120000, 0, 2, NULL, 'Mesin lebih halus, Proteksi maksimal, Interval ganti 2000 km', 'Harga 2x oli standar', 'tinggi', 'oli_mesin', '2025-11-19 08:00:10'),
(9, 'Oli Castrol Power1 Ultimate 10W-40', 'Fully synthetic dengan teknologi Trizone untuk proteksi mesin, gearbox, dan kopling.', 135000, 0, 3, '', 'Fully synthetic, Mesin lebih dingin, Hemat BBM 3-4%', 'Harga premium', 'tinggi', 'oli_mesin', '2025-11-19 08:00:10'),
(10, 'Oli Shell Advance AX7 10W-40', 'Oli semi synthetic dengan harga terjangkau. Cocok untuk pemakaian dalam kota.', 95000, 0, 1, '', 'Harga terjangkau, Mudah didapat, Kualitas terjamin', 'Perlu ganti setiap 1500 km', 'sedang', 'oli_mesin', '2025-11-19 08:00:10'),
(11, 'Oli Yamalube Matic 10W-40', 'Oli khusus matic dari Yamaha. Cocok untuk CVT Vario 160.', 85000, 0, 2, '', 'Khusus matic, Kopling lebih awet, Harga ekonomis', 'Bukan fully synthetic', 'sedang', 'oli_mesin', '2025-11-19 08:00:10'),
(12, 'Oli Repsol Moto Sintetico 10W-40', 'Oli fully synthetic dari sponsor MotoGP. Performa maksimal untuk motor sport.', 145000, 1, 4, '', 'Performa racing, Mesin sangat halus, Hemat BBM hingga 5%', 'Harga paling mahal', 'tinggi', 'oli_mesin', '2025-11-19 08:00:10'),
(13, 'Kampas Kopling TDR Racing', 'Kampas kopling racing dengan material kevlar. Cengkraman lebih kuat 30%.', 185000, 1, -1, NULL, 'Akselerasi lebih responsif, Tahan lama, Anti selip', 'Kopling lebih keras, Sedikit boros', 'sedang', 'cvt_kopling', '2025-11-19 08:00:10'),
(14, 'Per CVT TDR 1500 RPM', 'Per kopling aftermarket dengan rating 1500 RPM. Engagement lebih cepat.', 95000, 0, 0, '', 'Tarikan bawah lebih galak, Harga murah, Mudah pasang', 'Top speed berkurang sedikit', 'sedang', 'cvt_kopling', '2025-11-19 08:00:10'),
(15, 'Roller CVT BRT Vario 160', 'Roller CVT dengan berat custom (9-12 gram). Bisa disesuaikan karakter motor.', 125000, 0, 0, NULL, 'Bisa custom karakter, Kualitas bagus, Awet', 'Perlu trial error berat yang pas', 'tinggi', 'cvt_roller', '2025-11-19 08:00:10'),
(16, 'V-Belt BRT Kevlar', 'V-Belt racing berbahan kevlar. Lebih kuat dan tahan panas.', 165000, 1, 0, NULL, 'Tidak mudah putus, Transmisi lebih halus, Tahan 15.000 km', 'Harga 2x V-belt standar', 'sedang', 'cvt_vbelt', '2025-11-19 08:00:10'),
(17, 'Pulley Depan Racing Kitaco', 'Pulley depan racing dengan bobot lebih ringan. Akselerasi lebih cepat.', 450000, 1, -2, NULL, 'Akselerasi sangat cepat, Kualitas Jepang, Presisi tinggi', 'Harga mahal, Top speed turun', 'rendah', 'cvt_pulley', '2025-11-19 08:00:10'),
(18, 'Knalpot R9 H2 Full System', 'Knalpot racing full system dari header sampai muffler. Material stainless steel 304.', 1250000, 3, -5, NULL, 'Tenaga naik 2-3 PS, Suara ngebas racing, Bobot ringan', 'Boros BBM 5-7%, Suara berisik, Harga mahal', 'tinggi', 'knalpot', '2025-11-19 08:00:11'),
(19, 'Knalpot Akrapovic Slip-On Replica', 'Knalpot slip-on model Akrapovic. Hanya ganti muffler, header tetap standar.', 850000, 2, -3, NULL, 'Tenaga naik 1-2 PS, Suara sporty, Mudah pasang', 'Boros BBM 3-4%, Kualitas replica', 'sedang', 'knalpot', '2025-11-19 08:00:11'),
(20, 'Knalpot Prospeed Black Series', 'Knalpot lokal berkualitas tinggi. Full stainless dengan DB killer.', 1100000, 2, -4, NULL, 'Kualitas setara import, Garansi 1 tahun, Ada DB killer', 'Tetap berisik walau pakai DB killer', 'tinggi', 'knalpot', '2025-11-19 08:00:11'),
(21, 'Knalpot Norifumi Titan', 'Knalpot premium dengan material titanium. Sangat ringan dan tahan karat.', 1450000, 3, -3, NULL, 'Bobot super ringan, Tidak berkarat, Suara khas titanium', 'Harga sangat mahal', 'sedang', 'knalpot', '2025-11-19 08:00:11'),
(22, 'Knalpot CLD C6 Silencer', 'Knalpot dengan teknologi silencer. Suara tidak terlalu berisik tapi tetap ngebas.', 680000, 1, -2, NULL, 'Suara tidak terlalu berisik, Harga terjangkau, Tenaga naik sedikit', 'Performa tidak semaksimal full racing', 'tinggi', 'knalpot', '2025-11-19 08:00:11'),
(23, 'Knalpot Termignoni Replica', 'Knalpot model Termignoni dengan carbon cover. Tampilan premium.', 950000, 2, -4, NULL, 'Tampilan sangat keren, Suara racing, Carbon cover', 'Kualitas replica, Boros BBM', 'rendah', 'knalpot', '2025-11-19 08:00:11'),
(24, 'Knalpot DBS Thailand', 'Knalpot import Thailand dengan build quality bagus. Banyak dipakai komunitas.', 780000, 2, -3, NULL, 'Kualitas bagus, Harga reasonable, Suara ngebas', 'Perlu setel karbu/injeksi ulang', 'sedang', 'knalpot', '2025-11-19 08:00:11'),
(25, 'Throttle Body ATAKA Racing', 'Throttle Body Racing yang lebih responsif dan stabil.', 800000, 1, -2, NULL, 'BBM lebih stabil, udara masuk lebih besar', 'Harga lebih mahal, Harus tuning ECU agar maksimal', 'rendah', 'throttle_body', '2025-11-19 08:00:11'),
(26, 'Injector BRT SuperJet', 'injector Racing dengan pengeluaran bahan bakar yang deras bertekanan sangat tinggi.', 420000, 1, -4, NULL, 'BBM sesuai kebutuhan balap, performa meningkat', 'Harga lebih mahal, BBM sangat boros', 'rendah', 'injector', '2025-11-19 08:00:11'),
(27, 'Injector BRT 180cc', 'injector Standart dengan pengeluaran bahan bakar bertekanan tinggi.', 360000, 1, -2, NULL, 'BBM sesuai dengan kebutuhan mesin, tekanan lebih besar', 'Harga lebih mahal, BBM lebih boros', 'sedang', 'injector', '2025-11-19 08:00:11'),
(28, 'Throttle Body 32mm BRT', 'Throtle body bore up dari 28mm ke 32mm. Aliran udara lebih besar.', 300000, 0, -1, NULL, 'Tenaga naik signifikan, Top speed naik, Respon gas lebih cepat', 'BBM sedikit boros, Harga mahal, Perlu tuning ECU', 'sedang', 'throttle_body', '2025-11-19 08:00:11'),
(29, 'Injector Racing PROPER', 'Injector aftermarket dengan flow rate lebih besar. Cocok untuk motor harian maupun bore up.', 280000, 1, -1, NULL, 'Semprotan BBM lebih optimal, Lebih murah, Tenaga naik 1 PS', 'Boros BBM, Durabilitas kurang', 'sedang', 'injector', '2025-11-19 08:00:11'),
(30, 'Sensor TPS Racing BRT', 'Sensor TPS yang lebih akurat dalam membaca bukaan throttle', 495000, 0, 0, NULL, 'Sensor lebih akurat dan sensitif', 'Durabilitas tidak sebagus original pabrik', 'sedang', 'tps', '2025-11-19 08:00:11'),
(31, 'Air Funnel Velocity TDR', 'Corong udara racing untuk memperbesar intake. Mudah pasang tanpa modifikasi.', 285000, 0, 0, '', 'Memperbesar pasokan udara ke ruang bakar', 'Efek tidak terlalu signifikan, tidak cocok untuk motor standar, mudah masuk air', 'sedang', 'filter', '2025-11-19 08:00:11'),
(32, 'Re Mapping ECU Standart', 'Jasa untuk mapping/tuning ECU Standart pabrik.', 400000, 1, -1, NULL, 'Penyesuaian untuk mesin bore up, Lebih murah dibanding beli ECU Racing', 'Perlu tenaga ahli dan berpengalaman, Resiko error yang tinggi.', 'tinggi', 'ecu', '2025-11-19 08:00:11'),
(33, 'Koil Racing TDR Blue Thunder', 'Koil racing dengan output voltage lebih tinggi. Percikan api lebih kuat.', 385000, 1, 1, NULL, 'Pembakaran lebih sempurna, Tarikan lebih enteng, Hemat BBM sedikit', 'Perlu busi racing untuk maksimal', 'sedang', 'koil', '2025-11-19 08:00:11'),
(34, 'Kabel Busi Racing Hurricane', 'Kabel busi silicone dengan tahanan rendah. Penghantar listrik lebih baik.', 125000, 0, 1, NULL, 'Harga murah, Mudah pasang, Mesin lebih halus', 'Efek tidak terlalu terasa', 'sedang', 'kabel_busi', '2025-11-19 08:00:11'),
(35, 'ECU Juken 5 Vario 160', 'ECU aftermarket dengan fitur mapping custom, launch control, dan data logger.', 2500000, 4, -10, NULL, 'Tenaga maksimal, Bisa custom mapping, Fitur lengkap', 'Harga sangat mahal, Perlu tuning dyno', 'rendah', 'ecu', '2025-11-19 08:00:11'),
(36, 'Shock Belakang OHLINS HO231', 'Shock absorber adjustable dengan kualitas terbaik dunia, cocok untuk kebutuhan balap.', 7500000, 0, 0, NULL, 'Handling jauh lebih baik, Bisa disetel, Awet dan presisi', 'Harga sangat mahal', 'rendah', 'shock', '2025-11-19 08:00:11'),
(37, 'Shock Belakang YSS G-Plus', 'Shock absorber adjustable dengan 5 level preload. Kualitas Thailand.', 1450000, 0, 0, NULL, 'Handling jauh lebih baik, Bisa disetel, Awet dan presisi', 'Harga mahal', 'sedang', 'shock', '2025-11-19 08:00:11'),
(38, 'Shock Belakang KTC EVO', 'Shock lokal dengan kualitas bagus. Adjustable preload dan rebound.', 900000, 0, 0, NULL, 'Harga terjangkau, Kualitas bagus, Garansi 1 tahun', 'Tidak sehalus YSS', 'sedang', 'shock', '2025-11-19 08:00:11'),
(39, 'Per Shock Depan TDR', 'Per shock depan aftermarket lebih keras. Handling lebih stabil.', 185000, 0, 0, NULL, 'Handling lebih stabil, Harga murah, Mudah pasang', 'Kenyamanan berkurang sedikit', 'sedang', 'per_shock', '2025-11-19 08:00:11'),
(40, 'Steering Damper Matris', 'Stabilizer stang untuk mengurangi wobble di kecepatan tinggi.', 500000, 0, 0, NULL, 'Stabil di kecepatan tinggi, Handling lebih presisi', 'Harga mahal untuk efek yang subtle', 'rendah', 'steering_damper', '2025-11-19 08:00:11'),
(41, 'Ban Michelin Pilot Street 2', 'Ban sport touring dengan compound dual. Grip basah dan kering excellent. Set depan-belakang.', 700000, 0, 0, NULL, 'Grip sangat baik, Awet 15.000 km, Stabil di tikungan', 'Harga premium', 'tinggi', 'ban', '2025-11-19 08:00:11'),
(42, 'Ban Maxxis Victra', 'Ban dengan performa bagus. Value for money terbaik. Set depan-belakang.', 400000, 0, 0, NULL, 'Harga terjangkau, Grip cukup baik, Mudah didapat', 'Umur lebih pendek dari Michelin, Gampang Benjol', 'tinggi', 'ban', '2025-11-19 08:00:11'),
(43, 'Ban Battlax SC', 'Ban dari Bridgestone khusus matic. Compound lembut untuk grip maksimal.', 940000, 0, 0, NULL, 'Grip excellent, Khusus matic, Handling presisi', 'Cepat habis jika agresif, harga sangat mahal', 'rendah', 'ban', '2025-11-19 08:00:11'),
(44, 'Velg Delkevic K-Speed Series', 'Velg CNC super ringan. Bobot 50% lebih ringan dari velg standar.', 3000000, 0, 2, NULL, 'Sangat ringan, Kokoh, Akselerasi lebih cepat, Tampilan premium', 'Harga sangat mahal', 'rendah', 'velg', '2025-11-19 08:00:11'),
(45, 'Velg VND V Speed', 'Velg racing lebar 250-300. Material CNC ringan. Cat powder coating.', 1700000, 0, 1, NULL, 'Bobot ringan, Tampilan keren, Akselerasi lebih enteng', 'Harga mahal, mudah retak / patah', 'sedang', 'velg', '2025-11-19 08:00:11'),
(46, 'Kampas Rem Nissin', 'Kampas rem aftermarket dengan daya cengkram lebih baik. Material semi-metallic.', 145000, 0, 0, NULL, 'Pengereman lebih pakem, Tidak berisik, Awet', 'Harga 2x kampas standar', 'rendah', 'kampas_rem', '2025-11-19 08:00:11'),
(47, 'Kampas Rem TDR', 'Kampas rem racing. Cocok untuk penggunaan touring dan balap.', 95000, 0, 0, NULL, 'Harga terjangkau, Pakem, Mudah didapat', 'Cepat habis jika sering ngerem mendadak', 'sedang', 'kampas_rem', '2025-11-19 08:00:11'),
(48, 'Kampas Rem DAYTONA', 'Kampas rem superstock. Cocok untuk penggunaan harian dan touring.', 80000, 0, 0, NULL, 'Harga terjangkau, Pakem, Mudah didapat', 'Cepat habis jika sering ngerem mendadak', 'tinggi', 'kampas_rem', '2025-11-19 08:00:11'),
(49, 'Disc Brake Depan Black Diamond 260mm', 'Piringan cakram floating 260mm. Lebih besar dari standar (240mm).', 700000, 0, 0, NULL, 'Pengereman lebih kuat, Tidak mudah panas, Tampilan sporty', 'Perlu bracket khusus, Harga lebih mahal', 'rendah', 'disc_rem', '2025-11-19 08:00:11'),
(50, 'Disc Brake Depan Delkevic 260mm', 'Piringan cakram floating 260mm. Lebih besar dari standar (240mm).', 475000, 0, 0, NULL, 'Pengereman lebih kuat, Tidak mudah panas, Tampilan sporty', 'Tidak terlalu floating, Harga sedikit mahal', 'tinggi', 'disc_rem', '2025-11-19 08:00:11'),
(51, 'Disc Brake Belakang DAYTONA 220mm', 'Piringan lebih sporty dan cepat dingin.', 220000, 0, 0, NULL, 'Tidak mudah panas, Tampilan sporty', 'Tidak floating, Harga mahal', 'rendah', 'disc_rem', '2025-11-19 08:00:11'),
(52, 'Master Rem Radial Brembo Replica', 'Master rem radial model Brembo. Feeling rem lebih presisi.', 650000, 0, 0, NULL, 'Feeling rem sangat baik, Tampilan premium', 'Harga mahal, Kualitas replica', 'rendah', 'master_rem', '2025-11-19 08:00:11'),
(53, 'Selang Rem Braided HEL', 'Selang rem jalinan stainless steel. Tidak mengembang saat ditekan.', 285000, 0, 0, NULL, 'Rem lebih pakem, Tidak mengembang, Awet', 'Instalasi perlu bleeding ulang', 'sedang', 'selang_rem', '2025-11-19 08:00:11'),
(54, 'Minyak Rem DOT 4 Motul RBF 660', 'Minyak rem racing dengan titik didih tinggi (325°C). Untuk penggunaan ekstrem.', 185000, 0, 0, NULL, 'Tidak mudah mendidih, Performa konsisten', 'Harga mahal untuk minyak rem', 'rendah', 'minyak_rem', '2025-11-19 08:00:11'),
(55, 'Radiator Big Alumunium QTT', 'Radiator aftermarket dengan core lebih tebal. Pendinginan 30% lebih baik.', 1850000, 0, 0, NULL, 'Mesin lebih dingin, Cocok untuk motor balap', 'Harga sangat mahal', 'rendah', 'radiator', '2025-11-19 08:00:11'),
(56, 'Radiator Alumunium VND', 'Radiator aftermarket dengan banyak core. Pendinginan 20% lebih baik.', 1100000, 0, 0, NULL, 'Mesin lebih dingin, Cocok untuk motor touring/bore up', 'Harga lumayan mahal', 'sedang', 'radiator', '2025-11-19 08:00:11'),
(57, 'Radiator Alumunium ALXD', 'Radiator aftermarket dengan core lebih tebal. Pendinginan 10% lebih baik.', 720000, 0, 0, NULL, 'Mesin lebih dingin, Cocok untuk motor harian, harga lebih murah', 'Kualitas masih dipertanyakan', 'tinggi', 'radiator', '2025-11-19 08:00:11'),
(58, 'Coolant Motul Motocool Expert', 'Coolant premium dengan anti-korosi dan anti-busa. Titik didih 135°C.', 145000, 0, 0, NULL, 'Mesin lebih dingin 5-10°C, Melindungi radiator, Warna hijau keren', 'Harga 3x coolant standar', 'sedang', 'coolant', '2025-11-19 08:00:11'),
(59, 'Selang Radiator SAMCO Racing', 'Selang Radiator yang lebih lebar dan keren.', 60000, 0, 0, NULL, 'Mesin lebih dingin 2-5°C, Arus air lebih lebar, Warna keren', 'Harga lebih mahal', 'tinggi', 'selang_radiator', '2025-11-19 08:00:11'),
(60, 'Tutup Radiator 1.3 Bar', 'Tutup radiator racing dengan tekanan lebih tinggi. Titik didih coolant naik.', 85000, 0, 0, NULL, 'Harga murah, Mudah pasang, Efektif', 'Perlu coolant berkualitas', 'sedang', 'tutup_radiator', '2025-11-19 08:00:11'),
(61, 'Kipas Radiator Tambahan 12V', 'Kipas radiator tambahan untuk membantu pendinginan saat macet.', 375000, 0, 0, NULL, 'Mesin tidak overheat saat macet, Mudah pasang', 'Konsumsi listrik bertambah', 'rendah', 'kipas_radiator', '2025-11-19 08:00:11'),
(62, 'Cover Body Carbon Kevlar', 'Mempercantik tampilan body dan gahar.', 1800000, 0, 0, NULL, 'Tampilan keren, Terlihat Mahal, Aerodinamis', 'Harga mahal, perawatan khusus', 'rendah', 'body', '2025-11-19 08:00:11'),
(63, 'Spion Tomok Rizoma Replica', 'Spion model Rizoma dengan desain aerodinamis. Kaca lebar dan jelas.', 285000, 0, 0, NULL, 'Tampilan keren, Kaca lebar, Aerodinamis', 'Harga lumayan mahal', 'rendah', 'spion', '2025-11-19 08:00:11'),
(64, 'Oli Gardan Motul Gear 300', 'Oli gardan/final gear khusus matic. Melindungi gigi CVT dari aus.', 95000, 0, 1, NULL, 'CVT lebih halus, Gigi lebih awet, Hemat BBM sedikit', 'Perlu ganti setiap 5000 km', 'tinggi', 'oli_gardan', '2025-11-19 08:00:11'),
(65, 'Oli Shock Depan Motul Fork Oil', 'Oli shock depan racing dengan viskositas custom. Handling lebih presisi.', 125000, 0, 0, NULL, 'Shock lebih empuk, Handling lebih baik', 'Perlu bongkar shock', 'sedang', 'oli_shock', '2025-11-19 08:00:11'),
(66, 'Octane Booster Pertamax Turbo', 'Aditif penambah oktan BBM. Dari Pertalite jadi setara Pertamax Turbo.', 45000, 0, 1, NULL, 'Harga murah, Mudah didapat, Efektif', 'Perlu dipakai setiap isi bensin, bahaya apabila takaran tidak sesuai', 'sedang', 'octane_booster', '2025-11-19 08:00:11'),
(67, 'Nano Ceramic Coating Mesin', 'Coating keramik untuk mesin. Mengurangi gesekan internal hingga 15%.', 450000, 0, 1, NULL, 'Mesin lebih halus, Hemat BBM 1-2%, Tenaga naik sedikit', 'Harga mahal, Perlu aplikasi profesional', 'sedang', 'coating', '2025-11-19 08:00:11'),
(68, 'Lampu BI-LED Custom 140 Watt', 'Lampu BI-LED 140W dengan output 20000 lumens. Plug n Play.', 5400000, 0, 0, NULL, 'Sangat terang dan keren, Awet 30.000 jam', 'Harga sangat mahal, aki harus kuat', 'sedang', 'lampu', '2025-11-19 08:00:11'),
(69, 'Klakson Denso Waterproof', 'Klakson waterproof dengan suara 110 dB. Sangat keras dan jelas.', 145000, 0, 0, NULL, 'Suara sangat keras, Tahan air, Awet', 'Bisa bikin kaget orang', 'sedang', 'klakson', '2025-11-19 08:00:11'),
(70, 'Alarm Remote Vinyx', 'Alarm motor dengan remote control. Fitur starter jarak jauh dan sensor getar.', 285000, 0, 0, NULL, 'Keamanan lebih baik, Remote starter, Sensor getar', 'Instalasi agak rumit', 'rendah', 'alarm', '2025-11-19 08:00:11'),
(71, 'Speedometer Digital Koso Remora', 'Speedometer digital dengan fitur RPM, voltmeter, dan shift light.', 900000, 0, 0, NULL, 'Tampilan keren, Fitur lengkap, Presisi tinggi', 'Harga mahal, Instalasi rumit', 'rendah', 'speedometer', '2025-11-19 08:00:11'),
(72, 'Grip Stang Domino Racing', 'Grip stang racing dengan bahan rubber lembut. Tidak licin saat hujan.', 145000, 0, 0, NULL, 'Nyaman digenggam, Tidak licin, Tampilan sporty', 'Hanya estetika dan kenyamanan', 'sedang', 'lainnya', '2025-11-19 08:00:11'),
(73, 'Jok Custom Latex', 'Jok custom dengan busa latex lebih empuk dan cover kulit sintetis. Nyaman untuk touring.', 650000, 0, 0, NULL, 'Sangat nyaman, Tidak panas, Custom design', 'Harga mahal', 'sedang', 'jok', '2025-11-19 08:00:11'),
(74, 'Paket Bore Up 63mm BRT Carbon Ceramic + ECU Juken', 'Paket bore up dari 160cc ke 170cc. Termasuk piston, seher, gasket serta dengan ECU Racing. Tenaga naik signifikan.', 3800000, 5, -12, NULL, 'Tenaga naik 4-5 PS, Top speed naik 15 km/jam, Kualitas Baik', 'Sangat boros BBM, Harga mahal, Perlu tuning/mapping ECU', 'rendah', 'bore_up', '2025-11-19 08:00:11'),
(75, 'Paket Bore Up 65mm', 'Cylinder Ceramic + Piston forged racing diameter 65mm. Lebih kuat dan ringan dari piston standar.', 2100000, 2, -6, NULL, 'Kompresi lebih tinggi, Tahan panas, Ringan', 'Harga lumayan, Boros BBM, Durabilitas berkurang', 'rendah', 'bore_up', '2025-11-19 08:00:11'),
(76, 'Camshaft Standar BRT', 'Noken as standart/touring dengan durasi lebih panjang. Valve lift lebih tinggi.', 550000, 1, -1, NULL, 'Tenaga atas sedikit bertambah, RPM bisa lebih tinggi', 'Tenaga bawah agak berkurang, Perlu tuning valve', 'tinggi', 'camshaft', '2025-11-19 08:00:11'),
(77, 'Camshaft Touring BRT', 'Noken as touring/bore up dengan durasi lebih panjang. Valve lift lebih tinggi.', 600000, 2, -1, NULL, 'Tenaga atas bertambah, RPM bisa lebih tinggi', 'Tenaga bawah lumayan berkurang, Perlu tuning valve', 'sedang', 'camshaft', '2025-11-19 08:00:11'),
(78, 'Camshaft Racing BRT', 'Noken as balap/racing dengan durasi sangat panjang. Valve lift sangat tinggi.', 750000, 4, -1, NULL, 'Tenaga atas sangat bertambah, RPM bisa sangat tinggi', 'Tenaga bawah berkurang, Perlu tuning valve', 'rendah', 'camshaft', '2025-11-19 08:00:11'),
(79, 'Jasa Porting Polish Head Cylinder', 'Jasa porting polish cylinder head untuk aliran udara lebih lancar. Dikerjakan profesional.', 400000, 1, -1, NULL, 'Tenaga naik 1-2 PS, Respon gas lebih cepat', 'Harga mahal, Perlu tuning ulang dan penyesuaian part', 'sedang', 'porting', '2025-11-19 08:00:11'),
(80, 'Head Porting CNC SRS', 'Cylinder Head Racing Porting CNC, Menambah pasokan udara serta bahan bakar.', 1600000, 1, -1, NULL, 'Tenaga mesin terasa lega/plong, Cocok untuk mesin bore up', 'Harga mahal, BBM boros', 'rendah', 'porting', '2025-11-19 08:00:11'),
(81, 'Per Klep Racing Koizumi', 'Per klep racing dengan rating lebih keras. Mencegah valve float di RPM tinggi.', 350000, 1, 0, NULL, 'RPM limiter bisa dinaikkan, Harga lumayan mahal', 'Berat untuk mesin standart, Perlu bongkar cylinder head', 'sedang', 'per_klep', '2025-11-19 08:00:11'),
(82, 'Aki Lithium TDR Featherweight', 'Aki lithium dengan bobot 70% lebih ringan dari aki basah. Kapasitas sama.', 965000, 0, 1, NULL, 'Sangat ringan (600 gram), Tidak perlu air aki, Awet 5 tahun', 'Harga 5x aki standar', 'sedang', 'aki', '2025-11-19 08:00:11'),
(83, 'Knalpot Titanium Full System', 'Knalpot full titanium. Bobot hanya 1.2 kg (standar 3.5 kg).', 4500000, 3, -3, NULL, 'Sangat ringan, Tidak berkarat, Tenaga naik', 'Harga sangat mahal', 'rendah', 'knalpot', '2025-11-19 08:00:11'),
(84, 'Swing Arm Alumunium CNC', 'Swing Arm CNC dengan tampilan sporty dan lebih ringan.', 2100000, 0, -2, NULL, 'Sangat ringan, Tidak berkarat, Lebih Stabil', 'Harga sangat mahal, Tidak sekokoh standart', 'rendah', 'swing_arm', '2025-11-19 08:00:11'),
(85, 'Baut Titanium Full Set', 'Set lengkap baut titanium untuk seluruh motor. Bobot 60% lebih ringan.', 4760000, 0, 0, NULL, 'Ringan, Tidak berkarat, Tampilan premium', 'Harga sangat mahal untuk baut', 'rendah', 'baut', '2025-11-19 08:00:11'),
(86, 'Kaca Spion Convex Wide', 'Kaca spion cembung lebar. Pandangan lebih luas 30%.', 145000, 0, 0, NULL, 'Blind spot berkurang, Harga murah, Mudah pasang', 'Objek terlihat lebih jauh', 'tinggi', 'spion', '2025-11-19 08:00:11'),
(87, 'Sarung Jok Anti Panas', 'Sarung jok dengan bahan reflektif. Jok tidak panas saat parkir di terik.', 85000, 0, 0, NULL, 'Jok tidak panas, Harga murah, Mudah pasang', 'Tampilan kurang bagus', 'tinggi', 'jok', '2025-11-19 08:00:11'),
(88, 'Dry Clutch Conversion Kit', 'Konversi kopling basah ke kering. Seperti Ducati. Suara khas \"clack-clack\".', 5500000, 1, 0, NULL, 'Akselerasi lebih tinggi, slip sangat kecil, Suara khas racing', 'Harga sangat mahal, Perlu perawatan khusus', 'rendah', 'cvt_kopling', '2025-11-19 08:00:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aturan`
--
ALTER TABLE `aturan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_prioritas` (`prioritas_level`),
  ADD KEY `idx_kategori` (`kategori`),
  ADD KEY `idx_kondisi` (`kondisi`(100)),
  ADD KEY `idx_prioritas_kategori` (`prioritas_level`,`kategori`);

--
-- Indexes for table `upgrades`
--
ALTER TABLE `upgrades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_kategori` (`kategori`),
  ADD KEY `idx_biaya` (`biaya`),
  ADD KEY `idx_nama` (`nama`),
  ADD KEY `idx_kategori_biaya` (`kategori`,`biaya`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aturan`
--
ALTER TABLE `aturan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=92;

--
-- AUTO_INCREMENT for table `upgrades`
--
ALTER TABLE `upgrades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

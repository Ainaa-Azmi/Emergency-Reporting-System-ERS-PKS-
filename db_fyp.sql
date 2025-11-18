-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jan 19, 2022 at 04:03 PM
-- Server version: 5.7.34-log
-- PHP Version: 7.4.24

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_fyp`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id_admin` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `password` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id_admin`, `username`, `role`, `password`) VALUES
(1, 'ERSPKS', 'ERTPKS', '0ba99f4b4c6b9ffc7b497ac5a43e0d61b46612e6'),
(2, 'PENGARAHPKS', 'PENGARAH', '0ba99f4b4c6b9ffc7b497ac5a43e0d61b46612e6');

-- --------------------------------------------------------

--
-- Table structure for table `report`
--

CREATE TABLE `report` (
  `id_report` int(11) NOT NULL,
  `types_of_report` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `ic_no` varchar(255) NOT NULL,
  `phone_num` varchar(13) NOT NULL,
  `staff_student_id` varchar(255) NOT NULL DEFAULT '',
  `gender` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `incident_location` varchar(255) NOT NULL,
  `incident_date` date NOT NULL,
  `incident_time` time NOT NULL,
  `report` text NOT NULL,
  `file` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'PENDING',
  `hide` tinyint(4) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `report`
--

INSERT INTO `report` (`id_report`, `types_of_report`, `name`, `ic_no`, `phone_num`, `staff_student_id`, `gender`, `category`, `state`, `email`, `incident_location`, `incident_date`, `incident_time`, `report`, `file`, `status`, `hide`) VALUES
(10, 'JKKP6', 'Nurul Nazifa', '010910130314', '', '05ddt19f1020', 'FEMALE', 'STUDENT', 'SARAWAK', 'nurulnazifa702@gmail.com', 'blok H', '2021-12-20', '08:40:00', 'Sukacita dimaklumkan bahawa Politeknik Kuching Sarawak akan dikunjungi oleh Pegawai Penguatkuasa Kemenetrian Kesihatan Malaysia bagi Pemeriksaan Mengejut Bersepadu berkenaan Pematuhan Terhadap SOP Covid-19, Denggi dan Zon Larangan Merokok di seluruh kampus Politeknik Kuching Sarawak.	\r\n\r\n3.	Oleh yang demikian,seluruh warga Politeknik Kuching Sarawak hendaklah sentiasa mengamalkan SOP bagi pencegahan wabak Covid-19 dan pengawalan wabak denggi. Pada masa yang sama, kawasan kampus Politeknik Kuching Sarawak merupakan zon larangan merokok dan semua warga adalah dikehendaki akur kepada perkara ini. \r\n\r\n4.     Kegagalan mematuhi SOP pencegahan wabak Covid-19 dan pengawalan wabak denggi serta pematuhan kepada zon larangan merokok boleh mengakibatkan YBrs. Dr./Sr./Ts./Tuan/Puan didenda dan dikenakan tindakan oleh pihak berkuasa. \r\n\r\n5.	Sehubungan dengan itu, perhatian YBrs. Dr./Sr./Ts./Tuan/Puan amatlah dihargai dan didahului dengan ucapan terima kasih. \r\n', 'Carta Organisasi PKS - Pengurusan New A3 2 (4).jpg', 'COMPLETE', 1),
(24, 'JKKP6', 'NAZIFA', '010910130314', '01162111613', '', 'FEMALE', 'VISITOR', 'SARAWAK', 'nurulnazifa702@gmail.com', 'JTMK', '2022-01-06', '14:51:00', 'ACCIDENT ON 6/1/2022', '', 'PENDING', 0),
(25, 'JKKP6', 'AINAA AZMI', '010308100972', '01162111613', '05ddt19f1004', 'FEMALE', 'STUDENT', 'SELANGOR', 'ainaaazmi01@gmail.com', 'jtmk', '2022-01-06', '14:54:00', 'accident ', 'accident.jpg', 'COMPLETE', 0),
(26, 'JKKP6', 'NAZIFA', '010910130314', '0116111613', '', 'FEMALE', 'VISITOR', 'SELANGOR', 'nurulnazifa702@gmail.com', 'JTMK', '2022-01-06', '20:08:00', 'JTMK', '', 'PENDING', 0),
(27, 'JKKP7', 'TESTING', '988524524567', '0121541445', '', 'MALE', 'VISITOR', 'SABAH', 'TESTTING@GMAIL.COM', 'PKS', '2025-01-11', '00:01:00', 'TESTING', '', 'PENDING', 0);

-- --------------------------------------------------------

--
-- Table structure for table `residents_details`
--

CREATE TABLE `residents_details` (
  `name` varchar(50) NOT NULL,
  `ic_no` varchar(255) NOT NULL,
  `phone_num` varchar(12) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `staff_student_id` varchar(225) NOT NULL,
  `category` varchar(50) NOT NULL,
  `state` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `validation_status` tinyint(1) NOT NULL DEFAULT '0',
  `random_string` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `residents_details`
--

INSERT INTO `residents_details` (`name`, `ic_no`, `phone_num`, `gender`, `staff_student_id`, `category`, `state`, `email`, `password`, `validation_status`, `random_string`) VALUES
('AINAA AZMI', '010308100972', '01162111613', 'FEMALE', '05DDT19F1004', 'STUDENT', 'SELANGOR', 'ainaaazmi01@gmail.com', '40bd001563085fc35165329ea1ff5c5ecbdbbeef', 1, 'XgG4I6XEb6'),
('Nurul Nazifa ', '010910130314', '01131563408', 'FEMALE', '05DDT19F1020', 'STUDENT', 'SARAWAK', 'nurulnazifa702@gmail.com', '9953543ea5a57158d7007e3b1f9d1a6129a53557', 0, '5UT6pn14hR'),
('Azhar Abd Hamid', '000000000000', '', 'MALE', '1985', 'PKS STAFF', 'JOHOR', 'azharpoliku@gmail.com', '99efc50a9206bde3d7a8e694aad8e138ca7dc3f7', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `subscribe_noti`
--

CREATE TABLE `subscribe_noti` (
  `id` int(11) NOT NULL,
  `subvalue` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `subscribe_noti`
--

INSERT INTO `subscribe_noti` (`id`, `subvalue`) VALUES
(2, 'a:4:{s:8:\"endpoint\";s:234:\"https://updates.push.services.mozilla.com/wpush/v2/gAAAAABhuu0vA34jabf8EMKLetgOd-eaet1_5UrZAOf3rl0BVe0rA2Kui8CKxswIeM8AWGEu9_gXL_LqqJDuwHVk2UipFbB5Hw9Od7WQ2QnZFy4XIbfjTATX9E8aWoZXvFu1gaJW7stGbi-bHoLwYw7f6UpdKIm-WaEJpE-L7-rg7DTd56OYec0\";s:9:\"publicKey\";s:88:\"BCWDp+xDRW5KGs8GYLvd2o8+YwvdbYzTXtt2f9RHEpClT943tu3Ovhv3lJDw7xNFvNtospGRBc08m71nD5V7ISU=\";s:9:\"authToken\";s:24:\"FYWEOHaXD7bMdTrn6/P4WA==\";s:15:\"contentEncoding\";s:6:\"aesgcm\";}'),
(4, 'a:4:{s:8:\"endpoint\";s:188:\"https://fcm.googleapis.com/fcm/send/c6C2wAVtkZU:APA91bHbwfV3XShPRPvA0aXLD75NHS697DnlD8v9DfmOWUMVx4W_w2cAF_DT4EbAmqM0nIv3HyA_vgO46t6UK5ILjQtp26fv0hG4Sca4LAJjQgVff8JAMfh1kQN69Jmsivn-fh-_c0RT\";s:9:\"publicKey\";s:88:\"BLWtCZKx6l96+7IzlloaaPpDBkESZele67TgPHMtl+YjTXvw+29ATFml7Zu5Nzq2mFbv4Tmi42XkA7qeH9xRcsU=\";s:9:\"authToken\";s:24:\"xDF7FGZ67l7PCbRPPU7/sg==\";s:15:\"contentEncoding\";s:9:\"aes128gcm\";}'),
(5, 'a:4:{s:8:\"endpoint\";s:188:\"https://fcm.googleapis.com/fcm/send/cQczlxSeZCM:APA91bEJLO-GR-d_zmzqHeBMV_W0Uw9M5kAzgK_zCx5VcDuczxA0yC8kYSxvC015Gmb-lhoVKL-1Y47_swCxfFxXRZbEEuxza90-ksztvZ9b2Dn_FbzKb4VqBEheczgqcRwV84FYztCi\";s:9:\"publicKey\";s:88:\"BER6FmDhfK2liR2eFt0s6tVym13+bPhWIfGILxJu1UL5LkRj4xSmJIlZhd+ijq146cgEbruipqsTPqZdMKH7Wv4=\";s:9:\"authToken\";s:24:\"BK99Q2XUdOyJGvrtwdmHQg==\";s:15:\"contentEncoding\";s:9:\"aes128gcm\";}'),
(10, 'a:4:{s:8:\"endpoint\";s:188:\"https://fcm.googleapis.com/fcm/send/ejZv9ryyZHw:APA91bGS336ncsomhSXJ-A_NTqZlPsCyh-HRnQ9HdWXRXHteChQeufURYJ8kGqh3Ckfk2UnBM8p9CiPawVybGA7qtl0aMPZ5sZsZDjcxET8hZKQQOZ7k79lcoyQqNrTTaTPNZE_FOmgz\";s:9:\"publicKey\";s:88:\"BA2gBxqxAi/vKMLtjtAgN3bKbnR7nJ0hQHD/ZcPnf92744+WM08QcV48bjLoew80BVVrDb42BlvYgvOtboPV084=\";s:9:\"authToken\";s:24:\"1H4TdsiCWede8qvlGKB5Qw==\";s:15:\"contentEncoding\";s:9:\"aes128gcm\";}');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id_admin`);

--
-- Indexes for table `report`
--
ALTER TABLE `report`
  ADD PRIMARY KEY (`id_report`);

--
-- Indexes for table `residents_details`
--
ALTER TABLE `residents_details`
  ADD PRIMARY KEY (`staff_student_id`(100));

--
-- Indexes for table `subscribe_noti`
--
ALTER TABLE `subscribe_noti`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id_admin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `report`
--
ALTER TABLE `report`
  MODIFY `id_report` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `subscribe_noti`
--
ALTER TABLE `subscribe_noti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

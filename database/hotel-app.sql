-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 14, 2026 at 01:29 PM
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
-- Database: `hotel-app`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image_1` varchar(255) NOT NULL,
  `image_2` varchar(255) DEFAULT NULL,
  `image_3` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `title`, `image_1`, `image_2`, `image_3`, `description`, `content`, `created_at`, `updated_at`) VALUES
(1, 'درباره هتل لوکس گرند', '1785511306_pexels-media-13516410.jpeg', '1785505065_hotelPic.jpg', '1785505380_aboutus_3.jpg', 'اقامتی لوکس، آرام و خاطره‌انگیز با خدماتی حرفه‌ای در محیطی مدرن و دلنشین.', 'هتل لوکس گرند با هدف ارائه تجربه‌ای متفاوت از اقامت، فعالیت خود را بر پایه کیفیت، آسایش و رضایت مهمانان آغاز کرده است. این مجموعه با بهره‌گیری از معماری مدرن، اتاق‌های مجهز، سوئیت‌های لوکس و امکانات رفاهی کامل، محیطی آرام و دلپذیر را برای مسافران فراهم کرده است.\r\n\r\nموقعیت مکانی مناسب هتل، دسترسی آسان به مراکز تجاری، گردشگری و تفریحی شهر را امکان‌پذیر می‌سازد و آن را به انتخابی ایده‌آل برای سفرهای کاری و خانوادگی تبدیل کرده است.\r\n\r\nامکانات هتل شامل اینترنت پرسرعت رایگان، رستوران با منوی متنوع ایرانی و بین‌المللی، کافی‌شاپ، پارکینگ اختصاصی، خدمات خانه‌داری، پذیرش ۲۴ ساعته، سیستم تهویه مطبوع، آسانسور و خدمات رزرو آنلاین است.\r\n\r\nتیم حرفه‌ای و مجرب هتل همواره در تلاش است تا با ارائه خدماتی باکیفیت و برخوردی صمیمانه، اقامتی آسوده و خاطره‌انگیز را برای مهمانان رقم بزند. رضایت و اعتماد شما بزرگ‌ترین سرمایه ماست و امیدواریم در هر سفر، هتل لوکس آریانا انتخاب نخست شما باشد.', '2026-06-09 17:22:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cafe`
--

CREATE TABLE `cafe` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` bigint(20) NOT NULL,
  `cat_id` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafe`
--

INSERT INTO `cafe` (`id`, `title`, `image`, `description`, `price`, `cat_id`, `status`, `created_at`, `updated_at`) VALUES
(17, 'پاستا چیکن آلفردو', 'pasta-shir.jpg', 'توضیحات', 400000, 15, 1, '2026-07-07 01:20:24', NULL),
(21, 'پیتزا مخصوص', 'Pizza.jpg', 'توضیحات', 700000, 19, 1, '2026-07-10 01:34:22', NULL),
(26, 'پیتزا پپرونی', '1784175718_Pizza.jpg', 'توضیحات', 700000, 19, 1, '2026-07-16 04:21:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cafe_category`
--

CREATE TABLE `cafe_category` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cafe_category`
--

INSERT INTO `cafe_category` (`id`, `title`, `image`, `description`, `created_at`, `updated_at`) VALUES
(15, 'پاستاها', 'pasta-shir.jpg', 'انواع پاستاهای آلفردو، بلونز، پنه، لازانیا و اسپاگتی با سس‌های متنوع و مواد اولیه باکیفیت.', '2026-07-06 16:50:03', NULL),
(18, 'کیک و دسر', '', 'انواع کیک‌های روز، چیزکیک، براونی، تیرامیسو، وافل، پنکیک، بستنی و دسرهای خانگی با طعمی لذیذ و تازه.', '2026-07-08 01:02:51', NULL),
(19, 'پیتزاها', 'Pizza.jpg', 'انواع پیتزاهای ایتالیایی و آمریکایی با مواد اولیه تازه مانند پپرونی، مرغ و قارچ، مخصوص، سبزیجات و چهار پنیر.', '2026-07-10 01:33:34', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` tinytext NOT NULL,
  `message` text NOT NULL,
  `status` int(4) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_us`
--

INSERT INTO `contact_us` (`id`, `name`, `email`, `phone`, `message`, `status`, `created_at`, `updated_at`) VALUES
(4, 'مهدی', 'mahdi.tayeb@gmail.com', '09935533082', 'هتل گرند انتخاب عالی برای یک اقامت لوکس و آرامش‌بخشبود. دکوراسیون داخلی فوق‌العاده شیک، تخت‌های نرم و راحت، و چشمانداز بی‌نظیر به شهر، همه‌چیز بی‌نقص بود. کافه هتل با قهوه‌های عالی و فضای دنجش، لحظات لذت‌بخشی را برای من رقم زد. ارزش هر تومنی که پرداخت کردم را داشت.', 0, '2026-07-08 00:27:45', NULL),
(5, 'مبینا', 'mobi.memom@gmail.com', '09109979550', 'اقامت فوق‌العاده‌ای در هتل گرند داشتم. اتاق‌ها بسیار تمیز و مدرن بودند و کارکنان با لبخند و احترام کامل پاسخگوی همه نیازهای ما بودند. صبحانه‌های متنوع و با کیفیت، تجربه‌ای فراموش‌نشدنی برای من و خانوادم ساخت. حتماً دوباره به این هتل برمی‌گردم. بهترین هتلی که تا حالا رفتم!', 0, '2026-08-09 19:51:07', NULL),
(6, 'ترلان', 'tarlan.tayeb@gmail.com', '09109979555', 'ازلحظه ورود تا خروج، همه‌چیز در هتل گرند عالی بود. پذیرش سریع و حرفه‌ای، اتاق‌های بزرگ با امکانات کامل، استخر تمیز و مدرن، و رستوران با غذاهای خوشمزه. موقعیت مکانی هتل هم عالی است و به همه جا دسترسی راحت دارید. پیشنهاد می‌کنم حتماً از خدمات اسپا هم استفاده کنید. تجربه‌ای رویایی و خاطره‌انگیز!', 0, '2026-08-10 21:56:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `doc_reservation`
--

CREATE TABLE `doc_reservation` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `national_number` varchar(255) NOT NULL,
  `phone_number` varchar(12) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` tinytext DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doc_reservation`
--

INSERT INTO `doc_reservation` (`id`, `reservation_id`, `room_id`, `first_name`, `last_name`, `national_number`, `phone_number`, `image`, `description`, `status`, `created_at`, `updated_at`) VALUES
(9, 7, 4, 'مبینا', 'اصغری زاده', '0371223456', '09109984199', '1785618745_1.png', 'توضیحات', 1, '2026-07-31 23:44:06', NULL),
(10, 5, 9, 'مبینا', 'اصغری زاده', '0372584977', '09109979550', '1785618740_1.png', 'توضیحات', 1, '2026-07-31 23:47:57', NULL),
(11, 2, 10, 'مبینا', 'اصغری زاده', '0372584978', '09935533082', '1785618733_1.png', 'توضیحات', 0, '2026-08-01 13:30:06', NULL),
(12, 2, 10, 'مینا', 'طیب', '0372584222', '09109979000', '1785617742_1.png', 'توضیحات', 0, '2026-08-01 13:34:50', NULL),
(13, 7, 4, 'ترلان', 'طیب', '0375678987', '09874567876', '1785630618_1.png', 'توضیحات', 1, '2026-08-01 22:27:23', NULL),
(15, 7, 4, 'ترانه', 'طیب', '0375678980', '09874567841', '1785630661_1.png', 'توضیحات', 0, '2026-08-01 22:27:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `price` bigint(20) NOT NULL,
  `count` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `description` tinytext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`id`, `user_id`, `room_id`, `start_date`, `end_date`, `start_time`, `end_time`, `price`, `count`, `status`, `description`, `created_at`, `updated_at`) VALUES
(2, 1, 10, '2026-07-22', '2026-07-31', '14:43:00', '13:23:00', 800000, 5, 3, 'توضیحات', '2026-07-21 13:55:49', NULL),
(4, 7, 12, '2026-07-23', '2026-07-30', '14:43:00', '13:23:00', 500000, 4, 0, 'توضیحات', '2026-07-23 12:02:32', NULL),
(5, 6, 9, '2026-07-25', '2026-12-24', '14:43:00', '13:23:00', 800000, 5, 0, 'توضیحات', '2026-07-23 12:18:21', NULL),
(7, 4, 4, '2026-07-31', '2026-08-07', '00:00:00', '12:00:00', 800000, 3, 0, 'توضیحات\r\n', '2026-07-31 10:01:31', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `type_id` int(11) NOT NULL,
  `room_number` varchar(255) NOT NULL,
  `count` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `title`, `type_id`, `room_number`, `count`, `image`, `description`, `status`, `created_at`, `updated_at`) VALUES
(4, 'اتاق ساحل', 3, 'A11', 5, '1785788265_pexels-media-26859031.jpeg', 'اتاقی با دسترسی مستقیم به ساحل طلایی، جایی که شن‌های نرم و آب‌های زلال دریا در انتظار شما هستند. اتاق \"ساحل\" با فضای باز و پرنور، طراحی شده برای عاشقان آفتاب، پیاده‌روی روی شن‌های گرم و شنیدن صدای آرامش‌بخش امواج. بالکن بزرگ و دلباز این اتاق، مکانی ایده‌آل برای صبحانه‌های آفتابی و عصرانه‌های رویایی در کنار دریا است. با امکانات کامل و دکوراسیونی الهام‌گرفته از طبیعت ساحل، هر لحظه از اقامت خود را در این اتاق، به تجربه‌ای لذت‌بخش و فراموش‌نشدنی تبدیل کنید.', 1, '2026-07-04 13:06:04', NULL),
(7, 'اتاق دریا', 9, 'A15', 4, '1785788270_pexels-media-38183822.jpeg', 'صدای امواج، نسیم خنک دریا و چشماندازی بی‌پایان از آب‌های نیلگون، این همان چیزی است که اتاق \"دریا\" به شما هدیه می‌دهد. با پنجره‌های بزرگ رو به دریا، هر لحظه از اقامت خود را با تماشای طلوع آفتاب بر روی آب‌های آرام و یا غروب خورشید در افق دریا، به خاطره‌ای فراموش‌نشدنی تبدیل کنید. طراحی این اتاق با الهام از رنگ‌های دریا و شن، آرامشی عمیق را به مهمانان منتقل می‌کند. اگر به دنبال فرار از شلوغی روزمره و پناه بردن به آغوش طبیعت هستید، اتاق \"دریا\" بهترین انتخاب شماست.', 1, '2026-07-05 22:47:53', NULL),
(9, 'اتاق زیبا', 2, 'A12', 5, '1785788277_pexels-media-34956629.jpeg', 'اتاقی که در هر گوشه‌اش زیبایی جریان دارد. از دکوراسیون شیک و مدرن گرفته تا مبلمان با کیفیت و جزئیات دقیق، همه چیز در اتاق \"زیبا\" با سلیقه‌ای هنرمندانه چیده شده است. چشماندازهای خیره‌کننده از طبیعت اطراف، همراه با نورگیرهای بزرگ، فضایی روشن و پرانرژی ایجاد کرده است. این اتاق برای هنردوستان، زوج‌های خوش‌سلیقه و هر کسی که به زیبایی‌های ظریف اهمیت می‌دهد، انتخابی ایده‌آل است. اقامت در اتاق \"زیبا\" یعنی هر روز با زیبایی از خواب بیدار شوید.', 1, '2026-07-07 01:19:43', NULL),
(10, 'اتاق ما', 8, 'A13', 4, '1785788286_pexels-media-27626174.jpeg', '\r\nفضایی صمیمی و گرم، طراحی شده برای خانواده‌ها و گروه‌های دوستانه که به دنبال اقامتی دلنشین و خاطره‌انگیز هستند. اتاق \"ما\" با چیدمانی هوشمندانه، فضای کافی برای حرکت و بازی کودکان را فراهم کرده و در عین حال، گوشه‌های دنجی برای استراحت بزرگ‌ترها دارد. امکانات کامل آشپزخانه، نشیمن جداگانه و تراس خصوصی، این اتاق را به خانه‌ای دور از خانه تبدیل کرده است. لحظات شاد و بی‌دغدغه را در کنار عزیزانتان در این اتاق تجربه کنید.', 1, '2026-07-08 00:38:56', NULL),
(12, 'اتاق رویا', 1, 'A23', 4, '1785788311_pexels-media-271624.jpeg', 'اتاقی رویایی با طراحی مدرن و لوکس، ترکیبی از نورپردازی دلنشین و رنگ‌های آرام‌بخش که شما را به دنیایی از خیال و آرامش می‌برد. این اتاق با تخت‌های نرم و امکانات پیشرفته، برای زوج‌هایی که به دنبال لحظاتی عاشقانه و خاطراتی بی‌نظیر هستند، انتخابی ایده‌آل است. پنجره‌های بزرگ با چشمانداز شهر، طلوع و غروب خورشید را به تماشایی‌ترین شکل ممکن به شما هدیه می‌دهند', 1, '2026-07-16 04:18:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `room_gallery`
--

CREATE TABLE `room_gallery` (
  `id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_gallery`
--

INSERT INTO `room_gallery` (`id`, `room_id`, `image`, `status`, `created_at`, `updated_at`) VALUES
(26, 7, '1785793383_20260803_225339.jpg', 1, '2026-08-03 19:02:11', NULL),
(29, 7, '1785784543_aboutus_3.jpg', 1, '2026-08-03 19:15:43', NULL),
(32, 7, '1785793395_valeriia-bugaiova-_pPHgeHz1uk-unsplash.jpg', 1, '2026-08-03 19:28:42', NULL),
(33, 4, '1785786144_pexels-media-30898458.jpeg', 1, '2026-08-03 19:42:24', NULL),
(39, 4, '1785787009_pexels-media-34496706.jpeg', 1, '2026-08-03 19:56:49', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `room_type`
--

CREATE TABLE `room_type` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room_type`
--

INSERT INTO `room_type` (`id`, `title`, `description`, `status`, `created_at`, `updated_at`) VALUES
(1, 'سوئیت رویال', 'اتاق خواب مجزا، سالن پذیرایی، آشپزخانه، جکوزی، بالکن بزرگ، تلویزیون‌های متعدد، خدمات VIP، مینی‌بار رایگان', 1, '2026-06-30 16:43:43', NULL),
(2, 'اتاق خانوادگی', 'چند تخت، فضای بزرگ، تلویزیون، اینترنت، یخچال، حمام اختصاصی، کمد لباس', 1, '2026-07-04 15:30:09', NULL),
(3, 'اتاق دوتخته دلوکس', 'تمام امکانات سوپریور + مبلمان راحتی، بالکن، وان، تلویزیون هوشمند، دستگاه اسپرسوساز، خدمات روم سرویس ویژه', 1, '2026-07-04 15:30:32', NULL),
(8, 'اتاق سینگل', 'یک تخت یک نفره، تلویزیون، اینترنت، میز کار، حمام اختصاصی، مینی‌بار', 1, '2026-07-08 00:53:12', NULL),
(9, 'اتاق توئین', 'دو تخت یک نفره، تلویزیون، اینترنت، کمد، میز کار، مینی‌بار.', 0, '2026-07-08 01:00:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `address` text NOT NULL,
  `phone` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `title`, `logo`, `description`, `address`, `phone`, `created_at`, `updated_at`) VALUES
(2, 'هتل لوکس گرند', '1785514121_newLogoPink-removebg-preview.png', 'هتل گرند تهران یک هتل ۵ ستاره مدرن است که با ترکیب معماری لوکس، امکانات رفاهی کامل و خدمات حرفه‌ای، اقامتی آرام و خاطره‌انگیز را برای مهمانان فراهم می‌کند. این هتل در یکی از بهترین مناطق تهران واقع شده و دسترسی آسانی به مراکز تجاری، اداری و جاذبه‌های گردشگری شهر دارد.', 'تهران ، سعادت‌آباد ، خیابان بخشایش.', '09109979550', '2026-07-31 10:35:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` tinytext NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'users' COMMENT '1. users 2. admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password`, `phone`, `role`, `created_at`, `updated_at`) VALUES
(1, 'مبینا اصغری زاده', 'mobiaqz', '$2y$10$dqXjf1yeF0l4A/oNZZKVgOksBHvuWHqVLZmjNS/vIo4QnrQfD0RQe', '09109979550', 'admin', '2026-07-09 22:09:49', '2026-07-09 22:09:49'),
(4, 'مهدی طیب', 'meti_tayeb', '$2y$10$uM0bZ7QclG/M3B3h2L4j1erBH159aFAHF0aBnBTDc.tP0/Zrhh03.', '09935533082', 'users', '2026-07-14 22:15:47', '2026-07-14 22:15:47'),
(5, 'مبین اصغری زاده', 'mbnasqari', '$2y$10$SAx5lvmRuf0lVr8hPADbseTWHKB9T9xFhFdzvWQAdEEypxGrQiBG2', '09109962432', 'users', '2026-07-15 21:29:22', '2026-07-15 21:29:22'),
(6, 'ملیکا اصغری زاده', 'meli', '$2y$10$HoanGSN7LH2w2WXaMJVJe.qn30bwyHz9jJ4Mv9eDbGzFiuAtWMRFm', '09924877751', 'users', '2026-07-21 11:31:38', '2026-07-21 11:31:38'),
(7, 'نیلوفر حاج اسماعیلی', 'nill', '$2y$10$JAvSxIb/v7c2HKUqh15DMOM77IaWrZrQFGb4gr6vmTPxIDonNx4DW', '09924877751', 'users', '2026-07-21 11:34:28', '2026-07-21 11:34:28'),
(8, 'نرگس رشیدی', 'nrgs', '$2y$10$dlZ7JvFj5DzLuyXuE3.cTO4lSpkRIm0fM44WW.RwPwyZYTcM8T5sC', '09924877751', 'users', '2026-07-23 07:24:38', '2026-07-23 07:24:38');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cafe`
--
ALTER TABLE `cafe`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cafe_category`
--
ALTER TABLE `cafe_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doc_reservation`
--
ALTER TABLE `doc_reservation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_gallery`
--
ALTER TABLE `room_gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_type`
--
ALTER TABLE `room_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cafe`
--
ALTER TABLE `cafe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `cafe_category`
--
ALTER TABLE `cafe_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `doc_reservation`
--
ALTER TABLE `doc_reservation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `room_gallery`
--
ALTER TABLE `room_gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `room_type`
--
ALTER TABLE `room_type`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

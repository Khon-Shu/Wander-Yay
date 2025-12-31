-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2025 at 10:24 AM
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
-- Database: `wanderyay_useraccounts`
--

-- --------------------------------------------------------

--
-- Table structure for table `aboutus`
--

CREATE TABLE `aboutus` (
  `id` int(11) NOT NULL,
  `Introduction` varchar(500) NOT NULL,
  `OurMission` varchar(500) NOT NULL,
  `Whychoose` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `aboutus`
--

INSERT INTO `aboutus` (`id`, `Introduction`, `OurMission`, `Whychoose`) VALUES
(1, 'WanderYay is dedicated to offering the best travel experiences in Nepal. From relaxing getaways to thrilling adventures, we provide travel packages to ensure your time in Nepal is unforgettable. Our mission is to provide you with a seamless, stress-free travel experience that lets you dive deep into the beauty, adventure, and rich culture of Nepal.', 'Our Mission is simple: To offer travelers curated, easy-to-book travel packages that provide a comprehensive and authentic experience of Nepal. We aim to take the hassle out of planning by offering ready-to-go packages that cover everything from transportation and accommodation to local guides and activities. Whether you\'re a first-time visitor or a seasoned one.\r\n', '<ul>\r\n            <li>Expertly Curated Packages: Our team of local experts has crafted a variety of travel packages that showcase the best of Nepal. From trekking to cultural tours, our packages are designed to suit different interests, budgets, and travel styles.</li>\r\n\r\n            <li>All-Inclusive Tours: We offer fully inclusive packages that take care of all the logistics so you don’t have to worry about a thing.</li>\r\n\r\n            <li>Family-Friendly Itineraries: Whether you\'re looking for a relaxing cultural escape, an adventurous trek, or a family-friendly itinerary, we have something for everyone. Our packages are designed with flexibility in mind to ensure your trip is exactly what you’re looking for.</li>\r\n</ul>');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `package_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL,
  `arrival` date NOT NULL,
  `leaving` date NOT NULL,
  `phone` int(50) NOT NULL,
  `guests` int(50) NOT NULL,
  `id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`package_id`, `name`, `email`, `address`, `arrival`, `leaving`, `phone`, `guests`, `id`) VALUES
(6, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-03', '2024-12-04', 2147483647, 2, 8),
(6, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-03', '2024-12-04', 2147483647, 2, 9),
(5, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-10', '2025-01-23', 2147483647, 2, 10),
(5, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-03', '2024-12-05', 2147483647, 2, 11),
(5, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-03', '2024-12-05', 2147483647, 2, 12),
(2, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-03', '2024-12-05', 2147483647, 2, 13),
(5, 'Ram Magar', 'ram@gmail.com', 'kathmandu', '2024-12-03', '2024-12-05', 2147483647, 2, 14);

-- --------------------------------------------------------

--
-- Table structure for table `contactus`
--

CREATE TABLE `contactus` (
  `id` int(11) NOT NULL,
  `number` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contactus`
--

INSERT INTO `contactus` (`id`, `number`, `email`, `address`) VALUES
(1, '+977-9899999999', 'wanderyay@gmail.com', 'Paknajol, Kathmandu');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `admin` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

CREATE TABLE `package` (
  `id` int(11) NOT NULL,
  `image` varchar(100) NOT NULL,
  `package` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `price` varchar(100) NOT NULL,
  `features` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`id`, `image`, `package`, `description`, `price`, `features`) VALUES
(1, 'images/package1.png', 'Lumbini Spiritual Journey', 'Visit the birthplace of Buddha in Lumbini, a peaceful pilgrimage site with sacred gardens and temples.', '28USD', 'Guided tours to sacred sites, Visit the birthplace of Lord Buddha, Peaceful meditation sessions, Daily spiritual activities, Visit to the Maya Devi Temple, Traditional Nepali cultural experience, Accommodations near the Lumbini Garden, Expert spiritual guides for personal insights, Opportunity for reflection and self-discovery, Transportation included for all visits.'),
(2, 'images/package2.png', 'Chitwan Wildlife Safari', 'Experience a wildlife safari in Chitwan National Park, home to tigers, rhinos, and diverse birdlife and many more.', '25USD', 'Guided jungle safari, Elephant rides, Bird watching in Chitwan National Park, Visit to Tharu Village, Canoeing on the Rapti River, Wildlife photography opportunities, Accommodation near the park, Expert naturalist guides, Explore diverse flora and fauna, Night safari option available.'),
(3, 'images/package3.png', 'Mount Everest Helicopter Tour', 'Enjoy a helicopter ride over Mount Everest, offering breathtaking aerial views of the world’s highest peaks.', '30USD', 'Scenic helicopter ride over the Himalayas, Aerial view of Mount Everest and surrounding peaks, Fly over Khumbu Glacier, Visit Everest Base Camp, Stunning views of the world’s highest peak, Opportunity for photos at Kala Patthar, Experienced pilots with in-depth knowledge of the region, Includes a stop for a close-up view of the Everest region, Luxury helicopter experience, Safety equipment provided.'),
(4, 'images/package4.png', 'Kathmandu Valley Cultural Tour ', 'Explore Kathmandu’s UNESCO World Heritage Sites for a deep cultural experience and a wonderful time.', '25USD', 'Visit UNESCO World Heritage Sites, Explore the historic Durbar Squares of Kathmandu, Bhaktapur, and Patan, Guided tours of Swayambhunath (Monkey Temple), Pashupatinath Temple, and Boudhanath Stupa, Experience Nepali culture and traditions, Visit ancient palaces and temples, Learn about the history of the Kathmandu Valley, Explore local markets and handicraft shops, Visit the Living Goddess Temple, Enjoy traditional Nepali cuisine, Cultural performances and folk dances.'),
(5, 'images/package5.png', 'Everest Base Camp Expedition', ' A challenging trek to the foot of Mount Everest, offering dramatic mountain views and a glimpse into Sherpa life.', '28USD', 'Trek to the base of Mount Everest, Stunning views of Everest, Lhotse, Makalu, and other peaks, Trek through Sherpa villages, Visit Namche Bazaar, Explore Tengboche Monastery, Cross high-altitude passes like the Kongma La, Visit the Khumbu Glacier, Experience the unique culture of the Sherpa people, Acclimatization days to ensure safe trekking, Accommodation in teahouses along the route, Professional guides and porters for safety and assistance.'),
(6, 'images/package6.png', 'Pokhara Serenity Escape', 'Relax in Pokhara by Phewa Lake with activities like boating, paragliding, and mountain hikes for panoramic views.', '25USD', 'Relax by the tranquil Phewa Lake, Boat ride with stunning views of the Annapurna range, Visit the serene World Peace Pagoda, Explore caves like Gupteshwor and Bat Cave, Take a leisurely stroll in the lakeside area, Enjoy breathtaking views of Machapuchare (Fishtail Mountain), Experience adventure activities like paragliding and zip-lining, Visit the International Mountain Museum, Explore waterfalls such as Devi’s Fall and Seti Gorge, Stay in peaceful lakeside resorts with panoramic views.');

-- --------------------------------------------------------

--
-- Table structure for table `queries`
--

CREATE TABLE `queries` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `queries`
--

INSERT INTO `queries` (`id`, `email`, `message`, `name`) VALUES
(3, 'asas@yags', 'asasas', 'Ram'),
(4, 'eae@gmail.com', 'jhvjhvj', 'Arvind '),
(5, 'adj@asjd', 'alskdalksd', 'Arvind'),
(6, 'arvind@gmail.com', 'ajkdgksdjgkasdjgajsd\r\n', 'Arvind'),
(7, 'ram@gmail.com', 'alkb,smfbas', 'Arvind'),
(8, 'arvind@gmail.com', 'akwdhkjfhakwjf', 'Arvind'),
(9, 'arvind@gmail.com', '123\r\n', 'Arvind');

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE `review` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `review` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `review`
--

INSERT INTO `review` (`id`, `name`, `review`) VALUES
(2, 'Ram', 'asasas'),
(3, 'Ram', 'lkahflkashflkashf\r\n'),
(4, 'Ram', 'a;lsfjklasflasflka'),
(5, 'Arvind ', 'hmgcmgcgch'),
(6, 'Arvind', '.afnlksfnalkfnaksfn'),
(7, 'Arvind', 'aklsfh'),
(8, 'Arvind', 'xkvnz,xvnmzv,'),
(9, 'Arvind', 'mnzcvb'),
(10, 'Arvind', 'vjhjv'),
(11, 'Arvind', 'abc\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `welcomemsg`
--

CREATE TABLE `welcomemsg` (
  `id` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `welcomemsg`
--

INSERT INTO `welcomemsg` (`id`, `Name`) VALUES
(1, 'Welcome to WanderYay!');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aboutus`
--
ALTER TABLE `aboutus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contactus`
--
ALTER TABLE `contactus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `package`
--
ALTER TABLE `package`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `queries`
--
ALTER TABLE `queries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `review`
--
ALTER TABLE `review`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `welcomemsg`
--
ALTER TABLE `welcomemsg`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aboutus`
--
ALTER TABLE `aboutus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `contactus`
--
ALTER TABLE `contactus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `package`
--
ALTER TABLE `package`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `queries`
--
ALTER TABLE `queries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `review`
--
ALTER TABLE `review`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `welcomemsg`
--
ALTER TABLE `welcomemsg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Database: `ipt2`
-- Table structure and data for table `books`

CREATE DATABASE IF NOT EXISTS `ipt2`;
USE `ipt2`;

DROP TABLE IF EXISTS `books`;

CREATE TABLE `books` (
  `isbn` VARCHAR(20) NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `author` VARCHAR(100) NOT NULL,
  `year` INT NOT NULL,
  `copies` INT NOT NULL,
  `available` TINYINT(1) NOT NULL,
  `subtitle` VARCHAR(150) DEFAULT NULL,
  `genres` VARCHAR(150) NOT NULL,
  `shelf_floor` INT NOT NULL,
  `shelf_section` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`isbn`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `books` (`isbn`, `title`, `author`, `year`, `copies`, `available`, `subtitle`, `genres`, `shelf_floor`, `shelf_section`) VALUES
('978-971-0000-01', 'Noli Me Tangere', 'Jose Rizal', 1887, 3, 1, NULL, 'Novel,Classic', 2, 'Filipiniana'),
('978-971-0000-02', 'El Filibusterismo', 'Jose Rizal', 1891, 2, 0, NULL, 'Novel,Classic', 2, 'Filipiniana'),
('978-971-0000-03', 'Florante at Laura', 'Francisco Balagtas', 1838, 4, 1, NULL, 'Poetry,Classic', 2, 'Filipiniana'),
('978-971-0000-04', 'Mga Ibong Mandaragit', 'Amado V. Hernandez', 1969, 3, 1, NULL, 'Novel', 2, 'Filipiniana'),
('978-971-0000-05', 'Dekada ''70', 'Lualhati Bautista', 1983, 2, 0, NULL, 'Novel', 2, 'Filipiniana'),
('978-971-0000-06', 'Have Come, Am Here', 'Jose Garcia Villa', 1942, 1, 1, NULL, 'Poetry', 3, 'Literature'),
('978-971-0000-07', 'Smaller and Smaller Circles', 'F.H. Batacan', 2002, 2, 1, NULL, 'Novel,Mystery', 3, 'Fiction'),
('978-971-0000-08', 'Web Programming Made Simple', 'Maria Dela Cruz', 2024, 5, 1, 'PHP, JSON and MySQL for Beginners', 'Textbook,Technology', 1, 'Reference');

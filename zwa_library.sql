-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Хост: 127.0.0.1
-- Время создания: Ноя 25 2024 г., 22:23
-- Версия сервера: 10.4.32-MariaDB
-- Версия PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `zwa_library`
--

-- --------------------------------------------------------

--
-- Структура таблицы `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `admin_email` varchar(255) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `admin_created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `admin_username` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `admin`
--

INSERT INTO `admin` (`admin_id`, `admin_email`, `admin_password`, `admin_created_on`, `admin_username`) VALUES
(1, 'main_admin@gmail.com', '$2y$10$6dyrFKXJ2FcnqlIfLxD3dOrBPmeHiJieaqCGYqm.92NfX3YF2ySfO', '2024-10-19 22:34:07', 'main_admin');

-- --------------------------------------------------------

--
-- Структура таблицы `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `book_name` varchar(100) NOT NULL,
  `book_category` int(11) NOT NULL,
  `book_author` int(11) NOT NULL,
  `book_library` int(11) NOT NULL,
  `book_isbn_number` varchar(20) NOT NULL,
  `book_no_of_copy` int(11) NOT NULL,
  `book_status` enum('Enable','Disable') NOT NULL DEFAULT 'Enable',
  `book_added_on` datetime NOT NULL DEFAULT current_timestamp(),
  `book_updated_on` datetime DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `books`
--

INSERT INTO `books` (`book_id`, `book_name`, `book_category`, `book_author`, `book_library`, `book_isbn_number`, `book_no_of_copy`, `book_status`, `book_added_on`, `book_updated_on`) VALUES
(1, 'Harry Potter and the Philosopher\'s Stone', 3, 1, 1, '978-0747532743', 4, 'Enable', '2024-10-19 23:01:07', '2024-11-20 21:26:15'),
(2, 'A Game of Thrones', 4, 2, 2, '978-0553103540', 2, 'Enable', '2024-10-19 23:01:07', '2024-11-20 15:21:53'),
(3, 'Murder on the Orient Express', 9, 3, 3, '978-0062693662', 4, 'Enable', '2024-10-19 23:01:07', NULL),
(4, 'The Shining', 6, 4, 4, '978-0307743657', 2, 'Enable', '2024-10-19 23:01:07', NULL),
(5, 'The Adventures of Huckleberry Finn', 8, 5, 5, '978-0486280615', 7, 'Enable', '2024-10-19 23:01:07', NULL),
(6, 'Crime and Punishment', 2, 6, 4, '978-0143107637', 5, 'Enable', '2024-10-19 23:01:07', '2024-11-25 18:22:01'),
(7, '1984', 2, 7, 2, '978-0451524930', 4, 'Enable', '2024-10-19 23:01:07', '2024-11-13 21:57:48'),
(8, 'Pride and Prejudice', 7, 8, 1, '978-1503290563', 4, 'Enable', '2024-10-19 23:01:07', NULL),
(9, 'War and Peace', 2, 9, 3, '978-1400079988', 3, 'Enable', '2024-10-19 23:01:07', NULL),
(10, 'The Trial', 3, 10, 5, '978-0805210510', 2, 'Enable', '2024-10-19 23:01:07', '2024-11-20 15:49:03'),
(11, 'Les Misérables', 2, 11, 4, '978-0451419439', 5, 'Enable', '2024-10-19 23:01:07', NULL),
(12, 'The Count of Monte Cristo', 8, 12, 1, '978-1853267333', 2, 'Enable', '2024-10-19 23:01:07', '2024-11-13 21:57:32'),
(13, 'Norwegian Wood', 3, 13, 5, '978-0375704024', 4, 'Enable', '2024-10-19 23:01:07', NULL),
(20, 'CursedChild ', 4, 1, 2, '545454998-1121', 1, 'Enable', '2024-11-10 12:28:49', '2024-11-25 18:39:52');

-- --------------------------------------------------------

--
-- Структура таблицы `book_authors`
--

CREATE TABLE `book_authors` (
  `author_id` int(11) NOT NULL,
  `author_name` varchar(255) NOT NULL,
  `author_status` enum('Enable','Disable') NOT NULL DEFAULT 'Enable',
  `author_created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `author_updated_on` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `book_authors`
--

INSERT INTO `book_authors` (`author_id`, `author_name`, `author_status`, `author_created_on`, `author_updated_on`) VALUES
(1, 'J.K. Rowling', 'Enable', '2024-10-19 22:25:11', NULL),
(2, 'George R.R. Martin', 'Enable', '2024-10-19 22:25:11', NULL),
(3, 'Agatha Christie', 'Enable', '2024-10-19 22:25:11', NULL),
(4, 'Stephen King', 'Enable', '2024-10-19 22:25:11', NULL),
(5, 'Mark Twain', 'Enable', '2024-10-19 22:25:11', NULL),
(6, 'Fyodor Dostoevsky ', 'Enable', '2024-10-19 22:25:11', '2024-11-08 18:59:10'),
(7, 'George Orwell', 'Enable', '2024-10-19 22:25:11', NULL),
(8, 'Jane Austen', 'Enable', '2024-10-19 22:25:11', NULL),
(9, 'Leo Tolstoy ', 'Enable', '2024-10-19 22:25:11', NULL),
(10, 'Franz Kafka', 'Enable', '2024-10-19 22:25:11', NULL),
(11, 'Victor Hugo', 'Enable', '2024-10-19 22:25:11', NULL),
(12, 'Alexandre Dumas', 'Enable', '2024-10-19 22:25:11', NULL),
(13, 'Haruki Murakami', 'Enable', '2024-10-19 22:25:11', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `book_categories`
--

CREATE TABLE `book_categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(255) NOT NULL,
  `category_status` enum('Enable','Disable') NOT NULL DEFAULT 'Enable',
  `category_created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `category_updated_on` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `book_categories`
--

INSERT INTO `book_categories` (`category_id`, `category_name`, `category_status`, `category_created_on`, `category_updated_on`) VALUES
(1, 'Fiction', 'Enable', '2024-10-19 22:22:52', NULL),
(2, 'Non-fiction', 'Enable', '2024-10-19 22:22:52', NULL),
(3, 'Science Fiction', 'Enable', '2024-10-19 22:22:52', NULL),
(4, 'Fantasy', 'Enable', '2024-10-19 22:22:52', '2024-11-25 18:34:27'),
(5, 'Thriller', 'Enable', '2024-10-19 22:22:52', NULL),
(6, 'Horror', 'Enable', '2024-10-19 22:22:52', NULL),
(7, 'Romance', 'Enable', '2024-10-19 22:22:52', NULL),
(8, 'Adventure', 'Enable', '2024-10-19 22:22:52', NULL),
(9, 'Mystery', 'Disable', '2024-10-19 22:22:52', '2024-11-20 22:52:44');

-- --------------------------------------------------------

--
-- Структура таблицы `book_issues`
--

CREATE TABLE `book_issues` (
  `issue_book_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `issue_created` datetime NOT NULL DEFAULT current_timestamp(),
  `issue_return_date` date DEFAULT NULL,
  `issue_book_status` enum('Returned','Not Returned') NOT NULL DEFAULT 'Not Returned'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `book_issues`
--

INSERT INTO `book_issues` (`issue_book_id`, `book_id`, `user_id`, `issue_created`, `issue_return_date`, `issue_book_status`) VALUES
(11, 2, 14, '2024-11-20 15:21:53', '2024-11-20', 'Not Returned'),
(12, 1, 14, '2024-11-20 15:22:10', '2024-11-10', 'Returned'),
(13, 10, 14, '2024-11-20 15:22:30', '2024-11-30', 'Returned'),
(14, 6, 14, '2024-11-20 15:30:41', '2024-12-06', 'Returned');

-- --------------------------------------------------------

--
-- Структура таблицы `book_libraries`
--

CREATE TABLE `book_libraries` (
  `library_id` int(11) NOT NULL,
  `library_name` varchar(255) NOT NULL,
  `library_status` enum('Enable','Disable') NOT NULL DEFAULT 'Enable',
  `library_created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `library_updated_on` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `book_libraries`
--

INSERT INTO `book_libraries` (`library_id`, `library_name`, `library_status`, `library_created_on`, `library_updated_on`) VALUES
(1, 'Národní Knihovna, Prague 1', 'Enable', '2024-10-19 22:31:33', NULL),
(2, 'Městská knihovna, Prague 1', 'Enable', '2024-10-19 22:31:33', NULL),
(3, 'Knihovna Václava Havla, Prague 1', 'Enable', '2024-10-19 22:31:33', NULL),
(4, 'Knihovna Akademie Věd, Prague 2', 'Enable', '2024-10-19 22:31:33', NULL),
(5, 'Univerzitní Knihovna, Prague 5', 'Enable', '2024-10-19 22:31:33', NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_profile_pic` varchar(255) DEFAULT NULL,
  `user_email_address` varchar(255) NOT NULL,
  `user_role` enum('User','Admin') NOT NULL DEFAULT 'User',
  `user_created_on` datetime NOT NULL DEFAULT current_timestamp(),
  `user_updated_on` datetime DEFAULT NULL,
  `user_password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Дамп данных таблицы `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `user_profile_pic`, `user_email_address`, `user_role`, `user_created_on`, `user_updated_on`, `user_password`) VALUES
(8, 'pinkie_pie', 'uploads/67449a344b941.jpg', 'pinkiepie@mail.com', 'User', '2024-11-18 12:32:13', NULL, '$2y$10$hhB7BH9dvFBnFpOodrpsMOaJaDJbgPbxOpyVfV10DfWQYv6.HwQkW'),
(9, 'rarity', 'uploads/67449a9c02ca8.png', 'rarity@mail.com', 'Admin', '2024-11-18 12:39:37', NULL, '$2y$10$ojtmdw1wCIWDtY2stWSD.efddDWFkUgjCz8oExGhdrV.Dg4.fzmhO'),
(12, 'derpy_hooves', 'uploads/67449b66d19aa.jpg', 'derpy_hooves@mail.com', 'User', '2024-11-18 16:48:37', NULL, '$2y$10$xXiKBKTqO8cSj6hha.pDkeDsUFHubh55240Qyxbz8HPvo8JEHWRJS'),
(13, 'apple_jack', '', 'apple_jack@mail.com', 'User', '2024-11-18 17:23:07', NULL, '$2y$10$4CnBggtDuTMjjuHqrupq4eap7vauZlcvUd8ehxLj6pkVX4q8ty4Cy'),
(14, 'limestone_pie', 'uploads/67449902c894a.jpg', 'limestone_pie@mail.com', 'Admin', '2024-11-18 17:27:40', NULL, '$2y$10$COLauPx1Z.zu6UyodJDXheTiuqOoOpKUd/9Kea4oTdNLipmId3U.2'),
(15, 'harry_potter', 'uploads/674493458db55.jpg', 'harry_potter@mail.com', 'User', '2024-11-25 01:13:02', NULL, '$2y$10$/CQJ6/MDOPNJXV.R1XrHROlhDiQ.on1HV96do7n6IIjxZgqSdNhQK');

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Индексы таблицы `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `fk_book_category` (`book_category`),
  ADD KEY `fk_book_author` (`book_author`),
  ADD KEY `fk_book_library` (`book_library`);

--
-- Индексы таблицы `book_authors`
--
ALTER TABLE `book_authors`
  ADD PRIMARY KEY (`author_id`);

--
-- Индексы таблицы `book_categories`
--
ALTER TABLE `book_categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Индексы таблицы `book_issues`
--
ALTER TABLE `book_issues`
  ADD PRIMARY KEY (`issue_book_id`),
  ADD KEY `fk_book` (`book_id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Индексы таблицы `book_libraries`
--
ALTER TABLE `book_libraries`
  ADD PRIMARY KEY (`library_id`);

--
-- Индексы таблицы `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_name` (`user_name`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT для таблицы `book_authors`
--
ALTER TABLE `book_authors`
  MODIFY `author_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT для таблицы `book_categories`
--
ALTER TABLE `book_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT для таблицы `book_issues`
--
ALTER TABLE `book_issues`
  MODIFY `issue_book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT для таблицы `book_libraries`
--
ALTER TABLE `book_libraries`
  MODIFY `library_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT для таблицы `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_book_author` FOREIGN KEY (`book_author`) REFERENCES `book_authors` (`author_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_book_category` FOREIGN KEY (`book_category`) REFERENCES `book_categories` (`category_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_book_library` FOREIGN KEY (`book_library`) REFERENCES `book_libraries` (`library_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ограничения внешнего ключа таблицы `book_issues`
--
ALTER TABLE `book_issues`
  ADD CONSTRAINT `fk_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

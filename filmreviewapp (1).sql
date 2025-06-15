-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 15, 2025 at 11:15 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `filmreviewapp`
--

DELIMITER $$
--
-- Procedures
--
DROP PROCEDURE IF EXISTS `CheckFilmInWatchList`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `CheckFilmInWatchList` (IN `in_filmId` INT, IN `in_userId` INT)   BEGIN
    DECLARE film_exists INT;

    SELECT COUNT(*) INTO film_exists
    FROM userwatchlist
    WHERE FilmID = in_filmId AND UserID = in_userId;

    SELECT IF(film_exists > 0, 1, 0) AS IsInWatchList;
END$$

DROP PROCEDURE IF EXISTS `CountFilteredCast`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `CountFilteredCast` (IN `in_name` VARCHAR(100))   BEGIN
	SELECT COUNT(DISTINCT people.PersonID) as total_count
    FROM people
    WHERE 
    (in_name IS NULL OR people.FullName LIKE CONCAT('%', in_name, '%'));
END$$

DROP PROCEDURE IF EXISTS `CountFilteredFilms`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `CountFilteredFilms` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(255))   BEGIN
    SELECT COUNT(DISTINCT films.FilmID) as total_count
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'));
END$$

DROP PROCEDURE IF EXISTS `CountFilteredUserWatchlist`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `CountFilteredUserWatchlist` (IN `in_user_id` INT, IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
	SELECT COUNT(DISTINCT films.FilmID) as total_count
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    LEFT JOIN userwatchlist ON userwatchlist.FilmID = films.FilmID
    WHERE 
    	userwatchlist.UserID = in_user_id
    	AND
    	(in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'));
END$$

DROP PROCEDURE IF EXISTS `FilterCast`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterCast` (IN `in_name` VARCHAR(100))   BEGIN
	SELECT *
    FROM people
    WHERE 
    (in_name IS NULL OR people.FullName LIKE CONCAT('%', in_name, '%'));
END$$

DROP PROCEDURE IF EXISTS `FilterCastWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterCastWithPagination` (IN `in_name` VARCHAR(100), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
	SELECT *
    FROM people
    WHERE 
    (in_name IS NULL OR people.FullName LIKE CONCAT('%', in_name, '%'))
    LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterFilms`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilms` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'));
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByRating`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByRating` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.AverageRating DESC;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByRatingWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByRatingWithPagination` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(255), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.AverageRating DESC
    LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByReleaseAsc`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByReleaseAsc` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.ReleaseDate ASC;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByReleaseAscWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByReleaseAscWithPagination` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(255), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.ReleaseDate ASC
    LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByReleaseDesc`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByReleaseDesc` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.ReleaseDate DESC;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByReleaseDescWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByReleaseDescWithPagination` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(255), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.ReleaseDate DESC
    LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByTotalRatings`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByTotalRatings` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.TotalRatings DESC;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsAndSortByTotalRatingsWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsAndSortByTotalRatingsWithPagination` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(255), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    ORDER BY films.TotalRatings DESC
    LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterFilmsWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterFilmsWithPagination` (IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(255), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE 
        (in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
    LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterGenres`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterGenres` (IN `in_genre_name` VARCHAR(50))   BEGIN
	SELECT *
    FROM genres
    WHERE 
    (in_genre_name IS NULL OR genres.GenreName LIKE CONCAT('%', in_genre_name, '%'));
END$$

DROP PROCEDURE IF EXISTS `FilterUsers`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterUsers` (`in_username` VARCHAR(50))   BEGIN
	SELECT *
    FROM users
    WHERE users.Username LIKE CONCAT('%', in_username, '%');
END$$

DROP PROCEDURE IF EXISTS `FilterUserWatchlistWithPagination`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterUserWatchlistWithPagination` (IN `in_user_id` INT, IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100), IN `in_limit` INT, IN `in_offset` INT)   BEGIN
	SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    LEFT JOIN userwatchlist ON userwatchlist.FilmID = films.FilmID
    WHERE 
    	userwatchlist.UserID = in_user_id
    	AND
    	(in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'))
     LIMIT in_limit OFFSET in_offset;
END$$

DROP PROCEDURE IF EXISTS `FilterWatchlist`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `FilterWatchlist` (IN `in_user_id` INT, IN `in_year` INT, IN `in_genre` VARCHAR(50), IN `in_title` VARCHAR(100))   BEGIN
    SELECT DISTINCT films.*
    FROM films
    LEFT JOIN filmgenres ON filmgenres.FilmID = films.FilmID
    LEFT JOIN genres ON genres.GenreID = filmgenres.GenreID
    LEFT JOIN userwatchlist ON userwatchlist.FilmID = films.FilmID
    WHERE 
    	userwatchlist.UserID = in_user_id
    	AND
    	(in_year IS NULL OR (YEAR(films.ReleaseDate) >= in_year AND YEAR(films.ReleaseDate) < (in_year + 10)))
        AND
        (in_genre IS NULL OR genres.GenreName = in_genre)
        AND
        (in_title IS NULL OR films.Title LIKE CONCAT('%', in_title, '%'));
END$$

DROP PROCEDURE IF EXISTS `GetFilmCrew`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetFilmCrew` (IN `in_filmId` INT)   BEGIN
SELECT filmcredits.FilmID, people.FullName, people.PersonID, roletypes.RoleName, roletypes.RoleTypeID
FROM filmcredits
JOIN people ON people.PersonID = filmcredits.PersonID
JOIN roletypes ON roletypes.RoleTypeID = filmcredits.RoleTypeID
WHERE filmcredits.FilmID = in_filmId;
END$$

DROP PROCEDURE IF EXISTS `GetFilmGenres`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetFilmGenres` (IN `in_filmId` INT)   BEGIN
	SELECT filmgenres.FilmID, 
genres.GenreID,
genres.GenreName
    FROM filmgenres
    JOIN films ON films.FilmID = filmgenres.FilmID
    JOIN genres ON genres.GenreID = filmgenres.GenreID
    WHERE filmgenres.FilmID = in_filmId;
END$$

DROP PROCEDURE IF EXISTS `GetFilmReviews`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetFilmReviews` (IN `in_film_id` INT, IN `in_current_user_id` INT)   BEGIN
    SELECT 
        r.ReviewID,
        r.FilmID,
        r.UserID,
        u.Username,
        u.ProfilePicture,
        r.Rating,
        r.ReviewText,
        r.ReviewDate,
        r.LikesCount,
        CASE 
            WHEN rl.UserID IS NOT NULL THEN 1 
            ELSE 0 
        END AS IsLikedByCurrentUser
    FROM reviews r
    JOIN users u ON r.UserID = u.UserID
    LEFT JOIN reviewlikes rl 
        ON r.ReviewID = rl.ReviewID AND rl.UserID = in_current_user_id
    WHERE r.FilmID = in_film_id
    ORDER BY r.ReviewDate DESC;
END$$

DROP PROCEDURE IF EXISTS `GetMostPopularRoleForPerson`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetMostPopularRoleForPerson` (IN `in_person_id` INT)   BEGIN
    SELECT rt.RoleName
    FROM filmcredits fc
    JOIN roletypes rt ON fc.RoleTypeID = rt.RoleTypeID
    WHERE fc.PersonID = in_person_id
    GROUP BY rt.RoleName
    ORDER BY COUNT(*) DESC
    LIMIT 1;
END$$

DROP PROCEDURE IF EXISTS `GetPersonFilms`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetPersonFilms` (IN `in_user_id` INT, IN `in_role_type` VARCHAR(100))   BEGIN
	SELECT f.*
    FROM films f
    JOIN filmcredits fc ON fc.FilmID = f.FilmID
    JOIN roletypes rt ON rt.RoleTypeID = fc.RoleTypeID
    WHERE 
    fc.PersonID = in_user_id
    AND
    rt.RoleName = in_role_type;
END$$

DROP PROCEDURE IF EXISTS `GetUserReviewOnFilm`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetUserReviewOnFilm` (IN `in_userId` INT, IN `in_filmId` INT)   BEGIN
	SELECT 
        r.ReviewID,
        r.FilmID,
        r.UserID,
        u.Username,
        u.ProfilePicture,
        r.Rating,
        r.ReviewText,
        r.ReviewDate,
        r.LikesCount,
        CASE 
            WHEN rl.UserID IS NOT NULL THEN 1 
            ELSE 0 
        END AS IsLikedByCurrentUser
    FROM reviews r
    JOIN users u ON r.UserID = u.UserID
    LEFT JOIN reviewlikes rl
        ON r.ReviewID = rl.ReviewID AND rl.UserID = in_userId
    WHERE r.FilmID = in_filmId AND r.UserID = in_userId;
END$$

DROP PROCEDURE IF EXISTS `GetUserReviews`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetUserReviews` (IN `in_user_id` INT, IN `in_current_user_id` INT)   BEGIN
	SELECT 
        r.ReviewID,
        r.FilmID,
        f.Title,
        f.Poster,
        f.ReleaseDate,
        r.UserID,
        r.Rating,
        r.ReviewText,
        r.ReviewDate,
        r.LikesCount,
        CASE 
            WHEN rl.UserID IS NOT NULL THEN 1 
            ELSE 0 
        END AS IsLikedByCurrentUser
    FROM reviews r
    JOIN users u ON r.UserID = u.UserID
    LEFT JOIN reviewlikes rl 
        ON r.ReviewID = rl.ReviewID AND rl.UserID = in_current_user_id
    JOIN films f ON r.FilmID = f.FilmID
    WHERE u.UserId = in_user_id
    ORDER BY r.ReviewDate DESC;
END$$

DROP PROCEDURE IF EXISTS `GetUserRoles`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `GetUserRoles` (IN `in_user_id` INT)   BEGIN
    SELECT r.RoleName
    FROM userroles ur
    JOIN roles r ON r.RoleID = ur.RoleID
    WHERE ur.UserId = in_user_id;
END$$

DROP PROCEDURE IF EXISTS `UpdateFilmRatings`$$
CREATE DEFINER=`root`@`localhost` PROCEDURE `UpdateFilmRatings` (IN `film_id` INT)   BEGIN
    DECLARE avg_rating DECIMAL(3,1);
    DECLARE total_ratings INT;
    
    SELECT AVG(Rating), COUNT(*) INTO avg_rating, total_ratings
    FROM Reviews
    WHERE FilmID = film_id AND Rating IS NOT NULL;
    
    UPDATE Films
    SET AverageRating = avg_rating,
        TotalRatings = total_ratings
    WHERE FilmID = film_id;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `filmcredits`
--

DROP TABLE IF EXISTS `filmcredits`;
CREATE TABLE IF NOT EXISTS `filmcredits` (
  `FilmID` int NOT NULL,
  `PersonID` int NOT NULL,
  `RoleTypeID` int NOT NULL,
  PRIMARY KEY (`FilmID`,`PersonID`,`RoleTypeID`),
  KEY `fk_filmcredits_people` (`PersonID`),
  KEY `fk_filmcredits_roletypes` (`RoleTypeID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `filmcredits`
--

INSERT INTO `filmcredits` (`FilmID`, `PersonID`, `RoleTypeID`) VALUES
(1, 1, 1),
(1, 1, 3),
(1, 1, 4),
(2, 1, 1),
(7, 1, 1),
(3, 2, 1),
(3, 2, 4),
(8, 2, 1),
(4, 3, 1),
(9, 3, 1),
(5, 4, 1),
(10, 4, 1),
(6, 5, 1),
(1, 6, 2),
(8, 6, 2),
(2, 7, 2),
(8, 8, 2),
(4, 9, 2),
(2, 10, 2),
(4, 11, 2),
(9, 11, 2),
(5, 12, 2),
(10, 12, 2),
(6, 13, 2),
(6, 14, 2),
(1, 15, 2),
(7, 16, 2),
(1, 17, 3),
(14, 18, 2),
(14, 19, 2),
(14, 20, 1),
(14, 21, 1),
(3, 22, 2),
(3, 22, 5),
(3, 23, 2),
(1, 35, 2),
(1, 36, 6);

-- --------------------------------------------------------

--
-- Table structure for table `filmgenres`
--

DROP TABLE IF EXISTS `filmgenres`;
CREATE TABLE IF NOT EXISTS `filmgenres` (
  `FilmID` int NOT NULL,
  `GenreID` int NOT NULL,
  PRIMARY KEY (`FilmID`,`GenreID`),
  KEY `fk_filmgenres_genres` (`GenreID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `filmgenres`
--

INSERT INTO `filmgenres` (`FilmID`, `GenreID`) VALUES
(1, 1),
(7, 1),
(14, 1),
(6, 2),
(5, 4),
(8, 4),
(9, 4),
(3, 5),
(7, 5),
(10, 5),
(2, 6),
(3, 6),
(4, 6),
(5, 6),
(7, 6),
(8, 6),
(9, 6),
(10, 9),
(4, 10),
(1, 11),
(6, 11),
(14, 11),
(1, 12),
(5, 12),
(10, 12),
(2, 14);

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

DROP TABLE IF EXISTS `films`;
CREATE TABLE IF NOT EXISTS `films` (
  `FilmID` int NOT NULL AUTO_INCREMENT,
  `Title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `ReleaseDate` date DEFAULT NULL,
  `Runtime` int DEFAULT NULL,
  `Plot` text COLLATE utf8mb4_general_ci,
  `Poster` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `AverageRating` decimal(3,1) DEFAULT NULL,
  `TotalRatings` int DEFAULT '0',
  `AddedDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`FilmID`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`FilmID`, `Title`, `ReleaseDate`, `Runtime`, `Plot`, `Poster`, `AverageRating`, `TotalRatings`, `AddedDate`) VALUES
(1, 'Inception', '2010-07-16', 148, 'Cobb, a skilled thief who commits corporate espionage by infiltrating the subconscious of his targets is offered a chance to regain his old life as payment for a task considered to be impossible: “inception”, the implantation of another person’s idea into a target’s subconscious.', 'postersinception.jpg', NULL, 0, '2025-05-07 17:01:17'),
(2, 'Oppenheimer', '2023-07-21', 180, 'The story of American scientist J. Robert Oppenheimer and his role in the development of the atomic bomb.', 'postersoppenheimer.jpg', NULL, 0, '2025-05-07 17:01:17'),
(3, 'Pulp Fiction', '1994-10-14', 154, 'The lives of two mob hitmen, a boxer, a gangster and his wife, and a pair of diner bandits intertwine in four tales of violence and redemption.', 'posterspulpfiction.jpg', NULL, 0, '2025-05-07 17:01:17'),
(4, 'Little Women', '2019-12-25', 135, 'Jo March reflects back and forth on her life, telling the beloved story of the March sisters - four young women, each determined to live life on her own terms.', 'posterslittlewomen.jpg', NULL, 0, '2025-05-07 17:01:17'),
(5, 'Parasite', '2019-10-11', 132, 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.', 'postersparasite.jpg', NULL, 0, '2025-05-07 17:01:17'),
(6, 'Dune', '2021-10-22', 155, 'Feature adaptation of Frank Herbert\'s science fiction novel about the son of a noble family entrusted with the protection of the most valuable asset in the galaxy.', 'postersdune.jpg', NULL, 0, '2025-05-07 17:01:17'),
(7, 'The Dark Knight', '2008-07-18', 152, 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests of his ability to fight injustice.', 'postersdarknight.jpg', NULL, 0, '2025-05-07 17:01:17'),
(8, 'Once Upon a Time in Hollywood', '2019-07-26', 161, 'A faded television actor and his stunt double strive to achieve fame and success in the final years of Hollywood\'s Golden Age in 1969 Los Angeles.', 'postersonceuponatimeinhollywood.jpg', NULL, 0, '2025-05-07 17:01:17'),
(9, 'Lady Bird', '2017-11-03', 94, 'In 2002, an artistically inclined seventeen-year-old girl comes of age in Sacramento, California.', 'postersladybird.jpg', NULL, 0, '2025-05-07 17:01:17'),
(10, 'Memories of Murder', '2003-05-02', 131, 'In a small Korean province in 1986, three detectives struggle with the case of multiple young women being found raped and murdered by an unknown culprit.', 'postersmemoriesofmurder.jpg', NULL, 0, '2025-05-07 17:01:17'),
(14, 'The Matrix', '1999-03-31', 136, 'A computer hacker learns about the true nature of reality and his role in the war against its controllers.', 'matrix.jpg', NULL, 0, '2025-05-08 13:03:07'),
(50, 'Matrix', '2025-06-26', 234234, 'sdsdf', 'matrix_reloaded_50.jpg', NULL, 0, '2025-06-09 14:30:31');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

DROP TABLE IF EXISTS `genres`;
CREATE TABLE IF NOT EXISTS `genres` (
  `GenreID` int NOT NULL AUTO_INCREMENT,
  `GenreName` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`GenreID`),
  UNIQUE KEY `GenreName` (`GenreName`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`GenreID`, `GenreName`) VALUES
(1, 'Action'),
(2, 'Adventure'),
(3, 'Animation'),
(4, 'Comedy'),
(5, 'Crime'),
(14, 'Documentary'),
(6, 'Drama'),
(7, 'Fantasy'),
(16, 'History'),
(8, 'Horror'),
(9, 'Mystery'),
(10, 'Romance'),
(11, 'Sci-Fi'),
(12, 'Thriller'),
(13, 'Western');

-- --------------------------------------------------------

--
-- Table structure for table `listitems`
--

DROP TABLE IF EXISTS `listitems`;
CREATE TABLE IF NOT EXISTS `listitems` (
  `ListID` int NOT NULL,
  `FilmID` int NOT NULL,
  `DateAdded` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ListID`,`FilmID`),
  KEY `FilmID` (`FilmID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lists`
--

DROP TABLE IF EXISTS `lists`;
CREATE TABLE IF NOT EXISTS `lists` (
  `ListID` int NOT NULL AUTO_INCREMENT,
  `UserID` int NOT NULL,
  `ListName` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Description` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CreationDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `LastUpdated` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ListID`),
  KEY `UserID` (`UserID`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `people`
--

DROP TABLE IF EXISTS `people`;
CREATE TABLE IF NOT EXISTS `people` (
  `PersonID` int NOT NULL AUTO_INCREMENT,
  `FullName` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `Biography` text COLLATE utf8mb4_general_ci,
  `BirthDate` date DEFAULT NULL,
  `DeathDate` date DEFAULT NULL,
  `ProfilePicture` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`PersonID`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `people`
--

INSERT INTO `people` (`PersonID`, `FullName`, `Biography`, `BirthDate`, `DeathDate`, `ProfilePicture`) VALUES
(1, 'Christopher Nolan', 'British-American filmmaker known for complex narratives and IMAX filming', '1970-07-30', NULL, 'christofernolan.jpg'),
(2, 'Quentin Tarantino', 'American filmmaker known for nonlinear storytelling and stylized violence', '1963-03-27', NULL, 'quentintarantino.jpg'),
(3, 'Greta Gerwig', 'American actress and filmmaker known for coming-of-age stories', '1983-08-04', NULL, 'gretagerwig.jpg'),
(4, 'Bong Joon-ho', 'South Korean filmmaker known for genre-mixing and social commentary', '1969-09-14', NULL, 'bongjoon-ho.jpg'),
(5, 'Denis Villeneuve', 'Canadian filmmaker known for atmospheric and visually striking films', '1967-10-03', NULL, 'denisvilleneuve.jpg'),
(6, 'Leonardo DiCaprio', 'American actor known for intense character portrayals', '1974-11-11', NULL, 'leonardodicaprio.jpg'),
(7, 'Cillian Murphy', 'Irish actor known for versatile performances', '1976-05-25', NULL, 'cillianmurphy.jpg'),
(8, 'Margot Robbie', 'Australian actress known for transformative roles', '1990-07-02', NULL, 'margotrobbie.jpg'),
(9, 'Florence Pugh', 'English actress known for powerful performances', '1996-01-03', NULL, 'florencepugh.jpg'),
(10, 'Robert Downey Jr.', 'American actor known for charismatic performances', '1965-04-04', NULL, 'robertdowneyjr.jpg'),
(11, 'Saoirse Ronan', 'Irish-American actress known for period dramas', '1994-04-12', NULL, 'saoirseronan.jpg'),
(12, 'Song Kang-ho', 'South Korean actor known for emotional range', '1967-01-17', NULL, 'songkang-ho.jpg'),
(13, 'Timothée Chalamet', 'American actor known for thoughtful performances', '1995-12-27', NULL, 'timotheechalamet.jpg'),
(14, 'Zendaya', 'American actress and singer', '1996-09-01', NULL, 'zendaya.jpg'),
(15, 'Tom Hardy', 'British actor known for physical transformations', '1977-09-15', NULL, 'tomhardy.jpg'),
(16, 'Christian Bale', 'Christian Charles Philip Bale is a British actor known for his intense method acting and physical transformations for roles. He has starred in films such as \"American Psycho\", \"The Dark Knight Trilogy\", \"The Fighter\", and \"Vice\".', '1974-01-30', NULL, 'christianbale.jpg'),
(17, 'Emma Thomas', 'Dame Emma Thomas, Lady Nolan, DBE (born 9 December 1971) is a British film producer. She has produced all of the feature films directed by her husband, Christopher Nolan, which have grossed more than $6 billion worldwide and are regarded as some of the greatest films of their respective decades.', '1971-12-09', NULL, 'emmathomas.jpg'),
(18, 'Keanu Reeves', 'Keanu Charles Reeves is a Canadian actor. Reeves is known for his roles in Bill & Ted\'s Excellent Adventure, Speed, Point Break, and The Matrix franchise as Neo.', '1964-09-02', NULL, 'keanureeves.jpg'),
(19, 'Laurence Fishburne', 'Laurence John Fishburne III (usually credited as Larry Fishburne until 1993) is an American actor. He is a three-time Emmy Award and Tony Award winner known for his roles on stage and screen. He has been hailed for his forceful, militant, and authoritative characters in his films.', '1961-07-30', NULL, 'laurencefishburne.jpg'),
(20, 'Lilly Wachowski', 'Lilly Wachowski (born December 29, 1967) is known as one of the Wachowski sisters — a directing, writing and producing duo most famous for creating The Matrix series and V for Vendetta.', '1967-12-29', NULL, 'lillywachowski.jpg'),
(21, 'Lana Wachowski', 'Lana Wachowski (born June 21, 1965) is known as one of the Wachowski sisters — a directing, writing and producing duo most famous for creating The Matrix series.', '1965-06-21', NULL, 'lanawachowski.jpg'),
(22, 'John Travolta', 'John Joseph Travolta (born February 18, 1954) is an American actor. He began acting on television before transitioning into a leading man in film. His accolades include a Primetime Emmy Award, three Golden Globe Awards, and nominations for two Academy Awards, a British Academy Film Award, and three Screen Actors Guild Awards.', '1954-02-18', NULL, 'johntravolta.jpg'),
(23, 'Samuel L. Jackson', 'Samuel Leroy Jackson is an American actor and producer. One of the most widely recognized actors of his generation, the films in which he has appeared have collectively grossed over $27 billion worldwide, making him the second highest-grossing actor of all time. The Academy of Motion Picture Arts and Sciences gave him an Academy Honorary Award in 2022 as \"A cultural icon whose dynamic work has resonated across genres and generations and audiences worldwide\".', '1948-12-21', NULL, 'samuelljackson.jpg'),
(24, 'Andrzej Sekula', 'Andrzej Sekuła is a Polish cinematographer and film director. He left his native Poland in 1980 and currently lives in Los Angeles. His cinematography work has appeared in such prominent films as Reservoir Dogs and Pulp Fiction.', '1954-12-19', NULL, 'andrzejsekula.jpg'),
(35, 'Joseph Gordon-Levitt', 'Joseph Leonard Gordon-Levitt (born February 17, 1981) is an American actor and filmmaker. He has received various accolades, including nominations for the Golden Globe Award for Best Actor – Motion Picture Musical or Comedy for his leading performances in 500 Days of Summer (2009) and 50/50 (2011). ', '1981-02-17', NULL, 'joseph_35.png'),
(36, 'Lee Smith', 'Lee Smith was born in Sydney, New South Wales, Australia. He was nominated for the Academy Award for Best Film Editing for Master and Commander: The Far Side of the World (2004) and The Dark Knight (2008). He was also nominated for the BAFTA Award for Best Editing for The Dark Knight and for Inception (2010). ', '1960-06-10', NULL, 'lee_36.png'),
(40, 'Name', '', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviewlikes`
--

DROP TABLE IF EXISTS `reviewlikes`;
CREATE TABLE IF NOT EXISTS `reviewlikes` (
  `ReviewID` int NOT NULL,
  `UserID` int NOT NULL,
  `LikeDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ReviewID`,`UserID`),
  KEY `fk_reviewlikes_user` (`UserID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `reviewlikes`
--
DROP TRIGGER IF EXISTS `trg_reviewlikes_after_delete`;
DELIMITER $$
CREATE TRIGGER `trg_reviewlikes_after_delete` AFTER DELETE ON `reviewlikes` FOR EACH ROW BEGIN
  UPDATE reviews
  SET LikesCount = LikesCount - 1
  WHERE ReviewID = OLD.ReviewID;
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `trg_reviewlikes_after_insert`;
DELIMITER $$
CREATE TRIGGER `trg_reviewlikes_after_insert` AFTER INSERT ON `reviewlikes` FOR EACH ROW BEGIN
  UPDATE reviews
  SET LikesCount = LikesCount + 1
  WHERE ReviewID = NEW.ReviewID;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `ReviewID` int NOT NULL AUTO_INCREMENT,
  `FilmID` int NOT NULL,
  `UserID` int NOT NULL,
  `Rating` int DEFAULT NULL,
  `ReviewText` text COLLATE utf8mb4_general_ci,
  `ReviewDate` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `LikesCount` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`ReviewID`),
  UNIQUE KEY `UQ_UserFilmReview` (`UserID`,`FilmID`),
  KEY `fk_reviews_films` (`FilmID`)
) ;

--
-- Triggers `reviews`
--
DROP TRIGGER IF EXISTS `after_review_delete`;
DELIMITER $$
CREATE TRIGGER `after_review_delete` AFTER DELETE ON `reviews` FOR EACH ROW BEGIN
    CALL UpdateFilmRatings(OLD.FilmID);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `after_review_insert`;
DELIMITER $$
CREATE TRIGGER `after_review_insert` AFTER INSERT ON `reviews` FOR EACH ROW BEGIN
    CALL UpdateFilmRatings(NEW.FilmID);
END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `after_review_update`;
DELIMITER $$
CREATE TRIGGER `after_review_update` AFTER UPDATE ON `reviews` FOR EACH ROW BEGIN
    CALL UpdateFilmRatings(NEW.FilmID);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `RoleID` int NOT NULL AUTO_INCREMENT,
  `RoleName` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`RoleID`),
  UNIQUE KEY `RoleName` (`RoleName`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`RoleID`, `RoleName`) VALUES
(2, 'Admin'),
(1, 'User');

-- --------------------------------------------------------

--
-- Table structure for table `roletypes`
--

DROP TABLE IF EXISTS `roletypes`;
CREATE TABLE IF NOT EXISTS `roletypes` (
  `RoleTypeID` int NOT NULL AUTO_INCREMENT,
  `RoleName` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`RoleTypeID`),
  UNIQUE KEY `RoleName` (`RoleName`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roletypes`
--

INSERT INTO `roletypes` (`RoleTypeID`, `RoleName`) VALUES
(2, 'Actor'),
(5, 'Cinematographer'),
(7, 'Composer'),
(1, 'Director'),
(6, 'Editor'),
(3, 'Producer'),
(4, 'Writer');

-- --------------------------------------------------------

--
-- Table structure for table `userroles`
--

DROP TABLE IF EXISTS `userroles`;
CREATE TABLE IF NOT EXISTS `userroles` (
  `UserId` int NOT NULL,
  `RoleID` int NOT NULL,
  PRIMARY KEY (`UserId`,`RoleID`),
  KEY `fk_role` (`RoleID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `UserId` int NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `PasswordHash` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `ProfilePicture` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CreatedAt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`UserId`),
  UNIQUE KEY `Username` (`Username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Triggers `users`
--
DROP TRIGGER IF EXISTS `after_user_insert`;
DELIMITER $$
CREATE TRIGGER `after_user_insert` AFTER INSERT ON `users` FOR EACH ROW BEGIN
    INSERT INTO userroles (UserId, RoleID)
    VALUES (NEW.UserId, 1);
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `userwatchlist`
--

DROP TABLE IF EXISTS `userwatchlist`;
CREATE TABLE IF NOT EXISTS `userwatchlist` (
  `UserID` int NOT NULL,
  `FilmID` int NOT NULL,
  `DateAdded` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`UserID`,`FilmID`),
  KEY `fk_userwatchlist_films` (`FilmID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `filmcredits`
--
ALTER TABLE `filmcredits`
  ADD CONSTRAINT `fk_filmcredits_film` FOREIGN KEY (`FilmID`) REFERENCES `films` (`FilmID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_filmcredits_people` FOREIGN KEY (`PersonID`) REFERENCES `people` (`PersonID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_filmcredits_roletypes` FOREIGN KEY (`RoleTypeID`) REFERENCES `roletypes` (`RoleTypeID`) ON DELETE CASCADE;

--
-- Constraints for table `filmgenres`
--
ALTER TABLE `filmgenres`
  ADD CONSTRAINT `fk_filmgenres_films` FOREIGN KEY (`FilmID`) REFERENCES `films` (`FilmID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_filmgenres_genres` FOREIGN KEY (`GenreID`) REFERENCES `genres` (`GenreID`) ON DELETE CASCADE;

--
-- Constraints for table `reviewlikes`
--
ALTER TABLE `reviewlikes`
  ADD CONSTRAINT `fk_reviewlikes_review` FOREIGN KEY (`ReviewID`) REFERENCES `reviews` (`ReviewID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviewlikes_user` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_films` FOREIGN KEY (`FilmID`) REFERENCES `films` (`FilmID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `userroles`
--
ALTER TABLE `userroles`
  ADD CONSTRAINT `fk_role` FOREIGN KEY (`RoleID`) REFERENCES `roles` (`RoleID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`UserId`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;

--
-- Constraints for table `userwatchlist`
--
ALTER TABLE `userwatchlist`
  ADD CONSTRAINT `fk_userwatchlist_films` FOREIGN KEY (`FilmID`) REFERENCES `films` (`FilmID`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_userwatchlist_user` FOREIGN KEY (`UserID`) REFERENCES `users` (`UserId`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

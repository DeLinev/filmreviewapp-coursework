-- Demo activity only. Run through demo.php after creating the seven accounts.

INSERT INTO reviews (ReviewID, FilmID, UserID, Rating, ReviewText, ReviewDate) VALUES
(2, 2, 2, 10, 'A masterpiece of modern filmmaking. Cillian Murphy delivers an incredible performance.', '2025-05-07 17:12:02'),
(3, 3, 2, 10, 'A timeless classic that changed cinema forever.', '2025-05-07 17:12:02'),
(4, 4, 2, 9, 'Gerwig brings a fresh perspective to this classic story.', '2025-05-07 17:12:02'),
(5, 5, 2, 10, 'Perfectly crafted social commentary with surprising twists.', '2025-05-07 17:12:02'),
(6, 6, 2, 8, 'A visually stunning adaptation that captures the essence of the book.', '2025-05-07 17:12:02'),
(7, 7, 2, 10, 'The definitive superhero film. Heath Ledger\'s Joker is unforgettable.', '2025-05-07 17:12:02'),
(8, 8, 2, 7, 'A nostalgic love letter to 1960s Hollywood.', '2025-05-07 17:12:02'),
(9, 9, 2, 9, 'A beautiful coming-of-age story with authentic characters.', '2025-05-07 17:12:02'),
(10, 10, 2, 9, 'A haunting crime thriller that stays with you long after watching.', '2025-05-07 17:12:02'),
(29, 14, 2, 5, 'nuh....', '2025-05-21 13:39:05'),
(41, 7, 4, 10, 'udpate', '2025-05-25 16:10:31'),
(42, 5, 4, 8, 'impressive work!', '2025-05-25 16:43:08'),
(43, 9, 4, 2, 'booooooring....', '2025-05-25 16:51:44'),
(44, 14, 4, 10, 'sick!', '2025-05-25 16:59:24'),
(49, 8, 5, 8, 'Favourite Tarantino movie!', '2025-05-25 18:19:18'),
(50, 6, 6, 7, 'liked it', '2025-05-26 21:50:12'),
(53, 7, 6, 7, 'norm', '2025-05-31 09:47:22'),
(56, 1, 9, 7, 'Christopher Nolan’s Inception is a visually striking and intellectually ambitious film. The concept of navigating layered dreams is fascinating. While the film’s complexity is one of its strengths, it can also feel a bit overengineered at times, making it harder to connect emotionally. ', '2025-06-04 12:22:46'),
(66, 3, 4, 6, 'surprisingly mediocre movie', '2025-06-06 18:35:05'),
(68, 8, 6, 6, '', '2025-06-08 11:28:31'),
(69, 2, 3, 7, 'review', '2025-06-08 14:20:03');

INSERT INTO reviewlikes (ReviewID, UserID, LikeDate) VALUES
(4, 2, '2025-05-27 13:24:32'),
(6, 6, '2025-05-27 17:00:26'),
(8, 6, '2025-06-08 11:26:53'),
(41, 6, '2025-05-31 09:46:51'),
(42, 4, '2025-05-25 16:51:20'),
(42, 6, '2025-06-09 00:02:21'),
(50, 6, '2025-05-27 16:05:21'),
(56, 6, '2025-06-09 14:22:35'),
(66, 4, '2025-06-06 18:35:19');

INSERT INTO userwatchlist (UserID, FilmID, DateAdded) VALUES
(3, 1, '2025-06-05 16:45:16'),
(3, 2, '2025-06-05 16:45:19'),
(3, 3, '2025-06-05 16:45:22'),
(3, 4, '2025-06-05 16:45:25'),
(3, 5, '2025-06-05 16:45:29'),
(3, 6, '2025-06-05 16:45:35'),
(3, 7, '2025-06-05 16:45:36'),
(4, 8, '2025-05-28 12:14:33'),
(6, 3, '2025-05-28 12:02:12'),
(6, 8, '2025-06-08 11:28:41'),
(9, 1, '2025-06-04 12:28:15'),
(9, 7, '2025-06-04 13:27:52'),
(9, 14, '2025-06-04 13:28:04');

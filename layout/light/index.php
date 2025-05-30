<?php

use models\User;

if (empty($Title))
    $Title = '';

if (empty($Content))
    $Content = '';

if (empty($Username)) {
    $Username = 'Username';
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Sriracha&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="..\..\css\styles.css" />
    <title><?= $Title ?></title>
</head>
<body>
<div class="wrapper">
<header class="header">
    <a class="logo" href="/">FilmReviews</a>
    <nav class="nav-bar">
        <?php if (User::IsUserLoggedIn()): ?>
        <div class="dropdown">
            <button class="dropbtn"><i class="fas fa-user"></i> <?= User::GetCurrentUserUsername() ?> <i class="fa-solid fa-caret-down"></i></button>
            <div class="dropdown-content">
                <a href="/users/profile"><i class="fas fa-user-circle"></i> Profile</a>
                <a href="/lists/watchlist"><i class="fas fa-bookmark"></i> Watchlist</a>
                <a href="/users/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        <?php else: ?>
            <a href="/users/login"><i class="fa-solid fa-right-to-bracket"></i> Log in</a>
            <a href="/users/register"><i class="fa-solid fa-user-plus"></i> Create account</a>
        <?php endif; ?>
        <a href="/films"><i class="fa-solid fa-film"></i> Films</a>
        <?php if (User::IsUserLoggedIn()): ?>
            <a href="/about.html"><i class="fa-solid fa-list-ul"></i> Lists</a>
            <a href="/users"><i class="fa-solid fa-diagram-project"></i> Members</a>
            <a href="/cast"><i class="fa-solid fa-user-group"></i> Cast</a>
        <?php endif; ?>
        <?php if (User::IsAdmin()): ?>
            <a href="/admin"><i class="fa-solid fa-screwdriver-wrench"></i> Admin Panel</a>
        <?php endif; ?>
    </nav>
</header>

<main><?= $Content ?></main>

<footer class="footer">
    <div class="footer-links">
        <nav class="nav-bar">
            <a href="/films"><i class="fa-solid fa-film"></i> Films</a>
            <?php if (User::IsUserLoggedIn()): ?>
                <a href="/about.html"><i class="fa-solid fa-list-ul"></i> Lists</a>
                <a href="/users"><i class="fa-solid fa-diagram-project"></i> Members</a>
                <a href="/cast"><i class="fa-solid fa-user-group"></i> Cast</a>
            <?php endif; ?>
        </nav>
    </div>
    <div>© 2025 FilmReviews, Inc</div>
</footer>
</div>
</body>
</html>
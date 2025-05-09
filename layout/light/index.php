<?php

use models\User;

if (empty($Title))
    $Title = '';

if (empty($Content))
    $Content = '';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $Title ?></title>
</head>
<body>
    <header>Header
        <?php if (User::IsUserLoggedIn()): ?>
            <a href="/users/logout">Log out</a>
        <?php else: ?>
            <a href="/users/login">Log in</a>
            <a href="/users/register">Register</a>
        <?php endif; ?>
    </header>
    <main><?= $Content ?></main>
    <footer>Footer</footer>
</body>
</html>
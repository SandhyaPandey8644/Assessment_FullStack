<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Movie Database</title>
    <link rel="stylesheet" href="assets/css/style.css?v=4">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

<div class="app-layout">
    <aside class="sidebar">
        <div class="logo">
            <h1><a href="index.php">🎬 MovieDB</a></h1>
        </div>
        <nav>
            <ul>
                <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">Movies</a></li>
                <li><a href="genre_list.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'genre_list.php' ? 'active' : ''; ?>">Genres</a></li>
                <li><a href="cast_list.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'cast_list.php' ? 'active' : ''; ?>">Cast</a></li>
                <li><a href="search.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'search.php' ? 'active' : ''; ?>">Search</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="container">

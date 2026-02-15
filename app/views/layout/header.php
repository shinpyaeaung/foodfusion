<?php
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FoodFusion</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
    <script defer src="<?= base_url('assets/js/app.js'); ?>"></script>
</head>
<body>
<header class="site-header">
    <div class="logo">FoodFusion</div>
    <nav class="nav">
        <a href="<?= base_url(); ?>">Home</a>
        <a href="?page=about">About</a>
        <a href="?page=recipes">Recipe Collection</a>
        <a href="?page=cookbook">Community Cookbook</a>
        <a href="?page=culinary-resources">Culinary Resources</a>
        <a href="?page=educational-resources">Educational Resources</a>
        <a href="?page=contact">Contact</a>
    </nav>
    <div class="header-actions">
        <a class="social" href="https://instagram.com" target="_blank" rel="noreferrer">IG</a>
        <a class="social" href="https://facebook.com" target="_blank" rel="noreferrer">FB</a>
        <a class="social" href="https://twitter.com" target="_blank" rel="noreferrer">X</a>
        <?php if ($user): ?>
            <span class="welcome">Hi, <?= htmlspecialchars($user['first_name']); ?></span>
            <form class="inline" method="post">
                <input type="hidden" name="action" value="logout">
                <button type="submit">Logout</button>
            </form>
        <?php else: ?>
            <button class="link" data-open-modal="join-modal">Join Us</button>
        <?php endif; ?>
    </div>
</header>
<main class="page">

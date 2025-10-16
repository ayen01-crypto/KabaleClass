<?php
// site header with logo
?><!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>KabaleClass</title>
    <link rel="stylesheet" href="/Kabale Class/assets/style.css">
</head>
<body>
<div class="floating-elements"></div>
<header class="site-header">
    <div class="container">
        <div class="logo-wrap">
            <img src="assets/KAB.png" alt="Kabale University" class="site-logo">
            <div class="site-title">
                <h1>KabaleClass</h1>
                <p class="tagline">Connecting Lectures, Students, and Learning at Kabale University</p>
            </div>
        </div>
        <nav class="top-nav">
            <a href="/Kabale Class/index.php">Home</a>
            <a href="/Kabale Class/blog.php">Blog</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="/Kabale Class/dashboard.php">Dashboard</a>
                <a href="/Kabale Class/logout.php">Logout</a>
            <?php else: ?>
                <a href="/Kabale Class/login.php">Login</a>
                <a href="/Kabale Class/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

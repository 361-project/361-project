<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Campus Events Hub';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo h($pageTitle); ?> | Campus Pulse Events Hub</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="index.php" aria-label="Campus Pulse Events Hub home">
            <span class="brand-mark" aria-hidden="true">CP</span>
            <span>
                <strong>Campus Pulse</strong>
                <small>Events Hub</small>
            </span>
        </a>

        <nav class="main-nav" aria-label="Main navigation">
            <a href="index.php"<?php echo active_nav('index.php'); ?>>Home</a>
            <a href="events.php"<?php echo active_nav('events.php'); ?>>Events</a>
            <a href="register.php"<?php echo active_nav('register.php'); ?>>Register</a>
            <a href="registrations.php"<?php echo active_nav('registrations.php'); ?>>Registrations</a>
            <a href="about.php"<?php echo active_nav('about.php'); ?>>About</a>
        </nav>
    </header>

    <main>

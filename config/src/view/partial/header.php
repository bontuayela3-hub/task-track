<?php
declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand"><?= e(APP_NAME) ?></a>
        <nav class="main-nav" aria-label="Primary navigation">
            <span class="nav-badge">Setup Mode</span>
        </nav>
    </div>
</header>
<?php
require_once __DIR__ . '/../config/app.php';
$baseUrl = htmlspecialchars(APP_BASE_URL, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/tokens.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
    <header>
        <?php require __DIR__ . '/nav.php'; ?>
    </header>

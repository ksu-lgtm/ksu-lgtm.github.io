<?php
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Кофейня</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
</head>
<body>
    <div class="top">
        <div class="logo">
            <img src="images/logo.png" alt="logo">
        </div>
        <?= renderNav() ?>
    </div>

    <div class="banner">
        <img src="images/hero.jpg">
        <h1>Лучший кофе в городе!</h1>
    </div>

    <div class="content">
        <div class="block">
            <h3>Наши напитки</h3>
            <img src="images/coffee1.jpg">
            <p>Свежеобжаренный кофе каждый день</p>
        </div>
        <div class="block">
            <h3>Наша выпечка</h3>
            <img src="images/coffee2.jpg">
            <p>Круассаны и десерты собственного производства</p>
        </div>
        <div class="block">
            <h3>Атмосфера</h3>
            <p>Уютное место для работы и встреч</p>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2026 Кофейня "<?= $siteName ?>"</p>
        <p>Телефон: <?= $phone ?></p>
    </div>
</body>
</html>
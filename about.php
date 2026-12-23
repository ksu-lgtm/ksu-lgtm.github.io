<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>О нас</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bg.css">
</head>
<body>
    <div class="top">
        <div class="logo"><img src="images/logo.png" alt="logo"></div>
        <?= renderNav() ?>
    </div>

    <div class="content">
        <h2>О кофейне</h2>
        <p>Мы открылись в 2020 году и с тех пор радуем гостей свежим кофе.</p>
        <p>Наши бариста — профессионалы своего дела.</p>
        <img src="images/bg-pattern.jpg">
    </div>

    <div class="footer">
        <p>&copy; 2026 Кофейня "<?= $siteName ?>"</p>
    </div>
</body>
</html>
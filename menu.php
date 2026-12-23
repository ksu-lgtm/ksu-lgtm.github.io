<?php
include 'config.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Меню</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="top">
        <div class="logo">
            <img src="images/logo.png" alt="logo">
        </div>
        <?= renderNav() ?>
    </div>

    <div class="content">
        <h1>Наше меню</h1>
        <?php foreach ($menuItems as $item): ?>
            <div class="menu-item">
                <h3><?= $item['name'] ?></h3>
                <p><?= $item['desc'] ?></p>
                <span><?= $item['price'] ?> руб.</span>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="footer">
        <p>&copy; 2026 Кофейня "<?= $siteName ?>"</p>
    </div>
</body>
</html>
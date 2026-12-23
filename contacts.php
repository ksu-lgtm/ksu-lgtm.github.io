<?php include 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Контакты</title>
    <meta charset="utf-8">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="top">
        <div class="logo"><img src="images/logo.png" alt="logo"></div>
        <?= renderNav() ?>
    </div>

    <div class="content">
        <h2>Контакты</h2>
        <p>Адрес: <?= $address ?></p>
        <p>Телефон: <?= $phone ?></p>
        <p>Email: <?= $email ?></p>
        <p>Часы работы: <?= $workHours ?></p>
    </div>

    <div class="footer">
        <p>&copy; 2026 Кофейня "<?= $siteName ?>"</p>
    </div>
</body>
</html>
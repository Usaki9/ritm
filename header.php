<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?> | Ритм жизни</title>
    <link rel="icon" href="media/4.png">
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="wrap">
    <a class="brand" href="index.php"><img src="media/5.png" alt="">Ритм жизни</a>
    <nav>
        <?php foreach (['index.php'=>'Главная', 'directions.php'=>'Направления', 'signup.php'=>'Запись'] as $url=>$linkText): ?>
            <a href="<?= $url ?>" <?= $linkText === $title ? 'aria-current="page"' : '' ?>><?= $linkText ?></a>
        <?php endforeach ?>
    </nav>
</header>

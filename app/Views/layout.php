<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'App' ?></title>
</head>
<body>

<header>
    <h1>App</h1>
</header>

<main>
    <?= $content ?>
</main>

<footer>
    <small>&copy; <?= date('Y') ?></small>
</footer>

</body>
</html>

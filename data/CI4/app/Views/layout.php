<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="<?= base_url("assets/lego.svg") ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">    <link rel="stylesheet" href="<?= base_url("style.css") ?>">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title><?= $title ?></title>
</head>

<body>
    <?= $header ?>
    <?= $body ?>
    <?= $footer ?>
    <script src="<?=base_url("scripts.js")?>"></script>
</body>

</html>
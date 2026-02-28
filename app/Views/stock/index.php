<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
     <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>

    <title>Gestion du stock</title>
</head>
<body>

<h2>Gestion du stock</h2>

<ul>
    <li>
        <a href="<?= site_url('stock/alertes') ?>">
            ⚠️ Voir les alertes de stock
        </a>
    </li>
</ul>
<?= $this->endSection() ?>
</body>
</html>

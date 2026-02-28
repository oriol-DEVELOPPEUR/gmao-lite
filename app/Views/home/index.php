<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
     <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>
    <title>Accueil – Gestion Maintenance</title>
</head>
<body>

<h1>Application de gestion de maintenance</h1>

<p>
Cette application permet de gérer les équipements, les pièces de rechange,
les demandes de maintenance et les interventions, avec suivi des coûts et du stock.
</p>

<hr>

<h3>Navigation</h3>

<ul>
    <li><a href="<?= site_url('demandes') ?>">📄 Demandes de maintenance</a></li>
    <li><a href="<?= site_url('interventions') ?>">🛠 Interventions</a></li>
    <li><a href="<?= site_url('equipements') ?>">🏭 Équipements</a></li>
    <li><a href="<?= site_url('pieces') ?>">📦 Pièces & Stock</a></li>
    <li><a href="<?= site_url('reporting') ?>">📊 Reporting</a></li>
</ul>
<?= $this->endSection() ?>
</body>
</html>

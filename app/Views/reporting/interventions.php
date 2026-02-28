 <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>

<h2>Reporting – Interventions par type</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Type d’intervention</th>
        <th>Nombre</th>
    </tr>

    <?php foreach ($stats as $s): ?>
        <tr>
            <td><?= ucfirst($s['type_intervention']) ?></td>
            <td><?= $s['total'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<a href="<?= site_url('/') ?>">⬅ Accueil</a>

<?= $this->endSection() ?>
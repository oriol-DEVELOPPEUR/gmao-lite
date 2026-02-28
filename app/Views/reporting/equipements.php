 <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>

<h2>Reporting – Équipements les plus maintenus</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Équipement</th>
        <th>Nombre d’interventions</th>
    </tr>

    <?php foreach ($stats as $s): ?>
        <tr>
            <td><?= esc($s['designation_equip']) ?></td>
            <td><?= $s['total'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>
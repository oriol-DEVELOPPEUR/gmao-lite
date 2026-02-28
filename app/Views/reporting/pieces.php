 <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>

    
<h2>Reporting – Consommation des pièces</h2>

<table border="1" cellpadding="8">
    <tr>
        <th>Pièce</th>
        <th>Quantité consommée</th>
    </tr>

    <?php foreach ($stats as $s): ?>
        <tr>
            <td><?= esc($s['designation_piece']) ?></td>
            <td><?= $s['total'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>
<?= $this->endSection() ?>

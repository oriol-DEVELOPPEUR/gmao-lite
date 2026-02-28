 <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>

<h2>⚠️ Alertes de stock</h2>

<?php if (empty($pieces)): ?>
    <p>Aucune alerte</p>
<?php else: ?>
<table border="1" cellpadding="8">
    <tr>
        <th>Pièce</th>
        <th>Stock</th>
        <th>Seuil</th>
    </tr>

    <?php foreach ($pieces as $p): ?>
    <tr style="background-color:#fdd;">
        <td><?= esc($p['designation_piece']) ?></td>
        <td><?= $p['stock_actuel'] ?></td>
        <td><?= $p['seuil_alerte'] ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>
<?= $this->endSection() ?>
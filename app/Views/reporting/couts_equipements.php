
 <?= $this->extend('layout') ?>
    <?= $this->section('content') ?>

<h2>Coût de maintenance par équipement</h2>

<table border="1" cellpadding="8">
<tr>
    <th>Équipement</th>
    <th>Coût total</th>
</tr>

<?php foreach ($stats as $s): ?>
<tr>
    <td><?= esc($s['designation_equip']) ?></td>
    <td><?= number_format($s['cout_total'], 0, ',', ' ') ?> FCFA</td>
</tr>
<?php endforeach; ?>
</table>
<?= $this->endSection() ?>
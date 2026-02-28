<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h2 class="mb-4">Ajouter un équipement</h2>

<?php if (isset($validation)) : ?>
    <div class="alert alert-danger">
        <?= $validation->listErrors() ?>
    </div>
<?php endif; ?>

<form action="<?= site_url('equipements/store') ?>" method="post" class="card p-4 shadow-sm">

    <div class="mb-3">
        <label class="form-label">Code équipement</label>
        <input type="text" name="code_equip" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Désignation</label>
        <input type="text" name="designation_equip" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Date de mise en service</label>
        <input type="date" name="date_mise_service_equip" class="form-control" required>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="<?= site_url('equipements') ?>" class="btn btn-secondary">
            ← Retour à la liste
        </a>
    </div>

</form>

<?= $this->endSection() ?>
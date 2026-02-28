<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h2 class="mb-4">Ajouter une pièce</h2>

<form action="<?= site_url('pieces/store') ?>" method="post" class="card p-4 shadow-sm">

    <div class="mb-3">
        <label class="form-label">Code pièce</label>
        <input type="text" name="code_piece" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Désignation</label>
        <input type="text" name="designation_piece" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Prix unitaire</label>
        <input type="number" name="prix_unit" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Stock actuel</label>
        <input type="number" name="stock_actuel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Seuil d’alerte</label>
        <input type="number" name="seuil_alerte" class="form-control" required>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="<?= site_url('pieces') ?>" class="btn btn-secondary">
            ← Retour à la liste
        </a>
    </div>

</form>

<?= $this->endSection() ?>
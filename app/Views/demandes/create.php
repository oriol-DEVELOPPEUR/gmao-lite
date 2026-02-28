<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h2 class="mb-4">Nouvelle demande de maintenance</h2>



<form action="<?= site_url('demandes/store') ?>" method="post" class="card p-4 shadow-sm">

    <div class="mb-3">
        <label class="form-label">Équipement</label>
        <select name="equipement_id" class="form-select" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($equipements as $equip) : ?>
                <option value="<?= $equip['id_equip'] ?>">
                    <?= $equip['designation_equip'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Description du problème</label>
        <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Date de la demande</label>
        <input type="date" name="date_demande" class="form-control" required>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">
            Enregistrer
        </button>

        <a href="<?= site_url('demandes') ?>" class="btn btn-secondary">
            ← Retour à la liste
        </a>
    </div>

</form>

<?= $this->endSection() ?>
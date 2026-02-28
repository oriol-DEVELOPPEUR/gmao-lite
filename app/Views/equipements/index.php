<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-cpu"></i> Gestion des équipements
            <span class="badge bg-secondary ms-2">
                <?= count($equipements) ?> affichés
            </span>
        </h2>

        <a href="<?= site_url('equipements/create') ?>" 
           class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Ajouter équipement
        </a>
    </div>

    <!-- FILTRE + RECHERCHE -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body d-flex justify-content-between">

            <select id="filterEtat" class="form-select w-25">
                <option value="">Tous les états</option>
                <option value="DISPONIBLE">Disponible</option>
                <option value="EN PANNE">En panne</option>
                <option value="MAINTENANCE">Maintenance</option>
            </select>

            <input type="text" id="searchInput" 
                   class="form-control w-50"
                   placeholder="🔎 Rechercher un équipement...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="equipementTable">

                    <thead class="table-dark">
                        <tr>
                            <th>Nom</th>
                            
                            <th>Date de mise en service</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($equipements as $e): ?>
                            <tr>

                                <td class="fw-semibold nom">
                                    <?= esc($e['designation_equip']) ?>
                                </td>

                               


                                <td>
                                    <?= date('d/m/Y', strtotime($e['date_mise_service_equip'])) ?>
                                </td>

                                <td class="text-center">

                                    <a href="<?= site_url('equipements/edit/'.$e['id_equip']) ?>" 
                                       class="btn btn-sm btn-outline-primary me-2">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= site_url('equipements/delete/'.$e['id_equip']) ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Supprimer cet équipement ?')">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </td>

                            </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<!-- SCRIPT RECHERCHE + FILTRE -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#equipementTable tbody tr");

    rows.forEach(row => {
        let nom = row.querySelector(".nom").textContent.toLowerCase();
        row.style.display = nom.includes(value) ? "" : "none";
    });
});

document.getElementById("filterEtat").addEventListener("change", function() {
    let value = this.value;
    let rows = document.querySelectorAll("#equipementTable tbody tr");

    rows.forEach(row => {
        let etat = row.querySelector(".etat").textContent.trim();

        if(value === "" || etat.includes(value)){
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

<?= $this->endSection() ?>
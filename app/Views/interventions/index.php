<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER + COMPTEUR -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-tools"></i> Interventions
            <span class="badge bg-secondary ms-2">
                <?= count($interventions) ?> affichées
            </span>
        </h2>

        <a href="<?= site_url('interventions/create') ?>" 
           class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Nouvelle intervention
        </a>
    </div>

    <!-- FILTRE + RECHERCHE -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body d-flex justify-content-between">

            <select id="filterType" class="form-select w-25">
                <option value="">Tous les types</option>
                <option value="Curative">Curative</option>
                <option value="Préventive">Préventive</option>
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

                <table class="table table-hover align-middle" id="interventionTable">

                    <thead class="table-dark">
                        <tr>
                            <th>Équipement</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($interventions as $i): ?>
                            <tr>

                                <td class="fw-semibold equipement">
                                    <?= esc($i['designation_equip']) ?>
                                </td>

                                <td>
                                    <?= date('d/m/Y', strtotime($i['date_intervention'])) ?>
                                </td>

                                <td class="type">
                                    <?php if($i['type_intervention'] == 'Curative'): ?>
                                        <span class="badge bg-danger">Curative</span>
                                    <?php else: ?>
                                        <span class="badge bg-success">Préventive</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-center">
                                    <a href="#" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <!-- PAGINATION -->
            <div class="mt-4">
                <?= $pager->links() ?>
            </div>

        </div>
    </div>

</div>

<!-- SCRIPT FILTRE + RECHERCHE -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#interventionTable tbody tr");

    rows.forEach(row => {
        let equipement = row.querySelector(".equipement").textContent.toLowerCase();
        row.style.display = equipement.includes(value) ? "" : "none";
    });
});

document.getElementById("filterType").addEventListener("change", function() {
    let value = this.value;
    let rows = document.querySelectorAll("#interventionTable tbody tr");

    rows.forEach(row => {
        let type = row.querySelector(".type").textContent.trim();
        if(value === "" || type.includes(value)){
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

<?= $this->endSection() ?>
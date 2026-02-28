<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-clipboard-check"></i> Demandes de maintenance
            <span class="badge bg-secondary ms-2">
                <?= count($demandes) ?> affichées
            </span>
        </h2>

        <a href="<?= site_url('demandes/create') ?>" 
           class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Nouvelle demande
        </a>
    </div>

    <!-- FILTRE + RECHERCHE -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body d-flex justify-content-between">

            <select id="filterStatut" class="form-select w-25">
                <option value="">Tous les statuts</option>
                <option value="OUVERT">Ouvert</option>
                <option value="EN_COURS">En cours</option>
                <option value="CLOTURER">Clôturé</option>
            </select>

            <input type="text" id="searchInput" 
                   class="form-control w-50"
                   placeholder="🔎 Rechercher une description...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="demandeTable">

                    <thead class="table-dark">
                        <tr>
                            <th>Description</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($demandes as $d): ?>
                            <tr>

                                <!-- Description -->
                                <td class="fw-semibold description">
                                    <?= esc($d['description']) ?>
                                </td>

                                <!-- Statut -->
                                <td class="statut">
                                    <?php if($d['statut_demande'] == 'OUVERT'): ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-circle"></i> OUVERT
                                        </span>
                                    <?php elseif($d['statut_demande'] == 'EN_COURS'): ?>
                                        <span class="badge bg-primary">
                                            <i class="bi bi-hourglass-split"></i> EN COURS
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> CLOTURÉ
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <!-- Actions -->
                                <td class="text-center">

                                        <?php if($d['statut_demande'] != 'CLOTURER'): ?>

                                    <!-- Bouton Intervenir actif -->
                                              <a href="<?= site_url('interventions/create/'.$d['id_demande']) ?>" 
                                                 class="btn btn-sm btn-outline-primary me-2">
                                               <i class="bi bi-tools"></i> Intervenir
                                              </a>

                                              <!-- Bouton Clôturer actif -->
                                           <a href="<?= site_url('demandes/close/'.$d['id_demande']) ?>" 
                                                 class="btn btn-sm btn-outline-success">
                                                 <i class="bi bi-check-lg"></i> Clôturer
                                              </a>

                                                   <?php else: ?>
                                               
                                                       <!-- Intervenir désactivé -->
                                                       <button class="btn btn-sm btn-secondary me-2" disabled>
                                                      <i class="bi bi-tools"></i> Intervenir
                                                       </button>
                                               
                                                       <!-- Clôturer désactivé -->
                                                    <button class="btn btn-sm btn-secondary" disabled>
                                                           <i class="bi bi-lock"></i> Clôturé
                                                       </button>

                                                   <?php endif; ?>

                                               </td>

                            </tr>
                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<!-- SCRIPT FILTRE + RECHERCHE -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#demandeTable tbody tr");

    rows.forEach(row => {
        let description = row.querySelector(".description").textContent.toLowerCase();
        row.style.display = description.includes(value) ? "" : "none";
    });
});

document.getElementById("filterStatut").addEventListener("change", function() {
    let value = this.value;
    let rows = document.querySelectorAll("#demandeTable tbody tr");

    rows.forEach(row => {
        let statut = row.querySelector(".statut").textContent.trim();
        if(value === "" || statut.includes(value)){
            row.style.display = "";
        } else {
            row.style.display = "none";
        }
    });
});
</script>

<?= $this->endSection() ?>
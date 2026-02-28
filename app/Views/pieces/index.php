<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">
            <i class="bi bi-box-seam"></i> Gestion des pièces
            <span class="badge bg-secondary ms-2">
                <?= count($pieces) ?> affichées
            </span>
        </h2>

        <a href="<?= site_url('pieces/create') ?>" 
           class="btn btn-primary shadow-sm">
            <i class="bi bi-plus-circle"></i> Ajouter une pièce
        </a>
    </div>

    <!-- FILTRE + RECHERCHE -->
    <div class="card shadow border-0 mb-4">
        <div class="card-body d-flex justify-content-between">

            <select id="filterStock" class="form-select w-25">
                <option value="">Tous les stocks</option>
                <option value="critique">Stock critique (&lt; 5)</option>
                <option value="normal">Stock normal</option>
            </select>

            <input type="text" id="searchInput" 
                   class="form-control w-50"
                   placeholder="🔎 Rechercher une pièce...">
        </div>
    </div>

    <!-- TABLE -->
    <div class="card shadow border-0">
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle" id="pieceTable">

                    <thead class="table-dark">
                        <tr>
                            <th>Nom</th>
                            <th>Prix unitaire</th>
                            <th>Stock</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($pieces as $p): ?>
                            <tr>

                                <!-- Nom -->
                                <td class="fw-semibold nom">
                                    <?= esc($p['designation_piece']) ?>
                                </td>

                                <!-- Prix -->
                                <td>
                                    <?= number_format($p['prix_unit'], 3) ?> FCFA
                                </td>

                                <!-- Stock -->
                                <td class="stock">
                                    <?php if($p['is_critique']): ?>
                                        <span class="badge bg-danger">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <?= $p['stock_actuel'] ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <?= $p['stock_actuel'] ?>
                                        </span>
                                    <?php endif; ?>

                                     
                                </td>

                                <!-- Actions -->
                                <td class="text-center">

                                    <a href="<?= site_url('pieces/edit/'.$p['id_piece']) ?>" 
                                       class="btn btn-sm btn-outline-primary me-2">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= site_url('pieces/delete/'.$p['id_piece']) ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Supprimer cette pièce ?')">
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

<!-- SCRIPT FILTRE + RECHERCHE -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#pieceTable tbody tr");

    rows.forEach(row => {
        let nom = row.querySelector(".nom").textContent.toLowerCase();
        row.style.display = nom.includes(value) ? "" : "none";
    });
});

document.getElementById("filterStock").addEventListener("change", function() {
    let value = this.value;
    let rows = document.querySelectorAll("#pieceTable tbody tr");

    rows.forEach(row => {
        let stock = parseInt(row.querySelector(".stock").textContent);

        if(value === ""){
            row.style.display = "";
        }
        else if(value === "critique" && stock < 5){
            row.style.display = "";
        }
        else if(value === "normal" && stock >= 5){
            row.style.display = "";
        }
        else{
            row.style.display = "none";
        }
    });
});
</script>

<?= $this->endSection() ?>
<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="container mt-4">

  <h2 class="mb-4">🛠️ Créer une intervention</h2>

  
  <form action="<?= site_url('interventions/store') ?>" method="post" onsubmit="return verifierDoublons();">

    <!-- Demande -->
    <div class="mb-3">
      <label class="form-label">Demande</label>
      <select name="id_demande" class="form-select" required>
        <option value="">-- Choisir une demande --</option>
        <?php foreach ($demandes as $demande) : ?>
          <option value="<?= $demande['id_demande'] ?>">
            Demande #<?= $demande['id_demande'] ?> - <?= esc($demande['statut_demande']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- Date -->
    <div class="mb-3">
      <label class="form-label">Date intervention</label>
      <input type="date" name="date_intervention" class="form-control" value="<?= date('Y-m-d') ?>">
    </div>

    <!-- Type -->
    <div class="mb-3">
      <label class="form-label">Type d’intervention</label>
      <select name="type_intervention" class="form-select" required>
        <option value="">-- Type d'intervention --</option>
        <option value="curative">Curative</option>
        <option value="preventive">Préventive</option>
      </select>
    </div>

    <!-- Équipement -->
    <div class="mb-3">
      <label class="form-label">Équipement</label>
      <select name="id_equip" class="form-select" required>
        <option value="">-- Choisir un équipement --</option>
        <?php foreach ($equipements as $equipement) : ?>
          <option value="<?= $equipement['id_equip'] ?>">
            <?= esc($equipement['designation_equip']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <hr>
    <h5 class="mt-4">🔩 Pièces consommées</h5>

    <div id="pieces-container">

      <div class="row g-2 align-items-end piece-row mb-2">
        <div class="col-md-6">
          <label class="form-label">Pièce</label>
          <select name="pieces[0][id_piece]" class="form-select" required onchange="calculerCoutTotal()">
            <option value="">-- Pièce --</option>
            <?php foreach ($pieces as $piece): ?>
              <option value="<?= $piece['id_piece'] ?>" data-prix="<?= $piece['prix_unit'] ?? 0 ?>"
                <?= $piece['stock_actuel'] <= 0 ? 'disabled' : '' ?>>
                <?= esc($piece['designation_piece']) ?> (Stock: <?= $piece['stock_actuel'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label class="form-label"> Quantité</label>
          <input type="number" name="pieces[0][quantite]" class="form-control" min="1" required oninput="calculerCoutTotal()">
        </div>

        <div class="col-md-3">
          <button type="button" class="btn btn-outline-danger" onclick="supprimerLigne(this)">Supprimer</button>
        </div>
      </div>

    </div>

    <button type="button" class="btn btn-outline-primary mb-3" onclick="ajouterPiece()">➕ Ajouter une pièce</button>

    <h5>💰 Coût total estimé : <span id="cout-total" class="badge bg-primary">0</span> FCFA</h5>

    <div class="mt-4 d-flex gap-2">
      <button type="submit" class="btn btn-success">💾 Enregistrer l’intervention</button>
      <a href="<?= site_url('interventions') ?>" class="btn btn-secondary">⬅ Retour</a>
    </div>

  </form>

  <p class="text-muted mt-3">
    Le stock sera automatiquement mis à jour après validation.
  </p>

</div>

<script>
let indexPiece = 1;

function ajouterPiece() {
    const container = document.getElementById('pieces-container');

    const div = document.createElement('div');
    div.className = 'row g-2 align-items-end piece-row mb-2';
    div.innerHTML = `
      <div class="col-md-6">
        <select name="pieces[${indexPiece}][id_piece]" class="form-select" required onchange="calculerCoutTotal()">
          <option value="">-- Pièce --</option>
          <?php foreach ($pieces as $piece): ?>
            <option value="<?= $piece['id_piece'] ?>" data-prix="<?= $piece['prix_unit'] ?? 0 ?>">
              <?= esc($piece['designation_piece']) ?> (Stock: <?= $piece['stock_actuel'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <input type="number" name="pieces[${indexPiece}][quantite]" class="form-control" min="1" required oninput="calculerCoutTotal()">
      </div>

      <div class="col-md-3">
        <button type="button" class="btn btn-outline-danger" onclick="supprimerLigne(this)">Supprimer</button>
      </div>
    `;

    container.appendChild(div);
    indexPiece++;
}

function supprimerLigne(btn) {
    btn.closest('.piece-row').remove();
    calculerCoutTotal();
}

function calculerCoutTotal() {
    let total = 0;

    document.querySelectorAll('.piece-row').forEach(row => {
        const select = row.querySelector('select');
        const input  = row.querySelector('input[type="number"]');

        if (!select || !input) return;
        if (!select.value || !input.value) return;

        const prix = parseFloat(select.selectedOptions[0].dataset.prix);
        const quantite = parseInt(input.value);

        if (isNaN(prix) || isNaN(quantite)) return;

        total += prix * quantite;
    });

    document.getElementById('cout-total').innerText = total.toLocaleString('fr-FR');
}

function verifierDoublons() {
    let selectionnees = [];
    let doublon = false;

    document.querySelectorAll('.piece-row select').forEach(select => {
        if (select.value) {
            if (selectionnees.includes(select.value)) {
                doublon = true;
                select.classList.add('is-invalid');
            } else {
                selectionnees.push(select.value);
                select.classList.remove('is-invalid');
            }
        }
    });

    if (doublon) {
        alert('Une même pièce ne peut pas être sélectionnée plusieurs fois');
        return false;
    }
    return true;
}
</script>

<?= $this->endSection() ?>
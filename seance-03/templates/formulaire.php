<h1 class="h3 mb-4">Nouveau prêt</h1>

<div class="row justify-content-center">
  <div class="col-md-8 col-lg-6">
    <div class="bg-white border rounded shadow-sm p-4">

      <?php if ($erreurs): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
              <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= url('/prets/nouveau') ?>" method="post">
        <div class="mb-3">
          <label for="equipement" class="form-label">Équipement</label>
          <select id="equipement" name="equipement" class="form-select">
            <option value="">Choisir</option>
            <?php foreach ($disponibles as $eq): ?>
              <option value="<?= (int) $eq['id'] ?>" <?= (int) $v['equipement'] === (int) $eq['id'] ? 'selected' : '' ?>>
                <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
          <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($v['emprunteur']) ?>">
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">E-mail</label>
          <input type="text" id="email" name="email" class="form-control" value="<?= e($v['email']) ?>">
        </div>

        <div class="mb-3">
          <label for="date_sortie" class="form-label">Date de sortie</label>
          <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($v['date_sortie']) ?>">
        </div>

        <div class="mb-3">
          <label for="date_retour_prevue" class="form-label">Date de retour prévue</label>
          <input type="date" id="date_retour_prevue" name="date_retour_prevue" class="form-control" value="<?= e($v['date_retour_prevue']) ?>">
        </div>

        <div class="mb-3">
          <label for="remarques" class="form-label">Remarques</label>
          <textarea id="remarques" name="remarques" class="form-control" rows="3"><?= e($v['remarques']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="<?= url('/equipements') ?>" class="btn btn-secondary">Annuler</a>
      </form>
    </div>
  </div>
</div>

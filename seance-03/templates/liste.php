<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Liste des équipements</h1>
  <a href="<?= url('/prets/nouveau') ?>" class="btn btn-success">Nouveau</a>
</div>

<form method="get" action="<?= url('/equipements') ?>" class="row g-2 mb-3">
  <div class="col-auto">
    <input type="text" name="q" class="form-control" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
  </div>
  <div class="col-auto">
    <button class="btn btn-primary">Rechercher</button>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr><th>Référence</th><th>Désignation</th><th>État</th><th>Détails</th></tr>
    </thead>
    <tbody>
      <?php if (!$equipements): ?>
        <tr><td colspan="4">Aucun équipement</td></tr>
      <?php endif; ?>
      <?php foreach ($equipements as $eq): ?>
        <tr>
          <td><?= e($eq['reference']) ?></td>
          <td><?= e($eq['designation']) ?></td>
          <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
          <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $eq['id']) ?>">Voir</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

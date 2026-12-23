<h1 class="h3 mb-4"><?= e($eq['designation']) ?></h1>

<div class="bg-white border rounded shadow-sm p-4 mb-4">
  <dl class="row mb-3">
    <dt class="col-sm-3">Référence</dt>
    <dd class="col-sm-9"><?= e($eq['reference']) ?></dd>

    <dt class="col-sm-3">Désignation</dt>
    <dd class="col-sm-9"><?= e($eq['designation']) ?></dd>

    <dt class="col-sm-3">État</dt>
    <dd class="col-sm-9"><?= e($eq['etat']) ?></dd>
  </dl>

  <?php if ($eq['etat'] === 'Disponible'): ?>
    <a href="<?= url('/prets/nouveau?equipement=' . (int) $eq['id']) ?>" class="btn btn-success">Emprunter</a>
  <?php endif; ?>
  <a href="<?= url('/equipements') ?>" class="btn btn-secondary">Retour à la liste</a>
</div>

<h2 class="h5">Historique des prêts</h2>
<div class="table-responsive">
  <table class="table table-striped">
    <thead>
      <tr><th>Emprunteur</th><th>Sortie</th><th>Retour prévu</th><th>Retour effectif</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php if (!$prets): ?>
        <tr><td colspan="5">Aucun prêt</td></tr>
      <?php endif; ?>
      <?php foreach ($prets as $p): ?>
        <tr>
          <td><?= e($p['emprunteur']) ?></td>
          <td><?= e($p['date_sortie']) ?></td>
          <td><?= e($p['date_retour_prevue']) ?></td>
          <td><?= $p['date_retour_effective'] ? e($p['date_retour_effective']) : 'Pas encore rendu' ?></td>
          <td>
            <?php if (!$p['date_retour_effective']): ?>
              <form method="post" action="<?= url('/prets/' . (int) $p['id'] . '/retour') ?>" class="m-0">
                <button class="btn btn-sm btn-primary">Enregistrer le retour</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

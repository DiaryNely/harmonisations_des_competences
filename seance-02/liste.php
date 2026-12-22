<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';

$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
$stmt->execute(['%' . $q . '%']);
$equipements = $stmt->fetchAll();

$titre = 'Liste des équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="h3 mb-0">Liste des équipements</h1>
      <a href="formulaire.php" class="btn btn-success">Nouveau</a>
    </div>

    <form method="get" class="row g-2 mb-3">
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
          <tr>
            <th>Référence</th>
            <th>Désignation</th>
            <th>État</th>
            <th>Détails</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!$equipements): ?>
            <tr><td colspan="4">Aucun équipement</td></tr>
          <?php endif; ?>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= e($eq['reference']) ?></td>
              <td><?= e($eq['designation']) ?></td>
              <td>
                <span class="badge <?= $eq['etat'] === 'Disponible' ? 'bg-success' : ($eq['etat'] === 'Prêté' ? 'bg-warning' : 'bg-danger') ?>">
                  <?= e($eq['etat']) ?>
                </span>
              </td>
              <td><a class="btn btn-sm btn-outline-primary" href="details.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>

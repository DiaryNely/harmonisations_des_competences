<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$erreurs = [];

// Valeurs du formulaire (vides au premier affichage)
$equipement = $_POST['equipement'] ?? $_GET['equipement'] ?? '';
$emprunteur = trim($_POST['emprunteur'] ?? '');
$email      = trim($_POST['email'] ?? '');
$sortie     = $_POST['date_sortie'] ?? '';
$retour     = $_POST['date_retour_prevue'] ?? '';
$remarques  = trim($_POST['remarques'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validation
    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($sortie === '' || $retour === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($retour < $sortie) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$equipement]);
    if (!$stmt->fetchColumn()) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    // Enregistrement : prêt + changement d'état en une seule transaction
    if (!$erreurs) {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                               VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$equipement, $emprunteur, $email, $sortie, $retour, $remarques]);
        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$equipement]);
        $pdo->commit();

        header('Location: details.php?id=' . (int) $equipement);
        exit;
    }
}

$disponibles = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();

$titre = 'Nouveau prêt';
$page = 'formulaire';
require __DIR__ . '/inc/header.php';
?>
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

          <form action="formulaire.php" method="post">
            <div class="mb-3">
              <label for="equipement" class="form-label">Équipement</label>
              <select id="equipement" name="equipement" class="form-select">
                <option value="">Choisir</option>
                <?php foreach ($disponibles as $eq): ?>
                  <option value="<?= (int) $eq['id'] ?>" <?= (int) $equipement === (int) $eq['id'] ? 'selected' : '' ?>>
                    <?= e($eq['reference']) ?> - <?= e($eq['designation']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
              <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($emprunteur) ?>">
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="text" id="email" name="email" class="form-control" value="<?= e($email) ?>">
            </div>

            <div class="mb-3">
              <label for="date_sortie" class="form-label">Date de sortie</label>
              <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($sortie) ?>">
            </div>

            <div class="mb-3">
              <label for="date_retour_prevue" class="form-label">Date de retour prévue</label>
              <input type="date" id="date_retour_prevue" name="date_retour_prevue" class="form-control" value="<?= e($retour) ?>">
            </div>

            <div class="mb-3">
              <label for="remarques" class="form-label">Remarques</label>
              <textarea id="remarques" name="remarques" class="form-control" rows="3"><?= e($remarques) ?></textarea>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer</button>
            <a href="liste.php" class="btn btn-secondary">Annuler</a>
          </form>
        </div>
      </div>
    </div>
<?php require __DIR__ . '/inc/footer.php'; ?>

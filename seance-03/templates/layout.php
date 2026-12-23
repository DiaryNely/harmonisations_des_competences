<?php $chemin = chemin_courant(); $message = flash_lire(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="/css/style.css" rel="stylesheet">
</head>
<body>
  <header>
    <nav class="navbar navbar-expand-md navbar-dark navbar-labo">
      <div class="container">
        <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Afficher le menu">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link <?= str_starts_with($chemin, '/equipements') ? 'active' : '' ?>" href="<?= url('/equipements') ?>">Liste</a></li>
            <li class="nav-item"><a class="nav-link <?= $chemin === '/prets/nouveau' ? 'active' : '' ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a></li>
          </ul>
        </div>
      </div>
    </nav>
  </header>

  <main class="container my-4">
<?php if ($message): ?>
    <div class="alert alert-success"><?= e($message) ?></div>
<?php endif; ?>
<?= $contenu ?>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

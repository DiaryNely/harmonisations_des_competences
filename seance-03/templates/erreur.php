<div class="alert alert-danger">
  <h1 class="h4">Erreur <?= (int) $code ?></h1>
  <p class="mb-0"><?= e($message) ?></p>
</div>
<a href="<?= url('/equipements') ?>" class="btn btn-secondary">Retour à la liste</a>

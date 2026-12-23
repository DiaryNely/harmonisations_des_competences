<h1 class="h3 mb-3"><?= e(NOM_APPLICATION) ?></h1>
<p><?= (int) $nb ?> équipements enregistrés.</p>
<a href="<?= url('/equipements') ?>" class="btn btn-primary">Voir la liste</a>
<a href="<?= url('/prets/nouveau') ?>" class="btn btn-success">Nouveau prêt</a>

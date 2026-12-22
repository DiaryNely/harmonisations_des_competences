<?php
require __DIR__ . '/inc/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée : cette action n\'accepte que POST.');
}

$pretId = (int) ($_POST['pret_id'] ?? 0);
$pdo = connecter();

$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
    $stmt->execute([$pretId]);
    $pret = $stmt->fetch();

    if (!$pret) {
        $pdo->rollBack();
        http_response_code(404);
        exit('Prêt introuvable ou déjà rendu.');
    }

    $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
    $stmt->execute([date('Y-m-d'), $pretId]);

    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
    $stmt->execute([$pret['equipement_id']]);

    $pdo->commit();
} catch (Throwable $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    exit('Erreur lors de l\'enregistrement du retour.');
}

header('Location: details.php?id=' . (int) $pret['equipement_id']);
exit;

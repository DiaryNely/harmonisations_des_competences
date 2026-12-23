<?php
function action_accueil(): void
{
    $nb = connecter()->query('SELECT COUNT(*) FROM equipements')->fetchColumn();
    vue('accueil', ['nb' => $nb], 'Accueil');
}

function action_liste(): void
{
    $q = $_GET['q'] ?? '';
    $stmt = connecter()->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference');
    $stmt->execute(['%' . $q . '%']);
    vue('liste', ['equipements' => $stmt->fetchAll(), 'q' => $q], 'Liste des équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $eq = $stmt->fetch();
    if (!$eq) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    vue('detail', ['eq' => $eq, 'prets' => $stmt->fetchAll()], "Détails de l'équipement");
}

// Affiche le formulaire (GET) ou le ré-affiche avec les erreurs (POST invalide)
function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $disponibles = connecter()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
    vue('formulaire', ['v' => $valeurs, 'erreurs' => $erreurs, 'disponibles' => $disponibles], 'Nouveau prêt');
}

function action_formulaire(): void
{
    afficher_formulaire([
        'equipement'         => $_GET['equipement'] ?? '',
        'emprunteur'         => '',
        'email'              => '',
        'date_sortie'        => '',
        'date_retour_prevue' => '',
        'remarques'          => '',
    ], []);
}

function action_enregistrer(): void
{
    $pdo = connecter();
    $v = [
        'equipement'         => $_POST['equipement'] ?? '',
        'emprunteur'         => trim($_POST['emprunteur'] ?? ''),
        'email'              => trim($_POST['email'] ?? ''),
        'date_sortie'        => $_POST['date_sortie'] ?? '',
        'date_retour_prevue' => $_POST['date_retour_prevue'] ?? '',
        'remarques'          => trim($_POST['remarques'] ?? ''),
    ];
    $erreurs = [];

    if ($v['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($v['date_sortie'] === '' || $v['date_retour_prevue'] === '') {
        $erreurs[] = 'Les deux dates sont obligatoires.';
    } elseif ($v['date_retour_prevue'] < $v['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la sortie.';
    }

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM equipements WHERE id = ? AND etat = 'Disponible'");
    $stmt->execute([$v['equipement']]);
    if (!$stmt->fetchColumn()) {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

    if ($erreurs) {
        afficher_formulaire($v, $erreurs);
        return;
    }

    // Prêt + changement d'état en une seule transaction
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                           VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$v['equipement'], $v['emprunteur'], $v['email'], $v['date_sortie'], $v['date_retour_prevue'], $v['remarques']]);
    $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
    $stmt->execute([$v['equipement']]);
    $pdo->commit();

    flash('Prêt enregistré.');
    rediriger('/equipements/' . (int) $v['equipement']);
}

function action_retour(int $pretId): void
{
    $pdo = connecter();
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT equipement_id FROM prets WHERE id = ? AND date_retour_effective IS NULL');
        $stmt->execute([$pretId]);
        $pret = $stmt->fetch();

        if (!$pret) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable ou déjà rendu.');
        }

        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
        $stmt->execute([date('Y-m-d'), $pretId]);
        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$pret['equipement_id']]);
        $pdo->commit();
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, "Erreur lors de l'enregistrement du retour.");
    }

    flash('Retour enregistré.');
    rediriger('/equipements/' . (int) $pret['equipement_id']);
}

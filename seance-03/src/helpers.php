<?php
// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

// Chemin demandé, sans paramètres ni barre finale
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function url(string $chemin = '/'): string
{
    return $chemin;
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning',
        default      => 'bg-danger',
    };
}

// Exécute un gabarit, puis l'insère dans la mise en page
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $titre = $titre !== '' ? $titre : NOM_APPLICATION;
    require RACINE . '/templates/layout.php';
}

// Message affiché une seule fois (stocké en session)
function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function flash_lire(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}

function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}

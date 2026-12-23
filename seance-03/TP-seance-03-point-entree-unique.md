# Séance 3 : point d'entrée unique et routage

**Cours** : Harmonisation des compétences, Master 1 · **Durée** : 1 h 30 (cœur) \+ 1 h (extension) · **Fil rouge** : application de prêt de matériel

**Prérequis** : application de la séance 2 terminée (`php init.php` et `php -S` fonctionnent), tag `seance-02` poussé.

---

## 1\. Objectifs

À la fin de la séance, vous savez :

- expliquer pourquoi une application web a intérêt à n'exposer qu'un seul fichier PHP ;  
- configurer le serveur intégré de PHP sur un dossier public ;  
- lire la méthode et le chemin d'une requête, et choisir le code à exécuter avec une table de routes ;  
- séparer actions (logique), gabarits (HTML) et fonctions d'aide ;  
- répondre correctement aux erreurs 404 et 405 ;  
- expliquer l'intérêt de séparer un dossier public du code source (sécurité).

**Livrables** : une application réorganisée dans `seance-03/` avec `public/index.php` pour seul point d'entrée, le journal `journal-seance-03.md` rempli, et le tag `seance-03`.

---

## 2\. Règles de travail

Dépôt, dossiers, journal et IA fonctionnent comme aux séances précédentes :

| Dossier | Contenu |
| :---- | :---- |
| `journal/seance-03/` | Journal Markdown de la séance et captures d'écran |
| `seance-03/` | Sources du projet pour la séance |

### IA : autorisée, encadrée, journalisée

Règle d'or : **10 minutes d'essai seul avant le premier prompt.**

| Niveau | Usage autorisé | Usage interdit |
| :---- | :---- | :---- |
| 1 (guidé) | Expliquer une fonction, une instruction, un message d'erreur | Demander le fichier complet |
| 2 (semi-guidé) | Relire votre code, expliquer la documentation | Générer la partie entière |
| 3 (défi) | Comparer des approches, générer un brouillon | Coller sans lire ni justifier |

Chaque échange est noté dans le **journal IA**. Un code que vous ne pouvez pas expliquer ligne par ligne ne compte pas comme acquis.

---

## 3\. Mise en place (10 min)

Depuis la racine de votre dépôt `m1-pret-materiel` :

1. Copiez `seance-02/` en `seance-03/`. Le dossier `seance-02/` ne change plus.  
2. Dans `seance-03/`, créez l'arborescence suivante. Les fichiers existants seront déplacés et transformés au fil des parties.

```
seance-03/
├── .gitignore
├── data/
├── public/
│   └── index.php
├── src/
│   ├── config.php
│   ├── db.php
│   ├── helpers.php
│   ├── router.php
│   ├── routes.php
│   └── actions.php
├── templates/
│   ├── layout.php
│   ├── accueil.php
│   ├── liste.php
│   ├── detail.php
│   ├── formulaire.php
│   └── erreur.php
├── schema.sql
└── init.php
```

3. Copiez le journal dans `journal/seance-03/journal-seance-03.md` et renseignez votre **numéro ETU**.  
4. Dans le journal, section 1, comparez vos trois défauts notés à la fin de la séance 2 avec l'état actuel du code.

---

# CŒUR DE SÉANCE (1 h 30\)

## Partie 1 · Niveau 1, guidé : un seul point d'entrée (25 min)

### Rappel

Jusqu'ici, chaque page est un fichier que le navigateur appelle directement (`liste.php`, `detail.php`). Chaque fichier doit alors répéter la connexion, l'inclusion du gabarit et les contrôles. Avec un **point d'entrée unique** (*front controller*), le serveur envoie toutes les requêtes à un seul fichier, `public/index.php`, qui décide du code à exécuter. Les adresses deviennent lisibles : `/equipements/3` au lieu de `detail.php?id=3`.

Le serveur intégré de PHP accepte un dossier racine : pour toute adresse qui ne correspond à aucun fichier existant de ce dossier, il exécute `index.php`.

```sh
php -S localhost:8000 -t public
```

### 1.1 Observer la requête

Créez `public/index.php` avec le contenu suivant, lancez le serveur, puis visitez `/`, `/equipements`, `/equipements/3?q=cam` et `/n-importe-quoi`.

```php
<?php
header('Content-Type: text/plain; charset=UTF-8');

echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";
```

Notez dans le journal les éléments qui changent selon l'adresse visitée et ceux qui restent identiques.

### 1.2 Isoler le chemin demandé

Dans `src/helpers.php`, complétez la fonction qui renvoie le chemin demandé sans paramètres ni barre finale (`/equipements/` doit donner `/equipements`, et `/` doit rester `/`) :

```php
<?php
function chemin_courant(): string
{
    $chemin = ___($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : ___($chemin, '/');
}
```

### 1.3 Configuration et connexion

Dans `src/config.php`, déclarez les constantes `RACINE`, `DB_FILE` et `NOM_APPLICATION`. Déplacez la connexion PDO de `inc/db.php` vers `src/db.php` et faites en sorte que la connexion ne soit ouverte **qu'une seule fois** par requête, quel que soit le nombre d'appels à `connecter()`.

**Questions pour le journal** : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?

---

## Partie 2 · Niveau 1, guidé : le routeur (25 min)

### Rappel

Une **route** associe une méthode HTTP et un motif de chemin à une fonction. Les parties variables du chemin (l'identifiant d'un équipement) sont capturées avec une expression régulière, puis passées en paramètres à la fonction.

### 2.1 La table des routes : `src/routes.php`

Complétez les motifs. Le chemin `/equipements/3` doit capturer `3`, le chemin `/equipements/abc` ne doit correspondre à rien.

```php
<?php
return [
    ['GET',  '#^/$#',                       'action_accueil'],
    ['GET',  '#^/equipements$#',            'action_liste'],
    ['GET',  '#^/equipements/(___)$#',      'action_detail'],
    ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
    ['POST', '#^/prets/(___)/retour$#',     'action_retour'],
];
```

### 2.2 Le routeur : `src/router.php`

Complétez les trous. La fonction parcourt les routes, appelle l'action qui correspond et renvoie 404 si aucun chemin ne correspond, 405 si le chemin existe mais pas pour cette méthode.

```php
<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (___($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('___', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(___, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(___, 'Page introuvable.');
}
```

### 2.3 Brancher le tout dans `public/index.php`

Remplacez le contenu de `public/index.php` : il inclut les fichiers de `src/`, charge la table des routes et appelle `repartir()` avec la méthode et le chemin courants. Ce fichier ne contient aucune logique d'application.

### À faire

1. Compléter les trous.  
2. Créer des actions provisoires dans `src/actions.php` qui affichent simplement leur nom (`echo 'action_liste';`) et la valeur du paramètre reçu.  
3. Tester `/`, `/equipements`, `/equipements/3`, `/equipements/abc`, `/prets/nouveau`, et un POST vers `/equipements` (par exemple avec `curl -X POST localhost:8000/equipements`).

**Questions pour le journal** : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?

---

## Partie 3 · Niveau 2, semi-guidé : migrer l'application (40 min)

### Cahier des charges

Migrez les pages de la séance 2 vers la nouvelle architecture. Il n'y a pas de code à compléter : vous écrivez les fichiers à partir du cahier des charges.

| Fichier | Rôle |
| :---- | :---- |
| `src/helpers.php` | `e()`, `classe_etat()`, `url()`, `vue()`, `rediriger()`, `erreur()`, `chemin_courant()` |
| `src/actions.php` | Une fonction par route : `action_accueil`, `action_liste`, `action_detail`, `action_formulaire`, `action_enregistrer`, `action_retour` |
| `templates/layout.php` | Mise en page commune (en-tête, navigation, pied de page) qui affiche la variable `$contenu` |
| `templates/*.php` | Un gabarit par page : il contient du HTML et des affichages, aucun accès à la base |

### Exigences

1. `vue($gabarit, $donnees, $titre)` exécute le gabarit avec les données reçues, capture son affichage, puis l'insère dans `layout.php`. Elle utilise `extract`, `ob_start` et `ob_get_clean`.  
2. Aucun gabarit n'appelle `connecter()` ni ne lit `$_GET` ou `$_POST`.  
3. Tous les liens et actions de formulaire passent par `url()`. Aucune adresse `.php` n'apparaît dans le HTML.  
4. L'élément actif de la navigation est déterminé à partir du chemin courant.  
5. Le formulaire s'affiche en GET (`/prets/nouveau`) et se traite en POST sur la même adresse. En cas d'erreur, il est ré-affiché avec les valeurs saisies et les messages.  
6. Après un prêt enregistré, redirection vers `/equipements/{id}`.  
7. Le retour d'un prêt est une route POST `/prets/{id}/retour` (bouton dans la fiche d'équipement).  
8. `erreur($code, $message)` envoie le code HTTP correspondant et affiche `templates/erreur.php` dans la mise en page.  
9. Une fiche d'équipement inexistante répond 404\.  
10. Les validations du formulaire de la séance 2 sont conservées.

### À faire

1. Déplacer le code page par page, en testant après chaque route.  
2. Supprimer les anciens fichiers `liste.php`, `detail.php`, `formulaire.php`, `retour.php` et le dossier `inc/` de `seance-03/`.  
3. Mettre à jour `init.php` pour qu'il utilise `src/config.php` et `src/db.php`.

**Questions pour le journal** : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?

---

# EXTENSION (1 h)

## Partie 4 · Niveau 2 : tester le routeur (15 min)

Complétez dans le journal le tableau des tests avec `curl -i` ou le navigateur :

| Requête | Code attendu | Code obtenu |
| :---- | :---- | :---- |
| `GET /` |  |  |
| `GET /equipements/` |  |  |
| `GET /equipements/3?q=x` |  |  |
| `GET /equipements/999` |  |  |
| `GET /equipements/abc` |  |  |
| `POST /equipements` |  |  |
| `GET /prets/3/retour` |  |  |
| `POST /prets/3/retour` (prêt déjà rendu) |  |  |
| `GET /index.php` |  |  |

Corrigez le code pour que chaque ligne ait un comportement que vous pouvez justifier.

---

## Partie 5 · Niveau 2 : un dossier public, pourquoi ? (15 min)

### Expérience : exposer la base

1. Arrêtez le serveur. Déplacez temporairement `data/pret.sqlite` dans `public/`, et adaptez `DB_FILE`.  
2. Relancez le serveur, puis ouvrez `http://localhost:8000/pret.sqlite` dans le navigateur. Décrivez le résultat.  
3. Essayez d'obtenir `http://localhost:8000/src/db.php`, `http://localhost:8000/templates/layout.php` et `http://localhost:8000/data/pret.sqlite`. Notez les codes obtenus.  
4. Remettez la base dans `data/` et rétablissez `DB_FILE`.

**Question pour le journal** : quelle règle d'architecture en déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?

---

## Partie 6 · Niveau 3, défis (30 min, un au choix)

| Défi | Consigne |
| :---- | :---- |
| A. Routes à paramètres nommés | Écrire les routes sous la forme `/equipements/{id}` et construire le motif régulier automatiquement dans le routeur |
| B. Message de confirmation | Après un prêt enregistré ou un retour, afficher un message (« Prêt enregistré ») une seule fois, grâce à la session PHP |
| C. Journal d'accès | Ajouter dans `index.php` une journalisation de chaque requête (date, méthode, chemin, code de réponse) dans `data/acces.log` |
| D. Redirection des anciennes adresses | Faire répondre `liste.php?...` et `detail.php?id=...` par une redirection permanente (301) vers les nouvelles adresses |

IA autorisée pour brouillonner, à condition de justifier chaque choix dans le journal.

---

## 4\. Auto-évaluation (5 min, sans IA)

Répondez par écrit dans le journal, de mémoire :

1. Définissez le point d'entrée unique, et indiquez le problème de la séance 2 qu'il résout.  
2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?  
3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?  
4. Quelle différence entre une erreur 404 et une erreur 405 ?  
5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?  
6. Citez deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...).

---

## 5\. Critères de validation

- [ ] `php init.php` recrée la base, `php -S localhost:8000 -t public` démarre l'application  
- [ ] `public/index.php` est le seul fichier PHP accessible directement  
- [ ] Les six routes fonctionnent, avec des adresses sans `.php`  
- [ ] 404 et 405 renvoyés avec le bon code HTTP et une page d'erreur dans la mise en page  
- [ ] Aucun gabarit n'accède à la base ni à `$_GET` ou `$_POST`  
- [ ] Connexion PDO ouverte une seule fois par requête  
- [ ] Toute valeur affichée est échappée, toute requête SQL est préparée  
- [ ] L'expérience de la partie 5 est décrite dans le journal  
- [ ] Journal rempli : étapes, journal IA, erreurs, tests, auto-évaluation  
- [ ] Journal poussé dans `journal/seance-03/` du dépôt public, numéro ETU renseigné  
- [ ] Tag `seance-03` créé et poussé

---

## Rendu : le tag de séance

En fin de séance, une fois tous les commits poussés :

```sh
git tag -a seance-03 -m "Rendu séance 3"
git push origin seance-03
```

Vérifiez sur GitHub (page *Tags*) que `seance-03` apparaît.

---

## 6\. Avant la séance 4

- Rien à installer.  
- Dans le journal, notez **trois limites** de votre code actuel : actions écrites comme fonctions globales, requêtes SQL au milieu de la logique, validation mélangée à l'affichage, absence de structure par objet... La séance 4 commence par ces constats.
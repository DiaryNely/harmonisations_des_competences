# Journal de la séance 3 : point d'entrée unique et routage

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003123 |
| **Nom et prénom** | NELY Hasiniaina Diary |
| **Date** | 23/12/2026 |
| **Durée réelle** | 2 h 30 |
| **Dépôt public** | https://github.com/DiaryNely/harmonisations_des_competences |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | Séance 02 : PHP et SQLite, sécurité, retour de prêt |
| **Système et version de PHP** | Windows 11 Pro, PHP 8.2.29 , extension `pdo_sqlite` |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | [ ] | [x] | [ ] | [ ] |
| Écrire une expression régulière simple | [ ] | [x] | [ ] | [ ] |
| Organiser du code en plusieurs fichiers | [ ] | [ ] | [x] | [ ] |
| Utiliser les fonctions de mise en tampon (`ob_start`) | [x] | [ ] | [ ] | [ ] |
| Notions de sécurité d'un serveur web | [ ] | [x] | [ ] | [ ] |

Les trois défauts de la séance 2 repérés à la fin du TP précédent, comparés à l'état actuel du code :

1. Du SQL au milieu du HTML, dans chaque page : maintenant le SQL est dans `src/actions.php` et les gabarits ne contiennent que du HTML (défaut corrigé, mais le SQL est encore dans les actions).
2. Connexion, vérification de l'identifiant et en-tête recopiés d'une page à l'autre : maintenant écrits une seule fois (`connecter()`, `layout.php`, routeur) (corrigé).
3. L'échappement `e()` à faire à la main à chaque affichage : toujours le cas dans les gabarits (non corrigé).

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Création de `seance-03/` avec l'arborescence `public/`, `src/`, `templates/`, `data/`. `public/index.php` d'observation (méthode, URI, chemin, requête) testé sur `/`, `/equipements`, `/equipements/3?q=cam`, `/n-importe-quoi`. `chemin_courant()` dans `src/helpers.php`. `src/config.php` (`RACINE`, `DB_FILE`, `NOM_APPLICATION`) et `src/db.php` avec une connexion ouverte une seule fois | Faire en sorte que la connexion ne soit ouverte qu'une fois | Variable `static $pdo` dans `connecter()` : deux appels renvoient le même objet |
|  | 2 | `src/routes.php` (6 routes, motifs avec `(\d+)`) et `src/router.php` (`repartir()`) : 404 si aucun chemin ne correspond, 405 si le chemin existe pour une autre méthode ; `public/index.php` réduit à l'inclusion des fichiers et à l'appel de `repartir()` | Éviter que `/equipements/abc` corresponde à une route | Motif `(\d+)` : seuls les chiffres sont acceptés, sinon 404 |
|  | 3 | Migration des pages de la séance 2 : `src/actions.php` (une fonction par route), `templates/layout.php` et un gabarit par page, helpers `vue()`, `url()`, `rediriger()`, `erreur()`, `classe_etat()`. Anciens fichiers `liste.php`, `details.php`, `formulaire.php`, `retour.php`, `inc/` supprimés. `init.php` utilise `src/config.php` et `src/db.php` | Le formulaire doit s'afficher en GET et se traiter en POST sur la même adresse | Deux actions sur la même adresse (`action_formulaire`, `action_enregistrer`), qui partagent `afficher_formulaire()` pour ré-afficher la saisie et les erreurs |
|  | 4 | Tableau de tests du routeur avec `curl` (section 3) | | |
|  | 5 | Expérience du dossier public : base déplacée dans `public/`, test des adresses, base remise dans `data/` (section 4) | | |
|  | 6 | Défi B : message de confirmation affiché une seule fois grâce à la session (section 7) | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : avant `rtrim`, les deux adresses sont deux chemins différents : `/equipements/` ne correspondrait pas au motif `#^/equipements$#` et donnerait une 404. Après `rtrim`, la barre finale est supprimée et les deux adresses mènent à la même page (`/` reste `/`). `public/` est la racine du serveur pour que seul ce dossier soit accessible depuis le navigateur : le code (`src/`, `templates/`), la configuration et la base (`data/`) restent hors de portée.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : `...` décompose un tableau en arguments : `$action(...[3])` revient à `$action(3)`. La 404 dit que l'adresse n'existe pas, la 405 dit qu'elle existe mais pas pour cette méthode (l'en-tête `Allow` indique alors celles qui sont permises) : le client ne corrige pas la même chose. Convertir en entier avec `intval` dans le routeur garantit que les actions reçoivent un `int` (compatible avec les types déclarés), et on le fait une seule fois au lieu de le répéter dans chaque action.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : un seul, `public/index.php`. Les autres fichiers PHP sont hors du dossier public (`/src/db.php` et `/templates/layout.php` donnent 404). Chaque ancienne page contenait : l'inclusion de la connexion et l'ouverture de la base, l'en-tête et la navigation, le pied de page, la lecture et le contrôle de `$_GET['id']`, et l'affichage des erreurs. Tout cela est maintenant écrit une seule fois (`connecter()`, `layout.php`, `erreur()`, le routeur).

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : ne jamais les placer dans le dossier public. Seul ce qui doit être servi au navigateur (point d'entrée, CSS) va dans `public/` ; configuration, mots de passe, base et code restent en dehors.

---

## 3\. Tests du routeur (partie 4\)

Captures : `captures/01-liste.png`, `captures/02-detail.png`, `captures/03-erreur-404.png`, `captures/04-erreur-405.png`, `captures/05-formulaire-erreurs.png`.

Tests faits avec `curl -i` sur `php -S localhost:8000 -t public`, base à l'état initial.

| Test | Résultat observé | Conforme à l'attendu ? |
| :---- | :---- | :---- |
| `GET /` | 200, page d'accueil | Oui |
| `GET /equipements/` | 200, même page que `/equipements` (barre finale retirée) | Oui |
| `GET /equipements/3?q=x` | 200, fiche de l'équipement 3 ; `q` est ignoré par cette route | Oui |
| `GET /equipements/999` | 404, page « Erreur 404 » dans la mise en page (équipement introuvable) | Oui |
| `GET /equipements/abc` | 404 : le motif `(\d+)` ne correspond pas | Oui |
| `POST /equipements` | 405, en-tête `Allow: GET, POST`, page « Erreur 405 » | Oui |
| `GET /prets/3/retour` | 405 : la route n'existe qu'en POST | Oui |
| `POST /prets/3/retour` (prêt déjà rendu) | 404 « Prêt introuvable ou déjà rendu » (testé sur le prêt n° 1, déjà rendu ; sur le prêt n° 3 en cours : 302 vers la fiche) | Oui |
| `GET /index.php` | 404 : le chemin `/index.php` ne correspond à aucune route | Oui |

---

## 4\. Expérience de la partie 5 : exposer la base

- **Capture** : `captures/07-src-db-inaccessible.png` (`/src/db.php` : page « Erreur 404 »). Pas de capture du téléchargement de `/pret.sqlite` : le navigateur télécharge le fichier au lieu de l'afficher.
- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : `http://localhost:8000/pret.sqlite` (avec `DB_FILE` pointant vers `public/pret.sqlite`) : **200**, le fichier de 20 480 octets se télécharge. Il commence par « SQLite format 3 » et on y lit les noms (Rakoto, Rasoa, Hery) et l'e-mail rakoto@example.com.
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : **404** pour les trois. `src/` et `templates/` ne sont pas dans la racine du serveur ; `/data/pret.sqlite` n'est pas servi non plus.
- **Explication du risque** : un fichier placé dans `public/` est servi tel quel par le serveur, sans passer par PHP : n'importe qui peut télécharger la base entière (données personnelles) avec une simple URL. Le même risque existe pour un fichier de configuration contenant des mots de passe.
- **Règle d'architecture retenue** : seul `public/` est exposé ; la base, la configuration, les mots de passe et le code restent en dehors de la racine publique.

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : parties 2 et 3 (routeur et migration), niveaux 1 et 2.
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes : j'ai écrit la table des routes et lu le principe du routeur ; le routeur était clair mais je n'avais pas de plan pour découper les actions et les gabarits.
- **Prompt envoyé** : approche en plusieurs petites questions, une par difficulté, sans demander les fichiers complets : (1) « Dans `repartir()`, que fait `$action(...array_map('intval', $trouve))` ? Explique l'opérateur `...` avec un exemple. » (2) « Voici ma table de routes et mon routeur : relis-les et dis-moi s'il manque un cas (404, 405). » (3) « Comment `vue()` peut-elle exécuter un gabarit et l'insérer dans `layout.php` avec `ob_start` ? Explique le principe sans écrire la fonction à ma place. » (4) « Voici mon `actions.php` : quels défauts vois-tu ? »
- **Réponse retenue (résumé)** : explication de `...`, de `ob_start` / `ob_get_clean` et de `extract` ; remarque sur le besoin de l'en-tête `Allow` pour la 405 ; rappel de séparer les actions (SQL, logique) des gabarits (affichage).
- **Réponse rejetée ou modifiée, avec la raison** : j'ai refusé de coller du code que je ne pouvais pas expliquer ligne par ligne, et gardé uniquement ce qui correspondait au cahier des charges (6 routes, pas de fonctions en plus).
- **Vérification effectuée (documentation, test, relecture du code)** : documentation PHP (`preg_match`, `ob_start`, `extract`) ; tests `curl` de chaque route et du formulaire ; recherche dans `templates/` de `connecter`, `$_GET`, `$_POST` et `.php` (aucun résultat).
- **Apprentissage (une phrase, avec vos mots)** : le routeur choisit le code à exécuter selon la méthode et le chemin, et les gabarits ne font qu'afficher.

### Échange n° 2

- **Partie / niveau** : partie 5, niveau 2.
- **Essai seul avant le prompt (durée, résultat)** : 10 minutes : j'avais compris l'expérience mais pas l'effet exact de `-t public` sur les fichiers existants.
- **Prompt envoyé** : « Quand le serveur est lancé avec `php -S localhost:8000 -t public`, comment décide-t-il entre servir un fichier existant et exécuter `index.php` ? Pourquoi `/pret.sqlite` serait-il téléchargeable si la base est dans `public/` ? Je ferai l'expérience moi-même : aide-moi seulement à interpréter les codes obtenus (200, 404). »
- **Réponse retenue (résumé)** : un fichier existant dans la racine est servi tel quel sans passer par le routeur ; ce qui est hors de la racine n'est pas atteignable ; d'où la règle de ne mettre dans `public/` que le point d'entrée et les fichiers statiques.
- **Réponse rejetée ou modifiée, avec la raison** : aucune ; l'expérience (déplacement de la base, tests des adresses, retour à l'état normal) a été faite moi-même pour observer les codes.
- **Vérification effectuée (documentation, test, relecture du code)** : `curl` sur `/pret.sqlite`, `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite`, lecture du fichier téléchargé, vérification que `DB_FILE` et la base sont revenus dans `data/`.
- **Apprentissage (une phrase, avec vos mots)** : un fichier dans `public/` est servi sans contrôle, donc la base ne doit jamais y être.


---

## 6\. Erreurs et corrections

Aucun message d'erreur PHP n'est apparu pendant la séance. Les comportements suivants ne sont pas des bugs mais m'ont surpris :

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Page « Erreur 405 – Méthode non autorisée pour cette adresse » en ouvrant `/prets/3/retour` dans le navigateur | La route n'existe qu'en POST ; la barre d'adresse envoie un GET | Aucune : comportement voulu, le retour se fait par le bouton de la fiche | Tester les routes POST avec un formulaire ou `curl -X POST` |
| Page « Erreur 404 – Page introuvable » sur `/index.php` | Aucune route ne correspond à ce chemin | Aucune : le point d'entrée n'est pas une page de l'application | Utiliser les adresses de `routes.php` |
| Pages sans mise en forme | Le CSS doit être dans `public/` pour être servi (`/css/style.css`) | `style.css` placé dans `public/css/` | Tout fichier statique va dans `public/` |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B (message de confirmation).
- **Démarche suivie** : `session_start()` au début de `public/index.php` ; `flash($message)` range le message dans `$_SESSION['flash']` ; `flash_lire()` le lit et le supprime ; les actions `action_enregistrer` et `action_retour` appellent `flash()` avant la redirection ; `layout.php` affiche le message dans une alerte verte, échappé avec `e()`.
- **Résultat** (capture `captures/06-message-confirmation.png`) : après un prêt valide, la fiche de l'équipement affiche « Prêt enregistré. » ; au rechargement le message a disparu ; même comportement avec « Retour enregistré. » ; un formulaire invalide n'affiche aucun message vert.
- **Limites constatées** : un seul message à la fois (un second remplace le premier) ; pas de type de message (succès, erreur) ; la session dépend d'un cookie.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

Le serveur envoie toutes les requêtes à un seul fichier (`public/index.php`) qui choisit le code à exécuter. Il résout la répétition : chaque page de la séance 2 recopiait la connexion, l'en-tête et les contrôles, et était accessible directement.

**2\. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

Parce que tout fichier de la racine est téléchargeable. Le code, la configuration et la base doivent rester en dehors pour ne pas être lus.

**3\. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

Elle contient l'adresse demandée avec les paramètres (`/equipements/3?q=cam`). On isole le chemin avec `parse_url(..., PHP_URL_PATH)`, puis `rtrim` de la barre finale.

**4\. Quelle différence entre une erreur 404 et une erreur 405 ?**

404 : l'adresse n'existe pas. 405 : l'adresse existe mais la méthode (GET, POST) n'est pas permise pour elle.

**5\. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

`ob_start()` met en mémoire tout ce que le gabarit affiche ; `ob_get_clean()` récupère ce texte dans une variable (`$contenu`) et vide le tampon. On peut ensuite l'insérer dans `layout.php`.

**6\. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

- Les actions et les helpers sont des fonctions globales : risque de conflit de noms, difficile à tester.
- Le SQL, la validation et l'appel à la vue sont mélangés dans les actions.

---

## 9\. Bilan

- **Une notion maintenant claire** : le routage : la méthode et le chemin choisissent l'action, avec 404 et 405 distincts.
- **Une notion encore floue** : les tampons de sortie (`ob_start`) dans le cas où une erreur survient pendant le gabarit.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune à ce stade ; la plus délicate est `$action(...array_map('intval', $trouve));` dans `src/router.php`.
- **Part du travail assistée par l'IA** (estimation en %) : environ 50 %
- **Trois limites de mon code actuel (pour la séance 4\)** : 1\. Actions et helpers sont des fonctions globales, sans structure par objet. 2\. Le SQL est écrit directement dans les actions, mélangé à la logique. 3\. La validation du formulaire est dans l'action, mélangée à l'affichage et à l'enregistrement.
- **Question à poser en début de séance 4** : comment regrouper les accès à la base dans des classes sans alourdir le projet ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Lire une requête HTTP (méthode, chemin) | [ ] | [ ] | [x] | [ ] |
| Écrire une expression régulière simple | [ ] | [ ] | [x] | [ ] |
| Organiser du code en plusieurs fichiers | [ ] | [ ] | [ ] | [x] |
| Utiliser les fonctions de mise en tampon (`ob_start`) | [ ] | [x] | [ ] | [ ] |
| Notions de sécurité d'un serveur web | [ ] | [ ] | [x] | [ ] |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application  
- [x] Aucun fichier PHP hors de `public/index.php` n'est accessible directement  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-03/` du dépôt public  
- [x] Captures dans `journal/seance-03/captures/`  
- [x] Sources placées dans `seance-03/`, commits poussés  
- [x] Tag `seance-03` créé et poussé

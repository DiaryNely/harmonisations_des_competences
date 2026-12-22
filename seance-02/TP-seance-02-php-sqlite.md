# Séance 2 : PHP à l'ancienne et SQLite

**Cours** : Harmonisation des compétences, Master 1 · **Durée** : 1 h 30 (cœur) \+ 1 h (extension) · **Fil rouge** : application de prêt de matériel

**Prérequis** : PHP 8.2 ou plus installé et vérifié (`php -v`, extension `pdo_sqlite`), voir `preparation-seance-02-installer-php.md`. Les pages de la séance 1 sont terminées.

---

## 1\. Objectifs

À la fin de la séance, vous savez :

- créer une base SQLite et la peupler avec un script SQL ;  
- lire et écrire des données avec PDO, en utilisant des requêtes préparées ;  
- afficher des données dans une page PHP en les échappant ;  
- recevoir un formulaire en POST, le valider et enregistrer son contenu ;  
- expliquer la différence entre GET et POST, et le rôle de la redirection après un POST ;  
- repérer deux failles classiques (injection SQL, XSS) et les corriger.

**Livrables** : une application dynamique dans `seance-02/` (pages PHP, schéma SQL, script d'initialisation), le journal `journal-seance-02.md` rempli, et le tag `seance-02`.

---

## 2\. Règles de travail

Dépôt, dossiers, journal et IA fonctionnent comme à la séance 1 :

| Dossier | Contenu |
| :---- | :---- |
| `journal/seance-02/` | Journal Markdown de la séance et captures d'écran |
| `seance-02/` | Sources du projet pour la séance |

### IA : autorisée, encadrée, journalisée

Règle d'or : **10 minutes d'essai seul avant le premier prompt.**

| Niveau | Usage autorisé | Usage interdit |
| :---- | :---- | :---- |
| 1 (guidé) | Expliquer une fonction PHP, une instruction SQL, un message d'erreur | Demander le fichier complet |
| 2 (semi-guidé) | Relire votre code, expliquer la documentation | Générer la page entière |
| 3 (défi) | Comparer des approches, générer un brouillon | Coller sans lire ni justifier |

Chaque échange est noté dans le **journal IA**. Un code que vous ne pouvez pas expliquer ligne par ligne ne compte pas comme acquis.

---

## 3\. Mise en place (10 min)

Depuis la racine de votre dépôt `m1-pret-materiel` :

1. Copiez le dossier `seance-01/` en `seance-02/`. Le dossier `seance-01/` ne change plus.  
2. Dans `seance-02/`, renommez chaque page `.html` en `.php` et ajoutez les dossiers suivants :

```
seance-02/
├── .gitignore
├── data/
├── inc/
│   └── db.php
├── schema.sql
├── init.php
├── index.php
├── liste.php
├── detail.php
├── formulaire.php
└── retour.php           (défi A uniquement)
```

3. Dans `.gitignore`, ajoutez une ligne pour ne pas versionner les fichiers de base de données :

```
data/*.sqlite
```

4. Copiez le journal dans `journal/seance-02/journal-seance-02.md` et renseignez votre **numéro ETU**.  
5. Dans un terminal, placez-vous dans `seance-02/` et démarrez le serveur intégré quand le code est prêt :

```sh
php -S localhost:8000
```

Les liens des pages deviennent `liste.php`, `detail.php`, etc. Pensez à corriger la navigation.

---

# CŒUR DE SÉANCE (1 h 30\)

## Partie 1 · Niveau 1, guidé : la base de données (20 min)

### Rappel

SQLite stocke toute la base dans un seul fichier. PDO est l'interface de PHP pour parler à une base : on crée une connexion, on envoie des requêtes SQL, on récupère des tableaux. Le même code PDO fonctionnera avec PostgreSQL en séance 7 : seule la ligne de connexion change.

### 1.1 Le schéma : `schema.sql`

Complétez les trous `___`.

```sql
PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS prets;
DROP TABLE IF EXISTS equipements;

CREATE TABLE equipements (
    id          INTEGER ___ KEY AUTOINCREMENT,
    reference   TEXT NOT NULL ___,
    designation TEXT ___ NULL,
    etat        TEXT NOT NULL DEFAULT '___'
                CHECK (etat IN ('Disponible', 'Prêté', 'En panne'))
);

CREATE TABLE prets (
    id                    INTEGER PRIMARY KEY AUTOINCREMENT,
    equipement_id         INTEGER NOT NULL ___ equipements(id),
    emprunteur            TEXT NOT NULL,
    email                 TEXT NOT NULL,
    date_sortie           TEXT NOT NULL,
    date_retour_prevue    TEXT NOT NULL,
    date_retour_effective TEXT,
    remarques             TEXT
);

INSERT INTO equipements (reference, designation, etat) VALUES
    ('VP-001', 'Vidéoprojecteur',     'Disponible'),
    ('PC-014', 'Ordinateur portable', 'Prêté'),
    ('RP-003', 'Raspberry Pi 4',      'Disponible'),
    ('CA-007', 'Caméra',              'En panne');

INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES
    (1, 'Rakoto', 'rakoto@example.com', '2026-11-12', '2026-11-14', '2026-11-14', NULL),
    (1, 'Rasoa',  'rasoa@example.com',  '2026-11-03', '2026-11-05', '2026-11-05', 'Câble HDMI fourni'),
    (2, 'Hery',   'hery@example.com',   '2026-12-01', '2026-12-20', NULL,         NULL);
```

### 1.2 La connexion : `inc/db.php`

```php
<?php
const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
    $pdo = new PDO('___:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::___);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::___);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}
```

### 1.3 Le script d'initialisation : `init.php`

```php
<?php
require __DIR__ . '/inc/db.php';

if (!is_dir(dirname(DB_FILE))) {
    mkdir(dirname(DB_FILE), 0777, true);
}

$pdo = connecter();
$pdo->___(file_get_contents(__DIR__ . '/schema.sql'));

$nb = $pdo->query('SELECT COUNT(*) FROM equipements')->___();
echo "Base créée : $nb équipements\n";
```

### À faire

1. Compléter les trous des trois fichiers.  
2. Exécuter `php init.php` : le message doit annoncer 4 équipements.  
3. Vérifier que `data/pret.sqlite` existe et qu'il n'apparaît pas dans `git status`.  
4. Relancer `php init.php` une seconde fois : que se passe-t-il, et pourquoi ?

**Questions pour le journal** : quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?

---

## Partie 2 · Niveau 1, guidé : la page liste (15 min)

### Rappel

Un fichier `.php` mélange du HTML et des blocs `<?php ... ?>`. Le serveur exécute le PHP et envoie au navigateur le HTML obtenu. Tout texte venant de la base ou d'un utilisateur s'affiche **échappé**.

### À faire

Dans `liste.php`, conservez le HTML de la séance 1 et remplacez le tableau statique par un tableau alimenté par la base. Complétez les trous :

```php
<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->___('SELECT * FROM equipements ORDER BY reference')->___();
?>
<!-- ... en-tête et navigation de la séance 1 ... -->

<tbody>
  <?php foreach ($equipements as $eq): ?>
    <tr>
      <td><?= ___($eq['reference']) ?></td>
      <td><?= ___($eq['designation']) ?></td>
      <td><?= e($eq['___']) ?></td>
      <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
    </tr>
  <?php endforeach; ?>
</tbody>
```

Ajoutez ensuite : la pastille de couleur selon l'état (comme en séance 1), et un message « Aucun équipement » si la liste est vide.

**Questions pour le journal** : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?

---

## Partie 3 · Niveau 2, semi-guidé : le formulaire de prêt (45 min)

Aucun code fourni, seulement un cahier des charges.

### Rappel

| Méthode | Usage | Données |
| :---- | :---- | :---- |
| GET | Lire, rechercher | Dans l'URL, visibles, rechargeables |
| POST | Créer, modifier, supprimer | Dans le corps de la requête |

En PHP, `$_GET` et `$_POST` sont des tableaux remplis par le serveur. La clé d'une valeur est l'attribut `name` du champ.

### Cahier des charges de `formulaire.php`

| \# | Exigence |
| :---- | :---- |
| 1 | La même page affiche le formulaire (requête GET) et traite l'envoi (requête POST) |
| 2 | La liste déroulante des équipements est lue dans la base et ne propose que les équipements disponibles |
| 3 | Si l'adresse est `formulaire.php?equipement=3`, l'équipement 3 est présélectionné |
| 4 | Validation côté serveur : nom obligatoire, e-mail valide, deux dates obligatoires, retour prévu non antérieur à la sortie, équipement réellement disponible |
| 5 | En cas d'erreur : message d'alerte listant toutes les erreurs, et les valeurs saisies sont conservées dans le formulaire |
| 6 | Si tout est valide : enregistrement du prêt **et** passage de l'équipement à l'état « Prêté », en une seule transaction |
| 7 | Requêtes SQL préparées pour toute valeur venant du formulaire |
| 8 | Tout affichage de valeur saisie est échappé |
| 9 | Après un enregistrement réussi, redirection vers `liste.php` (elle pointera vers `detail.php` en partie 4\) |

**Tests à effectuer et à noter dans le journal**

1. Envoyer le formulaire vide, puis avec un e-mail invalide, puis avec un retour antérieur à la sortie.  
2. Enregistrer un prêt valide et vérifier le changement d'état dans la liste.  
3. Après l'enregistrement, actualiser la page (F5) : que se passe-t-il ? Le comportement serait-il le même sans la redirection ?  
4. Tenter d'emprunter un équipement déjà prêté en modifiant la valeur du champ dans les outils de développement du navigateur.

**Point d'étape** : complétez les sections 1 à 3 du journal avant de poursuivre.

---

# EXTENSION (1 h)

## Partie 4 · Niveau 2, semi-guidé : la page détail (15 min)

### Cahier des charges de `detail.php`

| \# | Exigence |
| :---- | :---- |
| 1 | Reçoit l'identifiant de l'équipement dans l'URL (`detail.php?id=1`) |
| 2 | Affiche la référence, la désignation et l'état de l'équipement, puis l'historique de ses prêts (plus récent en premier), en indiquant la date de retour effective lorsqu'elle existe |
| 3 | Un identifiant invalide ou inexistant affiche un message d'erreur et renvoie le code HTTP 404 |
| 4 | Le bouton « Emprunter » n'apparaît que si l'équipement est disponible, et mène au formulaire avec l'équipement présélectionné |
| 5 | Requête préparée, affichage échappé |

Modifiez ensuite la redirection de `formulaire.php` pour qu'elle mène à la page de l'équipement concerné.

---

## Partie 5 · Niveau 2, semi-guidé : factoriser avec `include` (15 min)

Comptez les lignes identiques entre vos pages : en-tête, navigation, pied de page. Notez ce nombre dans le journal.

### Cahier des charges

| \# | Exigence |
| :---- | :---- |
| 1 | Créer `inc/header.php` et `inc/footer.php` contenant la partie commune du HTML |
| 2 | Le titre de la page et le lien actif de la navigation varient selon la page, sans dupliquer le fichier |
| 3 | Toutes les pages utilisent ces deux fichiers |

**Questions pour le journal** : quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans cette façon de partager des variables entre les fichiers ?

---

## Partie 6 · Niveau 2, semi-guidé : deux failles à reproduire (20 min)

**Ces essais se font uniquement sur votre propre application, en local.** Chaque expérience se termine par la correction.

### Expérience A : injection SQL

1. Ajoutez à `liste.php` un champ de recherche sur la désignation, envoyé en GET (`liste.php?q=...`).  
2. Dans un premier temps, construisez la requête SQL en **concaténant** directement la valeur de `q` dans la chaîne.  
3. Recherchez une désignation normale : tout fonctionne. Recherchez ensuite `' OR '1'='1`.  
4. Notez dans le journal la requête obtenue, le résultat affiché et l'explication.  
5. Corrigez avec une requête préparée et refaites la même recherche.

### Expérience B : faille XSS

1. Retirez temporairement l'échappement de l'affichage du nom de l'emprunteur dans `detail.php`.  
2. Enregistrez un prêt dont le nom est `<script>alert('XSS')</script>`.  
3. Ouvrez la page de l'équipement. Décrivez le comportement observé et expliquez-le.  
4. Remettez l'échappement et rechargez la page.

**Questions pour le journal** : dans quels cas une requête préparée suffit-elle, et dans quels cas l'échappement HTML reste-t-il nécessaire ? Les deux protections sont-elles interchangeables ?

---

## Partie 7 · Niveau 3, défis (20 min, un au choix)

| Défi | Consigne |
| :---- | :---- |
| A. Retour de prêt | Ajouter, dans l'historique, un bouton « Enregistrer le retour » pour les prêts en cours. L'action passe par `retour.php`, n'accepte que POST, renseigne la date de retour effective et remet l'équipement à l'état « Disponible » dans une transaction |
| B. Recherche complète | Étendre la recherche de la liste : désignation et état, combinables, requête préparée |
| C. Tri et pagination | Trier les colonnes de la liste via l'URL (choix limité aux colonnes autorisées) et paginer par 10 lignes |
| D. Tableau de bord | Sur `index.php`, afficher le nombre d'équipements par état à l'aide d'une seule requête de regroupement |

IA autorisée pour brouillonner, à condition de justifier chaque choix dans le journal.

---

## 4\. Auto-évaluation (5 min, sans IA)

Répondez par écrit dans le journal, de mémoire :

1. Quelle différence entre GET et POST ? Citez un usage de chacun dans votre application.  
2. Pourquoi utiliser une requête préparée plutôt qu'une concaténation ?  
3. Quel est le rôle de `htmlspecialchars` ? Quelle faille évite-t-il ?  
4. Pourquoi rediriger après un POST réussi ?  
5. Quelle différence entre `include` et `require` ?  
6. Citez deux défauts de l'organisation actuelle du code (une page, un fichier).

---

## 5\. Critères de validation

- [ ] `php init.php` recrée la base sans erreur  
- [ ] Le fichier `.sqlite` n'est pas versionné  
- [ ] Les pages liste, détail et formulaire fonctionnent  
- [ ] Toute valeur venant de l'utilisateur passe par une requête préparée  
- [ ] Tout affichage de texte saisi ou lu en base est échappé  
- [ ] Un prêt valide enregistre le prêt et change l'état de l'équipement  
- [ ] Les erreurs de validation s'affichent et conservent la saisie  
- [ ] En-tête et pied de page factorisés dans `inc/`  
- [ ] Les deux expériences sont décrites dans le journal, avec leur correction  
- [ ] Journal rempli : étapes, journal IA, erreurs, expériences, auto-évaluation  
- [ ] Journal poussé dans `journal/seance-02/` du dépôt public, numéro ETU renseigné  
- [ ] Tag `seance-02` créé et poussé

---

## 5 bis. Rendu : le tag de séance

En fin de séance, une fois tous les commits poussés :

```sh
git tag -a seance-02 -m "Rendu séance 2"
git push origin seance-02
```

Vérifiez sur GitHub (page *Tags*) que `seance-02` apparaît.

---

## 6\. Avant la séance 3

- Rien à installer.  
- Dans le journal, notez **trois répétitions ou défauts** que vous voyez dans votre code actuel (SQL au milieu du HTML, logique répétée, liens, noms de fichiers...). La séance 3 commence par ces constats.
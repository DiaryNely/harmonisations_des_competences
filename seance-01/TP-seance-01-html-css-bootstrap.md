# Séance 1 : HTML, CSS et Bootstrap

**Cours** : Harmonisation des compétences, Master 1 · **Durée** : 1 h (cœur) + 1 h (extension) · **Fil rouge** : application de prêt de matériel

---

## 1. Objectifs

À la fin de la séance, vous savez :

- écrire une page HTML sémantique et valide ;
- construire un formulaire accessible (`label`, `type`, `required`) ;
- utiliser la grille et les composants Bootstrap sans copier-coller aveugle ;
- tester une page à trois largeurs d'écran ;
- expliquer chaque ligne de votre code, sans l'IA.

**Livrables** : trois pages statiques (`liste.html`, `formulaire.html`, `detail.html`), un fichier `css/style.css`, et le journal `journal-seance-01.md` rempli.

---

## 2. Règles de travail

### Dépôt unique, dossiers dédiés

Tout se trouve dans **un seul dépôt public** `m1-pret-materiel` (GitHub). Le journal est lu directement dans ce dépôt, il a donc un dossier réservé :

| Dossier | Contenu |
|---|---|
| `journal/seance-NN/` | Journal Markdown de la séance et captures d'écran |
| `seance-NN/` | Sources du projet pour la séance |

Transmettez le lien du dépôt public via le formulaire communiqué en cours. Le journal doit porter votre **numéro ETU**.

### IA : autorisée, encadrée, journalisée

Règle d'or : **10 minutes d'essai seul avant le premier prompt.**

| Niveau | Usage autorisé | Usage interdit |
|---|---|---|
| 1 (guidé) | Expliquer une balise, une erreur, un attribut | Demander la page complète |
| 2 (semi-guidé) | Relire votre code, proposer des pistes, expliquer la documentation | Générer le HTML complet |
| 3 (défi) | Comparer des variantes, générer un brouillon | Coller sans lire ni justifier |

Chaque échange avec une IA est noté dans le **journal IA** : prompt, réponse retenue ou rejetée, vérification, apprentissage. Un code que vous ne pouvez pas expliquer ligne par ligne ne compte pas comme acquis.

---

## 3. Mise en place (10 min)

```bash
mkdir m1-pret-materiel
cd m1-pret-materiel
git init
mkdir -p seance-01/css journal/seance-01/captures
```

Créez les fichiers vides, puis le dépôt public distant sur GitHub et le premier commit :

```
m1-pret-materiel/
├── journal/
│   └── seance-01/
│       ├── journal-seance-01.md
│       └── captures/
└── seance-01/
    ├── index.html
    ├── liste.html
    ├── formulaire.html
    ├── detail.html
    └── css/
        └── style.css
```

```bash
git add .
git commit -m "Séance 1 : structure initiale"
git push -u origin main
```

Copiez `journal-seance-01.md` dans `journal/seance-01/` et renseignez tout de suite votre **numéro ETU**. Le journal se remplit **pendant** le travail, pas après. Les séances suivantes suivent la même logique (`seance-02/`, `journal/seance-02/`, etc.).

Un exemple de journal, `journal-seance-01-exemple.md`, est fourni. Seule la première ligne de chaque rubrique y est remplie : il montre le format et le niveau de détail attendus. Le reste est à rédiger avec vos propres constats.

---

# CŒUR DE SÉANCE (1 h)

## Partie 1 · Niveau 1, guidé : la page liste (20 min)

La page `liste.html` affiche les équipements prêtables. Complétez les trous `___` du fichier ci-dessous.

```html
<!DOCTYPE html>
<html lang="___">
<head>
  <meta charset="___">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
</head>
<body>
  <___>
    <h1>Prêt de matériel</h1>
    <___>
      <a href="index.html">Accueil</a>
      <a href="liste.html">Équipements</a>
      <a href="formulaire.html">Nouveau prêt</a>
    </___>
  </___>

  <___>
    <h2>Équipements</h2>
    <table>
      <thead>
        <tr>
          <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td><td>Vidéoprojecteur</td><td>Disponible</td>
          <td><a href="___">Voir</a></td>
        </tr>
        <!-- à ajouter : 3 autres équipements -->
      </tbody>
    </table>
  </___>

  <___>
    <p>© 2026 ITUniversity</p>
  </___>
</body>
</html>
```

**À faire**

1. Remplir les trous.
2. Ajouter trois équipements : un état « Prêté », un état « En panne ».
3. Ouvrir la page dans le navigateur.
4. Passer la page au validateur HTML (validator.w3.org, onglet « Validate by file upload »).

**Questions pour le journal** : à quoi sert la balise `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?

---

## Partie 2 · Niveau 1, guidé : le formulaire de prêt (15 min)

Dans `formulaire.html`, reprenez le même squelette (en-tête, navigation, pied de page) et placez ce formulaire dans `<main>`. Complétez les attributs manquants.

```html
<h2>Nouveau prêt</h2>
<form action="#" method="post">

  <label for="emprunteur">Nom de l'emprunteur</label>
  <input type="text" id="emprunteur" name="___" required>

  <label for="email">E-mail</label>
  <input type="___" id="email" name="email" required>

  <label for="equipement">Équipement</label>
  <select id="equipement" name="equipement">
    <option value="VP-001">Vidéoprojecteur</option>
    <!-- compléter avec vos équipements -->
  </select>

  <label for="date_sortie">Date de sortie</label>
  <input type="___" id="date_sortie" name="date_sortie" required>

  <label for="date_retour">Retour prévu</label>
  <input type="date" id="date_retour" name="date_retour" required>

  <label for="remarques">Remarques</label>
  <textarea id="remarques" name="remarques" rows="3"></textarea>

  <button type="___">Enregistrer le prêt</button>
</form>
```

**À faire** : compléter, tester la validation native (champ vide, e-mail incorrect), cliquer sur un `label` et observer le focus.

**Questions pour le journal** : quelle différence entre `id` et `name` ? Laquelle servira à PHP en séance 2 ?

---

## Partie 3 · Niveau 2, semi-guidé : habiller avec Bootstrap (30 min)

Aucun code fourni, seulement un cahier des charges. Appuyez-vous sur la documentation officielle de Bootstrap 5.3 (getbootstrap.com).

Ajoutez dans le `<head>`, avant votre propre CSS :

```html
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
```

Et avant `</body>` :

```html
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
```

**Cahier des charges**

| # | Élément | Résultat attendu |
|---|---|---|
| 1 | Navigation | Barre responsive avec marque, 2 liens, bouton de repli sur mobile, lien de la page courante visible |
| 2 | Mise en page | Contenu centré dans un conteneur, marges verticales cohérentes |
| 3 | Tableau | Lignes rayées, survol, état affiché en pastille de couleur (vert, orange, rouge) |
| 4 | Actions | Bouton « Voir » petit, contour bleu |
| 5 | Formulaire | Champs pleine largeur avec le style Bootstrap, les deux dates côte à côte dès la largeur `md` |
| 6 | Bouton principal | Bouton plein « Enregistrer le prêt » |
| 7 | Pied de page | Texte discret, centré, séparé du contenu |

**Règle** : pas de CSS personnalisé dans cette partie. Si vous écrivez une règle dans `style.css`, notez dans le journal pourquoi Bootstrap ne suffisait pas.

**Point d'étape** : complétez les sections 1 à 3 du journal avant de poursuivre.

---

# EXTENSION (1 h)

## Partie 4 · Niveau 2, semi-guidé : tester le responsive (15 min)

1. Ouvrez les outils de développement (F12), mode appareil mobile.
2. Capturez chaque page à **360 px**, **768 px** et **1280 px** ; rangez les images dans `journal/seance-01/captures/`.
3. Corrigez un débordement éventuel du tableau sur mobile.

**Questions pour le journal** : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?

---

## Partie 5 · Niveau 2, semi-guidé : la page détail (20 min)

Construisez `detail.html` à partir de cette maquette. Aucun code fourni.

```
┌─────────────────────────────────────────────┐
│ Navigation                                  │
├─────────────────────────────────────────────┤
│ ← Retour à la liste                         │
│ ┌─────────────────────────────────────────┐ │
│ │ VP-001 · Vidéoprojecteur   [Disponible] │ │
│ │ Salle B12 · acheté en 2023              │ │
│ │ [Emprunter]                             │ │
│ └─────────────────────────────────────────┘ │
│ Historique des prêts                        │
│  • Rakoto · 12/11 → 14/11                   │
│  • Rasoa  · 03/11 → 05/11                   │
└─────────────────────────────────────────────┘
```

Le bouton « Emprunter » mène au formulaire. Le lien « Voir » de la liste mène à cette page.

---

## Partie 6 · Niveau 3, défis (25 min, un au choix)

| Défi | Consigne |
|---|---|
| A. Thème sombre | Activer `data-bs-theme="dark"` avec un bouton de bascule en JavaScript (une dizaine de lignes) |
| B. Charte ITU | Redéfinir la couleur primaire de Bootstrap dans `style.css` (bleu `222E76`, vert `76B729`) via les variables CSS |
| C. Tailwind en parallèle | Reproduire la page liste avec Tailwind (version navigateur par CDN, voir la documentation officielle) et comparer dans le journal : nombre de classes, lisibilité, poids |
| D. Accessibilité | Lancer l'audit Lighthouse, corriger deux problèmes signalés, noter le score avant et après |

IA autorisée pour brouillonner, à condition de justifier chaque choix dans le journal.

---

## 4. Auto-évaluation (5 min, sans IA)

Répondez par écrit dans le journal, de mémoire :

1. Citez quatre balises sémantiques de structure de page et leur rôle.
2. Pourquoi associer un `label` à un champ avec `for` et `id` ?
3. Que produit `class="col-md-6"` sur un écran de 500 px ? Et de 900 px ?
4. Quelle différence entre `container` et `container-fluid` ?
5. Si `style.css` et Bootstrap définissent la même propriété, laquelle l'emporte ? Pourquoi ?
6. Quel est l'intérêt d'un framework CSS, et quel est son coût ?

---

## 5. Critères de validation

- [ ] Les pages passent le validateur HTML sans erreur
- [ ] Les trois pages partagent la même navigation et le même pied de page
- [ ] Chaque champ de formulaire a un `label` associé
- [ ] Le rendu est correct à 360, 768 et 1280 px
- [ ] Aucune classe Bootstrap utilisée sans pouvoir l'expliquer
- [ ] Journal rempli : étapes, journal IA, erreurs, auto-évaluation
- [ ] Commits réguliers dans le dépôt public (au moins un par partie)
- [ ] Journal poussé dans `journal/seance-01/` du dépôt public, numéro ETU renseigné
- [ ] Tag `seance-01` créé et poussé (voir la section 5 bis)

---

## 5 bis. Rendu : le tag de séance

En fin de séance, une fois tous les commits poussés, créez un tag annoté qui fige l'état du dépôt :

```bash
git tag -a seance-01 -m "Rendu séance 1"
git push origin seance-01
```

Vérifiez sur GitHub (menu des branches et tags, ou page *Tags*) que `seance-01` apparaît. Un tag créé mais non poussé n'est visible que sur votre ordinateur. Chaque séance suivante a son tag (`seance-02`, etc.).

---

## 6. Avant la séance 2

- Installer PHP et le vérifier en terminal en suivant `preparation-seance-02-installer-php.md` (20 à 30 min, obligatoire).
- Déposer le compte rendu `journal/seance-01/preparation-php.md` dans le dépôt public, avec le numéro ETU.
- Relire l'écart entre `id` et `name`, et la méthode `post` des formulaires : ils servent dès le début de la séance 2.

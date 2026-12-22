# Journal de la séance 1 : HTML, CSS et Bootstrap

|  |  |
| :---- | :---- |
| **Numéro ETU** |ETU003123  |
| **Nom et prénom** |NELY Hasiniaina Diary  |
| **Date** |22/12/2026  |
| **Durée réelle** |30 min  |
| **Dépôt public** |https://github.com/DiaryNely/harmonisations_des_competences  |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** |  |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | [ ] | [ ] | [x] | [ ] |
| Formulaire HTML | [ ] | [x] | [ ] | [ ] |
| CSS (sélecteurs, boîte, priorité) | [ ] | [ ] | [x] | [ ] |
| Grille Bootstrap | [ ] | [x] | [ ] | [ ] |
| Tests responsive | [ ] | [x] | [ ] | [ ] |

---

## 2\. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Création de `seance-01/liste.html` : structure sémantique (`header`, `nav`, `main`) et tableau des prêts (N°, matériel, prêteur, retour prévu, détails) avec `thead`/`tbody` ; bouton « Nouveau » vers le formulaire (sujet : prêt de matériel de laboratoire, prêts et prêteurs) |  |  |
|  | 2 | Création de `seance-01/formulaire.html` : deux `select` (matériel, prêteur) et un champ date (retour prévu), chaque `label` lié à son champ par `for`/`id`, chaque champ avec un `name` ; formulaire centré dans une colonne Bootstrap, encadré par un bloc blanc |  |  |
|  | 3 | Création de `seance-01/details.html` : fiche d'un prêt (matériel, prêteur, date du prêt, retour prévu) en liste de description `dl`, dans le même bloc blanc centré que le formulaire ; atteinte par le lien de la liste (retirée de la barre de navigation) |  |  |
|  | 4 | Ajout de Bootstrap 5.3 (CDN) : navbar repliable `navbar-expand-md`, grille `row`/`col-md-*`, `table-responsive`, `table-striped`, boutons, utilitaires `bg-white border rounded shadow-sm p-4` |  |  |
|  | 5 | Création de `seance-01/css/style.css` (fond gris clair de la page, couleur de la barre de navigation et de l'en-tête du tableau) chargé après Bootstrap |  |  |
|  | 6 | Tests responsive à 360, 768 et 1280 px |  |  |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` dit au navigateur mobile d'utiliser la largeur réelle de l'écran au lieu d'une page virtuelle d'environ 980 px réduite en miniature. Sans elle, le responsive et les media queries de Bootstrap ne fonctionnent pas correctement sur téléphone. `thead` et `tbody` séparent l'en-tête des données : meilleure sémantique et accessibilité (lecteurs d'écran), et on peut styler l'en-tête à part (ici fond coloré dans `style.css`).

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` identifie un élément de façon unique dans la page : il sert au CSS, au JavaScript et à l'association `label for`. `name` est la clé sous laquelle la valeur du champ est envoyée au serveur à la soumission. C'est `name` que PHP lira (`$_POST['preteur']`).

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : avec `navbar-expand-md`, la navigation reste étalée à partir de 768 px et se replie (bouton hamburger) en dessous de 768 px. La classe `navbar-expand-{sm|md|lg|xl}` commande ce seuil.

---

## 3\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : parties 1 à 5 (liste, formulaire, détails, CSS, Bootstrap).
- **Essai seul avant le prompt** (durée, résultat) : Réalisation initiale des trois pages statiques HTML avec CSS et Bootstrap.
- **Prompt envoyé** : « Améliore légèrement le style des trois pages HTML existantes (liste, formulaire et détails) en conservant leur structure, leur contenu et leur simplicité. »
- **Réponse retenue** (résumé) : Quelques améliorations visuelles ont été apportées à la présentation des pages, notamment au niveau des espacements, des couleurs, des bordures et de la mise en forme des blocs.
- **Réponse rejetée ou modifiée**, avec la raison : Les propositions trop chargées ont été écartées afin de conserver une interface simple, lisible et adaptée aux consignes de la séance.
- **Vérification effectuée** ( test dans le navigateur, validateur) : Vérification de l'affichage des trois pages dans le navigateur et du bon fonctionnement de la navigation.
- **Apprentissage** (une phrase, avec vos mots) : L'IA peut aider à améliorer progressivement l'apparence d'une interface sans nécessairement modifier sa structure ou son fonctionnement.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
| :--- | :--- | :--- | :--- |
| Formulaire et détails sans cadre visible malgré `container` | `container` ne dessine rien : il fixe seulement la largeur et les marges. | Ajout d'une colonne centrée et d'un bloc `bg-white border rounded shadow-sm p-4`, avec un fond gris sur le `body`. | Se rappeler que `container` n'a pas de fond ; utiliser `card` ou des utilitaires pour créer un cadre. |

---

## 5\. Défi de niveau 3 (si réalisé)

Non réalisé.

---

## 6\. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

- `<header>` : en-tête de la page.
- `<nav>` : zone de navigation.
- `<main>` : contenu principal.
- `<footer>` : pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

Pour associer le texte au champ correspondant, faciliter la sélection du champ et améliorer l'accessibilité.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

- À 500 px : la colonne occupe 100 % de la largeur.
- À 900 px : la colonne occupe 50 % de la largeur.

**4. Différence entre `container` et `container-fluid`**

- `container` : largeur maximale définie selon la taille de l'écran.
- `container-fluid` : occupe toujours 100 % de la largeur disponible.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

La règle qui a la priorité dépend de la spécificité CSS et de l'ordre de chargement. À spécificité égale, la dernière règle chargée l'emporte.

**6. Intérêt et coût d'un framework CSS**

- **Intérêt** : facilite la création d'interfaces, fait gagner du temps et assure une présentation cohérente.
- **Coût** : ajoute du poids au projet et peut limiter la personnalisation ou nécessiter un temps d'apprentissage.


---

## 7\. Bilan

- **Une notion maintenant claire** : La priorité des règles CSS entre Bootstrap et `style.css`.
- **Une notion encore floue** : Le comportement des colonnes Bootstrap selon la taille de l'écran.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  
- **Part du travail assistée par l'IA** (estimation en %) : environ 30 %
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Structure d'une page HTML | [ ] | [ ] | [x] | [ ] |
| Formulaire HTML | [ ] | [ ] | [x] | [ ] |
| CSS (sélecteurs, boîte, priorité) | [ ] | [ ] | [x] | [ ] |
| Grille Bootstrap | [ ] | [x] | [ ] | [ ] |
| Tests responsive | [ ] | [x] | [ ] | [ ] |

---

## 8\. Liste de contrôle avant rendu

- [x] Pages validées sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-01/` du dépôt public  
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`  
- [x] Sources placées dans `seance-01/`, commits poussés  
- [x] Tag `seance-01` créé et poussé
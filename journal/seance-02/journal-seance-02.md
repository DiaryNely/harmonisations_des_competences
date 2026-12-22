# Journal de la séance 2 : PHP à l'ancienne et SQLite

|  |  |
| :---- | :---- |
| **Numéro ETU** | ETU003123 |
| **Nom et prénom** | NELY Hasiniaina Diary |
| **Date** | 22/12/2026 |
| **Durée réelle** | 2 h 30 |
| **Dépôt public** | https://github.com/DiaryNely/harmonisations_des_competences |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | Séance 01 : liste, détails, formulaire|
| **Système et version de PHP** | Windows 11 Pro, PHP 8.2.29 , extension `pdo_sqlite` |

---

## 1\. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | [ ] | [ ] | [x] | [ ] |
| Connexion et requêtes avec PDO | [ ] | [x] | [ ] | [ ] |
| Requêtes préparées | [ ] | [x] | [ ] | [ ] |
| Traitement d'un formulaire POST | [ ] | [x] | [ ] | [ ] |
| Échappement et failles XSS | [ ] | [x] | [ ] | [ ] |

---

## 2\. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
| :---- | :---- | :---- | :---- | :---- |
|  | 1 | Copie de `seance-01/` en `seance-02/`, ajout de `.gitignore` (`data/*.sqlite`), `schema.sql` (tables `equipements` et `prets`, clé étrangère, `CHECK` sur l'état, données de départ), `inc/db.php` (`connecter()` et `e()`) et `init.php` ; `php init.php` annonce « Base créée : 4 équipements » | Le TP parle de `detail.php`, mon fichier s'appelle `details.php` (nom hérité de la séance 1) | J'ai gardé `details.php` et mis tous les liens à ce nom |
|  | 2 | `liste.php` alimentée par `SELECT * FROM equipements ORDER BY reference`, valeurs échappées avec `e()`, pastille de couleur selon l'état, message « Aucun équipement » si la liste est vide, lien « Voir » avec `(int)` sur l'identifiant | | |
|  | 3 | `formulaire.php` : même page pour GET et POST, liste déroulante limitée aux équipements disponibles, présélection par `?equipement=3`, validation serveur (nom, e-mail, deux dates, ordre des dates, équipement disponible), erreurs listées avec saisie conservée, requêtes préparées, `INSERT` + `UPDATE` dans une transaction, redirection après succès | Le `COUNT(*)` de disponibilité renvoie `0` si l'identifiant est vide ou truqué | Le test `!$stmt->fetchColumn()` ajoute l'erreur « équipement non disponible » dans tous ces cas |
|  | 4 | `details.php?id=` : fiche de l'équipement, historique des prêts du plus récent au plus ancien, retour effectif ou « Pas encore rendu », 404 si l'identifiant est invalide, bouton « Emprunter » seulement si l'équipement est disponible ; la redirection du formulaire mène maintenant à la page de l'équipement | | |
|  | 5 | Factorisation dans `inc/header.php` et `inc/footer.php` ; `$titre` et `$page` définis avant le `require` pour le titre et le lien actif du menu ; `index.php` redirige vers `liste.php` | | |
|  | 6 | Expérience A (injection SQL) et expérience B (XSS) sur mon application locale, chacune suivie de sa correction (voir section 4) | | |
|  | 7 | Défi A : bouton « Enregistrer le retour » dans l'historique, action `retour.php` en POST uniquement, transaction (date de retour effective + équipement « Disponible ») | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : la 1re fois, le fichier `pret.sqlite` est créé avec les tables et les données. La 2e fois, `DROP TABLE IF EXISTS` supprime puis recrée les tables : même message, mais la base repart de zéro. `PDO::ERRMODE_EXCEPTION` fait lever une exception à chaque erreur SQL, donc l'erreur est visible. Le `.sqlite` n'est pas versionné car c'est un fichier généré qu'on recrée avec `php init.php`.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` est la forme courte de `<?php echo ... ?>`, le résultat est identique. `(int)` force un entier : l'identifiant dans l'URL ne peut contenir rien d'autre qu'un nombre.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : après l'enregistrement, la redirection charge la page de détails en GET ; F5 la recharge simplement. Sans redirection, F5 renverrait le formulaire (POST) et le prêt serait enregistré une deuxième fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : environ 35 lignes (en-tête, navigation, pied de page) étaient recopiées dans chaque page. `include` donne un simple avertissement si le fichier manque, `require` arrête le script avec une erreur fatale. Le partage de variables (`$titre`, `$page`) est fragile : elles doivent être définies avant l'inclusion, sinon elles sont absentes, et rien ne le vérifie.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : non. La requête préparée protège la base (injection SQL), l'échappement HTML protège l'affichage (XSS). Les deux sont nécessaires et non interchangeables.

---

## 3\. Tests du formulaire (partie 3\)

Capture : `captures/07-formulaire-erreurs.png` (erreurs affichées, saisie conservée).

Les tests ont été rejoués sur le serveur local (`php -S`) avec une base remise à l'état initial ensuite.

| Test | Résultat observé | Conforme au cahier des charges ? |
| :---- | :---- | :---- |
| Formulaire vide | Page réaffichée (200) avec quatre erreurs : nom obligatoire, e-mail non valide, dates obligatoires, équipement non disponible. Rien n'est enregistré | Oui |
| E-mail invalide | Seule l'erreur « L'adresse e-mail n'est pas valide » est affichée ; le nom saisi (« Jean ») reste dans le champ | Oui |
| Retour antérieur à la sortie | Erreur « Le retour prévu ne peut pas être antérieur à la sortie » | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Réponse 302 vers `details.php?id=1`, prêt ajouté à l'historique, l'équipement passe à « Prêté » dans la liste | Oui |
| Actualisation (F5) après enregistrement | Seule la page de détails est rechargée (requête GET), pas de nouvel envoi, pas de doublon | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Envoi de `equipement=2` (PC-014, « Prêté ») : erreur « L'équipement choisi n'est pas disponible », rien n'est enregistré. La validation est bien faite côté serveur | Oui |

---

## 4\. Expériences de sécurité (partie 6\)

### Expérience A : injection SQL

Captures : `captures/02-recherche-normale.png` (recherche `Cam`), `captures/03-injection-sql.png` (injection : 4 lignes), `captures/04-apres-correction.png` (après correction : aucun résultat).

- **Requête avec concaténation** (copiez la ligne de code) :
  `$sql = "SELECT * FROM equipements WHERE designation LIKE '%" . $q . "%' ORDER BY reference"; $equipements = $pdo->query($sql)->fetchAll();`
- **Recherche normale** (valeur saisie et résultat) : `Cam` donne `SELECT * FROM equipements WHERE designation LIKE '%Cam%' ORDER BY reference` ; une seule ligne s'affiche : CA-007 (Caméra).
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
  - Requête obtenue : `SELECT * FROM equipements WHERE designation LIKE '%' OR '1'='1%' ORDER BY reference`
  - Résultat : les 4 équipements s'affichent (CA-007, PC-014, RP-003, VP-001), alors que la recherche ne correspond à aucune désignation.
  - Explication : l'apostrophe saisie ferme la chaîne SQL, puis `OR '1'='1` ajoute une condition toujours vraie ; le `WHERE` laisse donc passer toutes les lignes. Le texte de l'utilisateur a été interprété comme du code SQL et a modifié la logique de la requête.
- **Correction appliquée** (copiez la ligne de code) :
  `$stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference'); $stmt->execute(['%' . $q . '%']);`
- **Résultat après correction** : la même recherche `' OR '1'='1` affiche « Aucun équipement ». La valeur est envoyée séparément du SQL et traitée comme du texte à chercher dans les désignations ; aucune ne la contient. La recherche `Cam` fonctionne toujours (CA-007).

### Expérience B : faille XSS

Captures : `captures/05-xss-sans-echappement.png` (nom vide, script exécuté ; le bandeau rouge remplace la boîte `alert` que la capture ne peut pas montrer), `captures/06-xss-avec-echappement.png` (texte affiché tel quel après correction).

- **Ligne de code sans échappement** : `<td><?= $p['emprunteur'] ?></td>` (`details.php`, historique des prêts).
- **Valeur enregistrée** : `<script>alert('XSS')</script>` saisi comme nom d'emprunteur, prêt enregistré sur l'équipement 1 (la requête préparée l'a stocké telle quelle).
- **Comportement observé dans la page** : le code HTML renvoyé contient `<td><script>alert('XSS')</script></td>` ; le navigateur exécute ce script, une boîte de dialogue « XSS » s'ouvre à chaque affichage de la page de l'équipement (à vérifier visuellement dans le navigateur ; le HTML a été contrôlé avec `curl`).
- **Explication** : sans échappement, le texte saisi est inséré tel quel dans le HTML et le navigateur ne peut pas distinguer les données de la structure de la page : `<script>` est lu comme une vraie balise et son contenu est exécuté. C'est une XSS stockée : le script est en base et touche tous les visiteurs de la page, qui pourraient se faire voler leur session ou être redirigés.
- **Correction appliquée et résultat** : `<td><?= e($p['emprunteur']) ?></td>`. Le HTML devient `&lt;script&gt;alert(&#039;XSS&#039;)&lt;/script&gt;` ; le nom s'affiche en texte brut, aucune boîte de dialogue ne s'ouvre. Les autres sorties ont aussi été échappées (`details.php`, `liste.php`, `formulaire.php`, titre dans `header.php`).

---

## 5\. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 6 (expériences A et B), niveau 2.
- **Essai seul avant le prompt** (durée, résultat) : lecture de la consigne et préparation du champ de recherche ; l'essai seul n'a pas dépassé 10 minutes.
- **Prompt envoyé** : « Ajoute à `liste.php` un champ de recherche sur la désignation en GET, d'abord avec concaténation puis avec une requête préparée, et teste `' OR '1'='1` ; refais l'expérience XSS sur le nom de l'emprunteur dans `details.php`. »
- **Réponse retenue** (résumé) : requête concaténée, puis requête préparée avec `LIKE ?` et `'%' . $q . '%'` ; résultats des tests (4 lignes avec l'injection, aucune après correction) ; `e()` appliqué à l'affichage.
- **Réponse rejetée ou modifiée**, avec la raison : j'ai retiré l'affichage de la requête SQL sous le formulaire, utile seulement pendant l'expérience et inutile (voire dangereux) en version finale.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : relecture du code, tests dans le navigateur avec `Cam` et `' OR '1'='1`, lecture du HTML obtenu.
- **Apprentissage** (une phrase, avec vos mots) : la requête préparée sépare les données du SQL, et l'échappement protège l'affichage : il faut les deux.

### Échange n° 2

- **Partie / niveau** : partie 7, défi A (retour de prêt), niveau 3.
- **Essai seul avant le prompt** : lecture de la consigne ; j'avais déjà un exemple de transaction dans `formulaire.php`.
- **Prompt envoyé** : « Ajouter dans l'historique un bouton "Enregistrer le retour" pour les prêts en cours ; l'action passe par `retour.php`, n'accepte que POST, renseigne la date de retour effective et remet l'équipement à "Disponible" dans une transaction. »
- **Réponse retenue** : formulaire POST avec champ caché `pret_id` dans l'historique, `retour.php` avec refus des requêtes autres que POST (405), `beginTransaction` / `commit` / `rollBack`, redirection vers la page de l'équipement.
- **Réponse rejetée ou modifiée** : je n'ai pas accepté la mise à jour sans vérification : on contrôle d'abord que le prêt existe et n'est pas déjà rendu (sinon 404), pour éviter qu'un double clic traite deux fois le même prêt.
- **Vérification effectuée** : GET sur `retour.php` (405), POST sur un prêt en cours (302, équipement « Disponible », date du jour), second POST sur le même prêt (404).
- **Apprentissage** : une action qui modifie des données passe par POST, et deux écritures liées doivent être dans une même transaction pour que la base reste cohérente.



---

## 6\. Erreurs et corrections

Aucun message d'erreur PHP ou SQL n'est apparu pendant la séance. Voici les défauts rencontrés et corrigés :

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
| :---- | :---- | :---- | :---- |
| Aucun message : la boîte `alert('XSS')` s'ouvre sur la page de l'équipement (`details.php`, ligne 65) | Sortie `<?= $p['emprunteur'] ?>` sans `e()` | `<?= e($p['emprunteur']) ?>` | Échapper systématiquement toute valeur affichée |
| Aucun message : `formulaire.php` affichait les erreurs, les champs et les options sans `e()` (lignes 56 à 107) | Oubli de l'exigence « tout affichage est échappé » | `e()` appliqué à tous les `<?= … ?>` ; `$titre` aussi dans `inc/header.php` | Relire chaque `<?=` à la fin ; envisager un test automatique |
| `Méthode non autorisée` (HTTP 405) en ouvrant `retour.php` dans la barre d'adresse | `retour.php` n'accepte que POST, le navigateur envoie un GET | Comportement voulu : passer par le bouton « Enregistrer le retour » | Toute action qui modifie des données se fait par POST |
| Page 404 sur `detail.php` | Mon fichier s'appelle `details.php` (le TP parle de `detail.php`) | Liens alignés sur `details.php` | Lire les noms de fichiers du TP et garder les mêmes noms |

---

## 7\. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A (retour de prêt).
- **Démarche suivie** : bouton dans la colonne « Action » de l'historique pour les prêts sans date de retour effective, formulaire POST avec champ caché `pret_id` ; `retour.php` refuse tout ce qui n'est pas POST (405), cherche le prêt non rendu, puis dans une transaction renseigne `date_retour_effective` (date du jour) et passe l'équipement à « Disponible », puis redirige vers sa fiche. En cas d'erreur : `rollBack()` et code 500.
- **Résultat** (captures `captures/01-liste.png` et `captures/08-historique-retour.png`) : GET refusé (405) ; POST sur le prêt n° 3 (Hery, PC-014) : redirection 302, équipement « Disponible », retour daté du jour ; second POST : 404 (« Prêt introuvable ou déjà rendu »).
- **Limites constatées** : pas de confirmation avant l'enregistrement ; pas de jeton CSRF (un site tiers pourrait faire envoyer le POST) ; le retour est daté du jour sans saisie possible.

---

## 8\. Auto-évaluation finale (sans IA, de mémoire)

**1\. Différence entre GET et POST, avec un usage de chacun dans l'application**

GET envoie les données dans l'URL (visibles, rechargeables) et sert à lire ou chercher : `liste.php?q=Cam` ou `details.php?id=1`. POST envoie les données dans le corps de la requête et sert à créer ou modifier : l'enregistrement d'un prêt dans `formulaire.php`, le retour dans `retour.php`.

**2\. Pourquoi une requête préparée plutôt qu'une concaténation ?**

La requête est analysée avant que les valeurs lui soient transmises : une valeur ne peut jamais changer la structure du SQL. Cela empêche l'injection SQL (`' OR '1'='1`) et gère aussi les apostrophes.

**3\. Rôle de `htmlspecialchars`, et faille évitée**

Il remplace `<`, `>`, `&`, `"` et `'` par des entités HTML : le navigateur affiche le texte au lieu de l'interpréter. Il évite la faille XSS (injection de script dans la page).

**4\. Pourquoi rediriger après un POST réussi ?**

Pour que F5 ne renvoie pas le formulaire (pas de doublon) : la page affichée est le résultat d'un GET.

**5\. Différence entre `include` et `require`**

Si le fichier est introuvable, `include` émet un avertissement et le script continue ; `require` arrête le script avec une erreur fatale. `require` pour ce qui est indispensable.

**6\. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

- La logique (SQL, validation) est mélangée au HTML dans le même fichier, ce qui rend le code difficile à relire et à tester.
- La logique est répétée d'une page à l'autre (connexion, vérification de l'identifiant, accès à la base) et chaque page doit penser à échapper et à préparer ses requêtes.

---

## 9\. Bilan

- **Une notion maintenant claire** : la différence entre requête préparée (protège la base) et échappement HTML (protège l'affichage).
- **Une notion encore floue** : la gestion des transactions en cas d'erreur (quand annuler, quoi faire des verrous SQLite).
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : aucune à ce stade ; la plus délicate est `$stmt->execute(['%' . $q . '%'])` dans `liste.php` (placement des `%` dans le paramètre de `LIKE`).
- **Part du travail assistée par l'IA** (estimation en %) : environ 40 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3\) : 1\. Du SQL au milieu du HTML dans chaque page. 2\. La connexion, la validation et la lecture de l'identifiant sont répétées d'une page à l'autre. 3\. L'échappement `e()` est à faire à la main à chaque affichage : un oubli suffit pour une faille (`formulaire.php` en est la preuve).
- **Question à poser en début de séance 3** : comment séparer le SQL des pages (couche d'accès aux données) sans framework ?

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
| :---- | :---- | :---- | :---- | :---- |
| Écrire du SQL (CREATE, INSERT, SELECT) | [ ] | [ ] | [x] | [ ] |
| Connexion et requêtes avec PDO | [ ] | [ ] | [x] | [ ] |
| Requêtes préparées | [ ] | [ ] | [x] | [ ] |
| Traitement d'un formulaire POST | [ ] | [ ] | [x] | [ ] |
| Échappement et failles XSS | [ ] | [ ] | [x] | [ ] |

---

## 10\. Liste de contrôle avant rendu

- [x] `php init.php` recrée la base sans erreur  
- [x] Numéro ETU renseigné en tête de journal  
- [x] Journal placé dans `journal/seance-02/` du dépôt public  
- [x] Captures dans `journal/seance-02/captures/`  
- [x] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés  
- [x] Tag `seance-02` créé et poussé

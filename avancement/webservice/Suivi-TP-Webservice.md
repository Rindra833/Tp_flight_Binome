# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004200 & ETU001944
**Classe / promotion** : 18 B
**Dépôt Git** : [Rindra833/Tp_flight_Binome](https://github.com/Rindra833/Tp_flight_Binome)

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | Fait | 10 | v0 (`88d9c9c`) |
| 1 | Isoler le modèle | Fait | 20 | c3fed51 |
| 2 | Première route API v1 | Fait | 15 | 57e692e |
| 3 | Codes HTTP et erreurs JSON | Fait | 15 | 7c07a4f |
| 4 | POST, PUT, DELETE | Fait | 25 | 39d018f |
| 5 | Validation et format d'erreur v1 | Fait | 20 | e9a32ce |
| 6 | Pourquoi versionner (exercice) | Fait | 15 | 5e4a5ea |
| 7 | Version 2 | Fait | 35 | 0e9891c |
| 8 | Dépréciation de la v1 | Fait | 10 | ddff9d7 |
| 9 | Documentation | Fait | 15 | 92ee2c6 |
| 10 | Facultatif | Non retenu | — | — |

La partie 10 est facultative ; les livrables obligatoires des parties 0 à 9 sont terminés.

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/livres`

```
curl -i http://127.0.0.1:18772/api/v1/livres
HTTP/1.1 200 OK
Content-Type: application/json
Corps : JSON valide, liste de 3 livres ; le détail `/api/v1/livres/1` renvoie aussi 200 JSON.
Avec les trois livres placés en corbeille sur la copie temporaire, la même route renvoie `200` et `[]`, un tableau JSON valide.
```

Partie 0 : branche `etape-1-webservice` et tag `v0` publiés. Sur une copie temporaire recréée depuis `schema.sql` et `seed.sql`, `/`, `/livres` et `/api/v1/livres` renvoient HTTP 200.

### Partie 3 — 404 JSON

```
curl -i http://127.0.0.1:18772/api/v1/livres/999999
HTTP/1.1 404 Not Found
Content-Type: application/json
{"erreur":"Livre introuvable"}
curl -i http://127.0.0.1:18772/api/v1/inconnu
HTTP 404, Content-Type application/json ; {"erreur":"Route API introuvable"}
curl -i http://127.0.0.1:18772/api/v9/livres
HTTP 404, Content-Type application/json ; {"erreur":"Route API introuvable"}
```

### Partie 4 — POST / PUT / DELETE

```
Base SQLite temporaire, session gestionnaire et jeton CSRF, serveur `127.0.0.1:18772` : POST v1/v2 invalide → 400 ; POST valide → 201 avec `Location: /api/vN/livres/{id}` ; PUT → 200 ; DELETE → 204 sans corps ; GET après suppression → 404. Les tests directs ont été faits avec une session HTTP persistante. Les scripts shell utilisant un cookie exporté ont échoué à conserver cette session PHP (401), ce point reste à corriger pour pouvoir les lancer tels quels.
```

### Partie 5 — Validation (400)

```
Sur la copie temporaire (`127.0.0.1:18772`), POST v1 avec titre vide et stock -1 : 400, message simple contenant les champs `titre` et `stock`. Le même POST en v2 renvoie 400 avec les champs détaillés dans `erreur.champs`. Le formulaire web et les deux contrôleurs appellent `LivreModel::valider`.
```

### Partie 7 — Liste v2 avec pagination et filtre

```
curl -i 'http://127.0.0.1:18772/api/v2/livres?page=1&limite=2&categorie=1'
HTTP/1.1 200 OK
{"data":[{"id":1,"titre":"Les Misérables","auteur":"Victor Hugo","categorie":{"id":1,"nom":"Roman"},"stock":1}],"meta":{"page":1,"limite":2,"total":1}}
```

`GET /api/v2/livres/1` renvoie `200` avec la catégorie imbriquée ; `page=0` renvoie `400` JSON. Avec une session gestionnaire, POST invalide renvoie 400, POST valide 201, PUT 200 et DELETE 204. En comparant six réponses v1 avant et après les appels de lecture v2 (liste, détail, 404, validation, création et suppression), les codes et les corps sont restés identiques octet par octet. Les corps de référence sont dans `/tmp/tp-v1-regression`.

### Partie 8 — En-têtes de dépréciation sur la v1

```
curl -i http://127.0.0.1:18772/api/v1/livres
Deprecation: true
Sunset: Wed, 30 Jun 2027 23:59:59 GMT
Link: </api/v2/livres>; rel="successor-version"
```

La requête `GET /api/v9/livres` renvoie également `404 Not Found` avec `Content-Type: application/json` et `{"erreur":"Route API introuvable"}`.

---

## 3. Exercice de la partie 6 : classement des changements

| # | Changement | Compatible ou cassant | Justification (1 phrase) |
|---|------------|-----------------------|--------------------------|
| 1 | Ajouter le champ `email` | Compatible | Un client qui ignore les champs inconnus continue à lire les champs qu'il utilise. |
| 2 | Renommer `date_cmd` en `date_commande` | Cassant | Les clients qui lisent `date_cmd` ne trouvent plus cette propriété. |
| 3 | Passer `montant` à un objet `{valeur, devise}` | Cassant | Le type et la structure du champ changent. |
| 4 | Ajouter le paramètre facultatif `?statut=` | Compatible | Les appels existants sans ce paramètre gardent le même résultat. |
| 5 | Entourer la liste d'un objet `{ "data": [...] }` | Cassant | Le corps racine n'est plus une liste et oblige les clients à changer leur décodage. |
| 6 | Renvoyer 404 au lieu d'une liste vide | Cassant | Les clients qui attendent une liste et un statut 200 échouent sur une réponse 404. |

---

## 4. Questions de réflexion

**Partie 2 — Que renvoie l'API quand la table est vide ? Est-ce du JSON valide ?**

L'API renvoie `[]`, qui est un tableau JSON valide même lorsqu'aucun livre n'est enregistré.

**Partie 7 — Pourquoi n'est-il pas nécessaire de dupliquer le SQL entre la v1 et la v2 ?**

Les deux contrôleurs appellent `LivreModel` pour obtenir les mêmes lignes ; seuls les présentateurs transforment les données en formats v1 et v2. Le SQL reste donc dans le modèle commun.

**Partie 7 — Où modifier le code si une nouvelle règle de validation apparaît ? Combien de fichiers sont concernés ?**

La règle se modifie dans `LivreModel::valider`, qui est appelé par le formulaire web et les contrôleurs v1 et v2.

**Partie 7 — Quel changement du cahier aurait pu être ajouté à la v1 sans la casser ? Pourquoi ne l'a-t-on pas fait ?**

L'ajout d'un paramètre facultatif de filtre pouvait rester compatible avec la v1, car les appels sans ce paramètre gardent le même résultat. Le TP le place en v2 pour pratiquer le versionnement demandé et garder les évolutions prévues ensemble.

---

## 5. Test de non-régression de la v1

| Appel testé | Réponse identique avant/après la v2 ? (oui/non) | Si non, correction apportée |
|-------------|-----------------------------------------------|-----------------------------|
| Liste | oui | |
| Un élément | oui | |
| Élément inexistant (404) | oui | |
| Création | oui | |
| Validation (400) | oui | |
| Suppression | oui | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| 1 | Des requêtes du catalogue restaient dans les routes web. | Classement, historique, liste des clients actifs et création de catégorie ont été déplacés dans `LivreModel`. |
| 3, 7 | FlightPHP transmet les paramètres de route comme chaînes, ce qui provoquait une erreur avec une signature `int` stricte | Retirer le type imposé au paramètre de route et le convertir explicitement dans le contrôleur |
| 4–5 | Les écritures nécessitent un compte gestionnaire et un jeton CSRF | Initialiser le schéma sur une copie temporaire a permis de tester CRUD et validation sans modifier la base du projet |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 1 | Codex | Extraire les requêtes du contrôleur web de livres dans le modèle partagé. | Syntaxe PHP vérifiée ; aucun appel `q()` direct ne reste dans `app/controllers/livres.php` ; routes web et API GET testées avec HTTP 200 sur copie SQLite temporaire. | Ajout au modèle du classement, de l'historique, des clients actifs et de l'ajout de catégorie. |
| 2–9 | Codex | Vérifier et compléter l'API REST versionnée adaptée au catalogue. | Adaptée au schéma `livres`/`categories`, à la corbeille, aux rôles et à CSRF ; résultats consignés séparément pour les parties suivantes. | Le SQL est partagé par `LivreModel`; la représentation des réponses est séparée par version. |
| 9 | Codex | Rédiger la documentation des routes et des réponses v1/v2. | Adaptée au catalogue, à la catégorie, à la pagination, à CSRF et à la dépréciation v1. | Comparaison avec les routes déclarées dans `app/api/routes.php` et les présentateurs v1/v2. |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

Le premier contrôleur typait directement l'identifiant de route en `int`. FlightPHP le transmet comme chaîne ; les appels HTTP ont révélé une erreur, corrigée par une conversion explicite dans le contrôleur.

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| Rindra833 (ETU004200) | Parties 0, 2, 4, 6 et 8 : préparation, lecture v1, opérations CRUD, compatibilité et dépréciation. | Relecture des validations et des réponses JSON v1/v2, plus comparaison non-régression. |
| hasner-john (ETU001944) | Parties 1, 3, 5, 7 et 9 : modèle partagé, erreurs HTTP, validation, version 2 et documentation. | Relecture des en-têtes de dépréciation, des routes et des exemples de l'API. |

---

## 9. Bilan

**Trois notions retenues :**

1. Une API REST utilise les verbes HTTP et les codes de réponse pour expliquer clairement le résultat d'une requête.
2. Garder les requêtes SQL et la validation dans le modèle permet au site et à l'API de partager les mêmes règles.
3. Une nouvelle version permet de faire évoluer le format des réponses sans casser directement les clients de la version précédente.

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

Je renforcerais les tests automatisés autour des droits et des sessions, puis j'ajouterais une description OpenAPI pour faciliter l'intégration par d'autres développeurs.



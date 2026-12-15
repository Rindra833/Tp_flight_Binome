# API REST du catalogue

L'API expose les livres actifs de la bibliothèque en JSON. Les exemples utilisent `http://localhost:8000` et la catégorie `1` (« Roman »). Les réponses ci-dessous sont des exemples ; le contenu réel dépend de la base.

Les routes d'écriture (POST, PUT, DELETE) demandent une session authentifiée de gestionnaire ou d'administrateur ainsi qu'un jeton CSRF. Conservez le cookie de session entre les requêtes, récupérez le jeton avec `GET /api/csrf`, puis transmettez-le dans `X-CSRF-Token`. Le JSON d'écriture contient `titre`, `auteur`, `categorie_id` et `stock`. Une suppression place le livre dans la corbeille afin de conserver l'historique.

```sh
curl -c cookies.txt -b cookies.txt http://localhost:8000/api/csrf
# Reprendre la valeur « jeton » dans CSRF_TOKEN pour les écritures.
```

## Version 1

| Verbe | Route | Description | Codes principaux |
|---|---|---|---|
| GET | `/api/v1/livres` | Liste les livres actifs | 200 |
| GET | `/api/v1/livres/{id}` | Lit un livre | 200, 404 |
| POST | `/api/v1/livres` | Crée un livre | 201, 400, 401, 403 |
| PUT | `/api/v1/livres/{id}` | Remplace les données d'un livre | 200, 400, 401, 403, 404 |
| DELETE | `/api/v1/livres/{id}` | Place un livre dans la corbeille | 204, 401, 403, 404 |

### Lire la liste

```sh
curl -i http://localhost:8000/api/v1/livres
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

[{"id":2,"titre":"Clean Code","auteur":"Robert C. Martin","categorie_id":2,"categorie":"Informatique","stock":0},{"id":1,"titre":"Les Misérables","auteur":"Victor Hugo","categorie_id":1,"categorie":"Roman","stock":1},{"id":3,"titre":"Sapiens","auteur":"Yuval Noah Harari","categorie_id":3,"categorie":"Histoire","stock":3}]
```

### Lire un livre

```sh
curl -i http://localhost:8000/api/v1/livres/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"id":1,"titre":"Les Misérables","auteur":"Victor Hugo","categorie_id":1,"categorie":"Roman","stock":1}
```

Un identifiant absent renvoie `404` avec `{"erreur":"Livre introuvable"}`.

### Créer un livre

```sh
curl -i -X POST http://localhost:8000/api/v1/livres \
  -b cookies.txt -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' \
  -d '{"titre":"Exemple","auteur":"Auteur","categorie_id":1,"stock":3}'
```

```http
HTTP/1.1 201 Created
Location: /api/v1/livres/4
Content-Type: application/json

{"id":4,"categorie_id":1,"titre":"Exemple","auteur":"Auteur","stock":3,"categorie":"Roman"}
```

Une entrée invalide renvoie `400` et un message simple, par exemple `{"erreur":"titre : Le titre est obligatoire."}`.

### Modifier un livre

```sh
curl -i -X PUT http://localhost:8000/api/v1/livres/4 \
  -b cookies.txt -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' \
  -d '{"titre":"Exemple modifié","auteur":"Auteur","categorie_id":1,"stock":4}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"id":4,"categorie_id":1,"titre":"Exemple modifié","auteur":"Auteur","stock":4,"categorie":"Roman"}
```

### Supprimer un livre

```sh
curl -i -X DELETE http://localhost:8000/api/v1/livres/4 \
  -b cookies.txt -H "X-CSRF-Token: $CSRF_TOKEN"
```

```http
HTTP/1.1 204 No Content
```

## Version 2

| Verbe | Route | Description | Codes principaux |
|---|---|---|---|
| GET | `/api/v2/livres?page=1&limite=10&categorie=1` | Liste paginée, filtrée par catégorie | 200, 400 |
| GET | `/api/v2/livres/{id}` | Lit un livre | 200, 404 |
| POST | `/api/v2/livres` | Crée un livre | 201, 400, 401, 403 |
| PUT | `/api/v2/livres/{id}` | Remplace les données d'un livre | 200, 400, 401, 403, 404 |
| DELETE | `/api/v2/livres/{id}` | Place un livre dans la corbeille | 204, 401, 403, 404 |

La limite doit être comprise entre 1 et 100. `categorie` est facultatif. Les erreurs v2 utilisent un objet `erreur` avec `code`, `message` et `champs`.

### Lire la liste et appliquer un filtre

```sh
curl -i 'http://localhost:8000/api/v2/livres?page=1&limite=2&categorie=1'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"data":[{"id":1,"titre":"Les Misérables","auteur":"Victor Hugo","categorie":{"id":1,"nom":"Roman"},"stock":1}],"meta":{"page":1,"limite":2,"total":1}}
```

Un paramètre invalide (par exemple `page=0`) renvoie `400` et une erreur `PARAMETRES_INVALIDES`.

### Lire un livre

```sh
curl -i http://localhost:8000/api/v2/livres/1
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"id":1,"titre":"Les Misérables","auteur":"Victor Hugo","categorie":{"id":1,"nom":"Roman"},"stock":1}
```

Un identifiant absent renvoie `404` avec une erreur `INTROUVABLE`.

### Créer un livre

```sh
curl -i -X POST http://localhost:8000/api/v2/livres \
  -b cookies.txt -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' \
  -d '{"titre":"Exemple","auteur":"Auteur","categorie_id":1,"stock":3}'
```

```http
HTTP/1.1 201 Created
Location: /api/v2/livres/4
Content-Type: application/json

{"id":4,"titre":"Exemple","auteur":"Auteur","categorie":{"id":1,"nom":"Roman"},"stock":3}
```

Une entrée invalide renvoie `400`, par exemple `{"erreur":{"code":"VALIDATION","message":"Les données du livre sont invalides","champs":{"titre":"Le titre est obligatoire."}}}`.

### Modifier un livre

```sh
curl -i -X PUT http://localhost:8000/api/v2/livres/4 \
  -b cookies.txt -H "X-CSRF-Token: $CSRF_TOKEN" -H 'Content-Type: application/json' \
  -d '{"titre":"Exemple modifié","auteur":"Auteur","categorie_id":1,"stock":4}'
```

```http
HTTP/1.1 200 OK
Content-Type: application/json

{"id":4,"titre":"Exemple modifié","auteur":"Auteur","categorie":{"id":1,"nom":"Roman"},"stock":4}
```

### Supprimer un livre

```sh
curl -i -X DELETE http://localhost:8000/api/v2/livres/4 \
  -b cookies.txt -H "X-CSRF-Token: $CSRF_TOKEN"
```

```http
HTTP/1.1 204 No Content
```

## Différences entre versions

| Élément | v1 | v2 |
|---|---|---|
| Réponse de liste | Tableau JSON direct | Objet `{ "data": [...], "meta": {...} }` |
| Catégorie d'un livre | `categorie_id` et `categorie` séparés | Objet `categorie` avec `id` et `nom` |
| Pagination | Aucune | `page`, `limite` et métadonnées `total` |
| Filtre de liste | Aucun | Filtre facultatif `categorie` |
| Erreur de validation | Message simple dans `erreur` | `erreur.code`, `erreur.message` et `erreur.champs` |
| Règles métier et stockage | Modèle `LivreModel` partagé | Même modèle `LivreModel` partagé |

## Dépréciation et retrait

La v1 est dépréciée depuis le 15 décembre 2026. Elle annonce son remplacement avec `Deprecation: true`, `Sunset: Wed, 30 Jun 2027 23:59:59 GMT` et `Link: </api/v2/livres>; rel="successor-version"`. La date de retrait prévue est le 30 juin 2027.

## Migrer de v1 vers v2

1. Remplacez `/api/v1` par `/api/v2` dans les URL.
2. Pour les listes, lisez les livres dans `data` et les informations de pagination dans `meta`.
3. Remplacez `categorie_id` et `categorie` par l'objet `categorie`.
4. Adaptez les erreurs au format `erreur.code`, `erreur.message` et `erreur.champs`.
5. Utilisez `page`, `limite` et éventuellement `categorie` pour parcourir et filtrer la liste.

## Scripts de vérification

Les scripts [tests/v1.sh](../tests/v1.sh) et [tests/v2.sh](../tests/v2.sh) vérifient les réponses et enregistrent les corps dans `/tmp`. Ils créent puis placent un livre de test dans la corbeille ; utilisez une base de test et une session de gestionnaire valide.

```sh
API_BASE=http://localhost:8000 COOKIE_JAR=/tmp/gestionnaire.cookies tests/v1.sh
API_BASE=http://localhost:8000 COOKIE_JAR=/tmp/gestionnaire.cookies tests/v2.sh
```

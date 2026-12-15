# API du catalogue

L'API expose les livres actifs de la bibliothèque. Les identifiants de catégorie et les stocks sont des entiers. Les livres placés dans la corbeille ne sont pas exposés.

## Version 1

| Verbe | Route | Réponse |
|---|---|---|
| GET | `/api/v1/livres` | Liste JSON des livres |
| GET | `/api/v1/livres/{id}` | Livre JSON, ou `404` |
| POST | `/api/v1/livres` | Crée un livre : `201`, `400`, `401` ou `403` |
| PUT | `/api/v1/livres/{id}` | Remplace les champs du livre : `200`, `400`, `401`, `403` ou `404` |
| DELETE | `/api/v1/livres/{id}` | Place le livre dans la corbeille : `204`, `401`, `403` ou `404` |

La version 1 renvoie directement les champs du catalogue, dont `categorie_id`, `categorie` et `stock`.
Elle est dépréciée depuis le 15 décembre 2026 : les réponses portent `Deprecation: true`, `Sunset: Wed, 30 Jun 2027 23:59:59 GMT` et un lien vers la ressource de remplacement v2. Après cette date, les clients devront utiliser `/api/v2/livres`.

```sh
curl -i http://localhost:8000/api/v1/livres
curl -i http://localhost:8000/api/v1/livres/1
```

Les erreurs d'URL API inconnue et de livre absent sont renvoyées en JSON sous la forme `{"erreur":"..."}`.
Les écritures nécessitent une session déjà authentifiée avec le rôle gestionnaire ou administrateur, ainsi qu'un jeton CSRF dans l'en-tête `X-CSRF-Token`. Récupérez-le avec `GET /api/csrf` en conservant le cookie de cette session. Les corps JSON d'écriture contiennent `titre`, `auteur`, `categorie_id` et `stock`. `DELETE` suit la corbeille de l'application pour préserver l'historique.

```sh
curl -c cookies.txt -b cookies.txt http://localhost:8000/api/csrf
curl -i -X POST http://localhost:8000/api/v1/livres \
  -H 'Content-Type: application/json' -H 'X-CSRF-Token: <jeton reçu>' \
  -b cookies.txt -d '{"titre":"Exemple","auteur":"Auteur","categorie_id":1,"stock":3}'
curl -i -X PUT http://localhost:8000/api/v1/livres/1 \
  -H 'Content-Type: application/json' -H 'X-CSRF-Token: <jeton reçu>' \
  -b cookies.txt -d '{"titre":"Exemple","auteur":"Auteur","categorie_id":1,"stock":4}'
curl -i -X DELETE http://localhost:8000/api/v1/livres/1 -H 'X-CSRF-Token: <jeton reçu>' -b cookies.txt
```

## Version 2

| Verbe | Route | Réponse |
|---|---|---|
| GET | `/api/v2/livres?page=1&limite=10&categorie=1` | Liste enveloppée avec pagination, filtre de catégorie et métadonnées |
| GET | `/api/v2/livres/{id}` | Livre JSON, ou `404` |
| POST | `/api/v2/livres` | Crée un livre : `201`, erreur détaillée `400`, `401` ou `403` |
| PUT | `/api/v2/livres/{id}` | Modifie un livre : `200`, erreur détaillée `400`, `401`, `403` ou `404` |
| DELETE | `/api/v2/livres/{id}` | Place le livre dans la corbeille : `204`, `401`, `403` ou `404` |

La limite est comprise entre 1 et 100. La catégorie est facultative. La v2 regroupe la catégorie dans un objet et convertit les identifiants et le stock en nombres JSON.

```sh
curl -i 'http://localhost:8000/api/v2/livres?page=1&limite=5&categorie=1'
curl -i http://localhost:8000/api/v2/livres/1
```

Pour les écritures, la v2 utilise les mêmes champs de requête et les mêmes règles de rôle et de CSRF que la v1 ; remplacez simplement `/api/v1/` par `/api/v2/` dans les exemples précédents. Les erreurs de validation, d'autorisation et de route inconnue sont structurées dans l'objet `erreur`.

## Scripts de vérification

Les scripts [tests/v1.sh](../tests/v1.sh) et [tests/v2.sh](../tests/v2.sh) vérifient les codes de réponse et enregistrent les corps dans `/tmp`. Ils créent puis placent un livre de test dans la corbeille : utilisez une base de test et un cookie de session gestionnaire.

```sh
API_BASE=http://localhost:8000 COOKIE_JAR=/tmp/gestionnaire.cookies tests/v1.sh
API_BASE=http://localhost:8000 COOKIE_JAR=/tmp/gestionnaire.cookies tests/v2.sh
```

Exemple de liste v2 :

```json
{
  "data": [
    {
      "id": 1,
      "titre": "Exemple",
      "auteur": "Auteur",
      "categorie": {"id": 1, "nom": "Roman"},
      "stock": 3
    }
  ],
  "meta": {"page": 1, "limite": 5, "total": 1}
}
```

Les changements de format sont isolés dans les présentateurs propres à chaque version. Les deux contrôleurs utilisent `LivreModel` pour lire les mêmes données.
Pour les écritures v2, le corps JSON reprend les mêmes champs que la v1 ; les erreurs de validation utilisent `erreur.code`, `erreur.message` et `erreur.champs`.

## Migration v1 vers v2

1. Remplacez `/api/v1` par `/api/v2` dans les URL.
2. Pour une liste, lisez les livres dans `data` et les paramètres de pagination dans `meta`.
3. Remplacez l'accès à `categorie_id` et `categorie` par l'objet `categorie`.
4. Envoyez `page`, `limite` et éventuellement `categorie` pour filtrer la liste.
5. Adaptez le traitement des erreurs au nouvel objet `erreur`.

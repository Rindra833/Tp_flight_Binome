# API du catalogue

L'API expose les livres actifs de la bibliothèque. Les identifiants de catégorie et les stocks sont des entiers. Les livres placés dans la corbeille ne sont pas exposés.

## Version 1

| Verbe | Route | Réponse |
|---|---|---|
| GET | `/api/v1/livres` | Liste JSON des livres |
| GET | `/api/v1/livres/{id}` | Livre JSON, ou `404` |

La version 1 renvoie directement les champs du catalogue, dont `categorie_id`, `categorie` et `stock`.

```sh
curl -i http://localhost:8000/api/v1/livres
curl -i http://localhost:8000/api/v1/livres/1
```

Les erreurs d'URL API inconnue et de livre absent sont renvoyées en JSON sous la forme `{"erreur":"..."}`.

## Version 2

| Verbe | Route | Réponse |
|---|---|---|
| GET | `/api/v2/livres?page=1&limite=10&categorie=1` | Liste enveloppée avec pagination, filtre de catégorie et métadonnées |
| GET | `/api/v2/livres/{id}` | Livre JSON, ou `404` |

La limite est comprise entre 1 et 100. La catégorie est facultative. La v2 regroupe la catégorie dans un objet et convertit les identifiants et le stock en nombres JSON.

```sh
curl -i 'http://localhost:8000/api/v2/livres?page=1&limite=5&categorie=1'
curl -i http://localhost:8000/api/v2/livres/1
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

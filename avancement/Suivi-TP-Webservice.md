# Suivi — TP Webservices REST avec versions

**Binôme** : ETU004200 & ETU001944
**Classe / promotion** : 18 B
**Dépôt Git** : [………………………………………………](https://github.com/Rindra833/Tp_flight_Binome.git)

> Remplissez ce fichier au fil du TP, après chaque partie. Il sera récupéré en fin de séance.
> Statuts possibles : `À faire` · `En cours` · `Fait` · `Bloqué`

---

## 1. Avancement

| Partie | Intitulé | Statut | Temps passé (min) | Commit (hash court) |
|--------|----------|--------|-------------------|---------------------|
| 0 | Préparation | À faire | | |
| 1 | Isoler le modèle | En cours | | |
| 2 | Première route API v1 | En cours | | |
| 3 | Codes HTTP et erreurs JSON | En cours | | |
| 4 | POST, PUT, DELETE | En cours | | |
| 5 | Validation et format d'erreur v1 | En cours | | |
| 6 | Pourquoi versionner (exercice) | Fait | | |
| 7 | Version 2 | En cours | | |
| 8 | Dépréciation de la v1 | En cours | | |
| 9 | Documentation | En cours | | |
| 10 | Facultatif | À faire | | |

---

## 2. Preuves de fonctionnement

Collez, pour chaque partie terminée, la commande `curl` utilisée et les premières lignes de la réponse (code de statut compris).

### Partie 2 — `GET /api/v1/commandes`

```
(commande + réponse)
```

### Partie 3 — 404 JSON

```
(commande + réponse)
```

### Partie 4 — POST / PUT / DELETE

```
(commandes + codes de statut obtenus)
```

### Partie 5 — Validation (400)

```
(commande + réponse)
```

### Partie 7 — Liste v2 avec pagination et filtre

```
(commande + réponse)
```

### Partie 8 — En-têtes de dépréciation sur la v1

```
(commande + en-têtes reçus)
```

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
| Liste | | |
| Un élément | | |
| Élément inexistant (404) | | |
| Création | | |
| Validation (400) | | |
| Suppression | | |

---

## 6. Difficultés rencontrées

| Partie | Difficulté | Solution trouvée (ou question restée ouverte) |
|--------|------------|-----------------------------------------------|
| | | |
| | | |
| | | |

---

## 7. Usage de l'IA

L'IA est autorisée. Notez chaque usage significatif.

| Partie | Outil utilisé | Demande formulée (résumé) | Réponse utilisée telle quelle, adaptée ou rejetée ? | Vérification faite (test, lecture, curl) |
|--------|---------------|---------------------------|------------------------------------------------------|-------------------------------------------|
| 1–9 | Codex | Adapter le TP REST à l'application de bibliothèque et ajouter l'API versionnée du catalogue | Adaptée au schéma `livres`/`categories`, à la corbeille, aux rôles et à la protection CSRF existants | Relecture du code et vérification de syntaxe PHP ; aucun appel HTTP réalisé |
| | | | | |
| | | | | |

Question : citez une proposition de l'IA que vous avez dû corriger, et expliquez l'erreur.

…

---

## 8. Répartition du travail dans le binôme

| Membre | Parties principalement réalisées | Parties relues ou testées pour l'autre |
|--------|----------------------------------|----------------------------------------|
| | | |
| | | |

---

## 9. Bilan

**Trois notions retenues :**

1. …
2. …
3. …

**Une chose à améliorer dans votre API si vous aviez deux heures de plus :**

…



# Maquettes basse fidélité — Gestion_Bibliothèque

Ces maquettes décrivent le parcours testé ; elles ne remplacent pas une revue du binôme dans le navigateur.

## Catalogue des livres

```text
┌────────────────────────────────────────────────────────┐
│ 📚 Ma Librairie   Accueil  Livres  Classement  Profil  │
├────────────────────────────────────────────────────────┤
│ Livres                         [Rechercher…] [Catégorie⌄]│
│                                                        │
│ Titre ↕          Auteur          Catégorie   Stock     │
│ Les Misérables   Victor Hugo     Roman       1   Détail│
│ Sapiens          Yuval N. Harari Histoire    3   Détail│
│                                                        │
│ 2 résultats — page 1/1                                 │
└────────────────────────────────────────────────────────┘
```

## Création d’un prêt groupé

```text
Accueil › Emprunts › Nouvel emprunt

Nouvel emprunt
Client       [Choisir un client                         ⌄]
Livres       [ ] Les Misérables — Victor Hugo (1 dispo.)
             [ ] Sapiens — Yuval Noah Harari (3 dispo.)
             [ ] Clean Code — Robert C. Martin (0 dispo.)
             [Enregistrer l’emprunt]
```

## Détail d’un prêt

```text
Accueil › Emprunts › Prêt #…
Prêt du … — En cours
Client : …
Livre                  Auteur             Retour prévu   État
…                      …                  …              En cours
…                      …                  …              En cours
[Enregistrer un retour] [Annuler le prêt, gestionnaire]
```

## Tableau de bord

```text
Tableau de bord                         [7 jours] [30 jours] [365 jours]
Prêts créés aujourd’hui       Prêts en cours       Prêts en retard
…                            …                    …
Pénalités encaissées : … Ar
Évolution des prêts
… (barres par jour ou par mois)
```

Sur petit écran, la navigation revient à la ligne, les formulaires occupent la largeur disponible et les tableaux défilent horizontalement si nécessaire.

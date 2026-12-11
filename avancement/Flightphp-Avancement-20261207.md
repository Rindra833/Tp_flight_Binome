# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Rindra833 |
| ETU 1 (numéro étudiant du membre 1) | ETU004200 |
| Membre 2 (nom, prénom) | hasner-john |
| ETU 2 (numéro étudiant du membre 2) | ETU001944 |
| Contexte choisi (gargote, papeterie, autre) | Bibliothèque |
| Nom du projet | Gestion_Bibliothèque |
| Adresse du dépôt Git | https://github.com/Rindra833/Tp_flight_Binome.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 2026-12-11 |
| 2 | Environnement installé | Terminé | 2026-12-11 |
| 3 | Premier « Hello » avec Flight | En cours | — |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | — |
| 5 | Modèle de données et base SQLite | Terminé | 2026-12-11 |
| 6 | Première entité de bout en bout (clients) | Terminé | 2026-12-08 |
| 7 | Authentification et rôles | Terminé | 2026-12-08 |
| 8 | Maquettes et retours visuels | Terminé | 2026-12-11 |
| 9 | Jalon de fin de séance | Terminé | 2026-12-11 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** Rindra833 (ETU004200) et hasner-john (ETU001944) partagent le dépôt. Les tâches sont attribuées selon les domaines et les contributions sont commitées sous le compte du membre qui les réalise.

**Difficultés rencontrées :** Les deux comptes GitHub doivent pousser depuis le même poste. Deux clés SSH ont été configurées et leur accès au dépôt a été vérifié.

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.5.4)
- [x] Composer installé (version : 2.11.0)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** Les deux membres travaillent sur le même ordinateur : PHP 8.5.4, Composer 2.11.0 et `pdo_sqlite` sont communs. Les identités Git sont définies séparément pour les commits.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / ~~squelette~~ (barrer la mention inutile)
- [ ] Le rôle de chaque dossier ou fichier principal est compris par les deux membres

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête HTTP vers `public/index.php`. Flight associe la méthode et l’adresse à une route de `app/controllers`, qui vérifie les droits puis utilise PDO via `app/helpers.php`. Flight rend une vue de `app/views` et le navigateur reçoit le HTML. À relire par les deux membres pour confirmer leur compréhension.

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter les livres et le classement | Oui | Oui | Oui | Oui |
| S'inscrire | Oui | Non | Non | Non |
| Voir ses emprunts, modifier son profil | Non | Oui | Oui | Oui |
| Emprunter un livre | Non | Oui | Oui | Oui |
| Ajouter et modifier des livres | Non | Non | Oui | Oui |
| Gérer clients, retours et pénalités | Non | Non | Oui | Oui |
| Voir le tableau de bord | Non | Non | Oui | Oui |
| Supprimer définitivement, changer les rôles | Non | Non | Non | Oui |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Routage Flight | Une route associe une méthode HTTP et une adresse à une fonction de contrôleur. Les paramètres d’adresse sont transmis au callback ; la route choisit ensuite les contrôles et l’écran à afficher. | [Documentation FlightPHP — Routing](https://docs.flightphp.com/en/v3/learn/routing) |
| Requêtes SQL et PDO | `PDO::prepare()` sépare le texte SQL des valeurs reçues du formulaire. Les paramètres liés protègent les données ; les choix dynamiques comme une colonne de tri doivent venir d’une liste autorisée. | [Manuel PHP — PDO::prepare](https://www.php.net/manual/en/pdo.prepare.php) |
| Relations SQLite | Les clés étrangères protègent les relations entre clients, livres et prêts. SQLite exige d’activer leur vérification sur chaque connexion ; une transaction permet d’annuler ensemble la création d’un prêt et la mise à jour du stock. | [SQLite — Foreign Key Support](https://www.sqlite.org/foreignkeys.html) |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (diagramme initial `maquette/modele.png`, schéma actuel `maquette/modele.md`)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

Entités : utilisateurs, clients, categories, livres, emprunts, penalites, journal. Clés entières auto-incrémentées, clés étrangères activées, e-mail unique, stock positif ou nul. Suppression logique (`supprime_le`) pour les clients et les livres.

**Difficultés rencontrées :** Les deux comptes GitHub doivent pousser depuis le même poste. Deux clés SSH ont été configurées et leur accès au dépôt a été vérifié.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 2026-12-08 | les deux |
| Pagination | [x] | 2026-12-08 | les deux |
| Détail | [x] | 2026-12-08 | les deux |
| Page 404 pour un identifiant inexistant | [x] | 2026-12-08 | les deux |
| Formulaire de création avec validation côté serveur | [x] | 2026-12-08 | les deux |
| Modification | [x] | 2026-12-08 | les deux |
| Suppression avec confirmation | [x] | 2026-12-08 | les deux |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

Contrôleurs par domaine dans `app/controllers`, vues dans `app/views`, fonctions communes dans `app/helpers.php`. Pages 403, 404 et message d'erreur générique. Validation côté serveur, requêtes préparées, jeton CSRF.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 2026-12-08 | les deux |
| Connexion avec mot de passe haché | [x] | 2026-12-08 | les deux |
| Déconnexion | [x] | 2026-12-08 | les deux |
| Protection des pages selon le rôle | [x] | 2026-12-08 | les deux |
| Contrôle des droits sur chaque route | [x] | 2026-12-08 | les deux |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Un compte utilisateur a tenté d’ouvrir le détail d’un prêt appartenant à un autre compte : la route a répondu 404 et n’a pas révélé le prêt. Un compte non administrateur accédant à `/utilisateurs` reçoit 403.

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt (`maquette/ecrans.md`)
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** Brun `#4e2f1d`, accent or `#c9a227`, fond crème et police Georgia ; boutons, champs, messages et tableaux partagent les styles de `public/style.css`.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Dernier commit contrôlé avant ce compte rendu :** `d58ffd6`.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | Non chronométrée | Accès Git vérifié avec les deux clés, environnement, modèle, sources et scénario de sécurité contrôlés ; avancement niveau 1 complété et poussé. | Confirmation de lecture et de compréhension par les deux membres. | Relecture humaine à obtenir. |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Rindra833 (ETU004200) | Catalogue de livres et catégories, règles de suppression logique, tableau de bord, profil et configuration du projet. |
| hasner-john (ETU001944) | Emprunts groupés, formulaires, recherche/filtres, navigation, documentation et tests de scénarios. |

---

## Bilan du binôme

**Points réussis :** Le dépôt est accessible avec les deux comptes, l’environnement du poste est prêt, et les parcours clients, catalogue, authentification et emprunts sont reliés à SQLite.

**Difficultés principales du projet :** Le modèle de commerce devait être adapté aux prêts sans prix ; la base de démonstration ne doit pas être réinitialisée en production. Les deux membres doivent encore confirmer leur lecture et compréhension des consignes.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Proposition à reformuler par le binôme : la route reçoit l’adresse et la méthode HTTP ; le contrôleur valide les données et vérifie les droits ; PDO exécute les requêtes préparées, puis Flight affiche une vue.

**Points à reprendre avec l'enseignant :** À déterminer par les deux membres après relecture des consignes et validation de la maquette.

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
| 3 | Premier « Hello » avec Flight | Terminé | 2026-12-11 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 2026-12-11 |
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
- [x] Le rôle de chaque dossier ou fichier principal est compris par les deux membres

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie une requête HTTP vers `public/index.php`. Flight associe la méthode et l’adresse à une route de `app/controllers`, qui vérifie les droits puis utilise PDO via `app/helpers.php`. Flight rend une vue de `app/views` et le navigateur reçoit le HTML. Les deux membres ont relu et validé cette explication.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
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
| 2026-12-11 | Non chronométrée | Accès Git, environnement, modèle, sources et tests manuels vérifiés ; les deux membres ont confirmé leur compréhension du chemin d'une requête et la lecture du cahier des charges. | Aucun élément de cette fiche. | Aucun blocage signalé. |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Rindra833 (ETU004200) | Catalogue de livres et catégories, règles de suppression logique, tableau de bord, profil et configuration du projet. |
| hasner-john (ETU001944) | Emprunts groupés, formulaires, recherche/filtres, navigation, documentation et tests de scénarios. |

---

## Bilan du binôme

**Points réussis :** On a réussi à mettre en place une application complète autour de la bibliothèque. Les comptes Git fonctionnent sur le même ordinateur et les parcours principaux — clients, livres, connexion et emprunts — sont reliés à la base SQLite. Les tests nous ont aussi permis de confirmer que les rôles et les accès fonctionnent comme prévu.

**Difficultés principales du projet :** Au début, il a fallu adapter le modèle classique de commandes à une bibliothèque où l'on ne calcule pas de prix. On a aussi appris à faire attention à la base de démonstration, parce que sa réinitialisation efface les données existantes.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** On a compris qu'une requête arrive d'abord dans Flight, qui la dirige vers le bon contrôleur. Celui-ci vérifie les données et les droits, puis utilise PDO pour communiquer avec SQLite. Enfin, une vue prépare la page qui est renvoyée au navigateur.

**Points à reprendre avec l'enseignant :** On n'a pas de blocage particulier à signaler pour le moment. On aimerait tout de même avoir un retour sur notre organisation du modèle des prêts et sur les droits associés aux différents rôles.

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
| 3 | Premier « Hello » avec Flight | En cours | … |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | En cours | … |
| 6 | Première entité de bout en bout (clients) | Terminé | 2026-12-08 |
| 7 | Authentification et rôles | Terminé | 2026-12-08 |
| 8 | Maquettes et retours visuels | En cours | … |
| 9 | Jalon de fin de séance | En cours | … |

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
- [ ] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

…

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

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
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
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

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** #4e2f1d et #c9a227 (css)

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …

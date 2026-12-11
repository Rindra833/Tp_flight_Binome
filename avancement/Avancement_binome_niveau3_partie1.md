# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Rindra833 |
| ETU 1 (numéro étudiant du membre 1) | ETU004200 |
| Membre 2 (user git) | hasner-john |
| ETU 2 (numéro étudiant du membre 2) | ETU001944 |
| Contexte choisi (gargote, papeterie, autre) | Bibliothèque |
| Nom du projet | Gestion_Bibliothèque |
| Adresse du dépôt Git | https://github.com/Rindra833/Tp_flight_Binome.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Catalogue et prêts groupés avec lignes fonctionnent (pas de total financier : le résumé compte les livres)
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`supprime_le`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 revérifiés avant cette partie :** Le binôme indique avoir testé le retour/rafraîchissement dans un navigateur, l'affichage sur téléphone, le parcours avec une personne extérieure et la relecture du projet ; aucun problème n'a été signalé.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 2026-12-11 |
| 2 | Vérification de l'adresse e-mail | Terminé | 2026-12-11 |
| 3 | Journal des actions sensibles | Terminé | 2026-12-11 |
| 4 | Historique des changements de statut des prêts | Terminé | 2026-12-11 |
| 5 | Tests de sécurité de la partie 1 | Terminé | 2026-12-11 |
| 6 | Jalon de la partie 1 | Terminé | 2026-12-11 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 2026-12-11 | les deux |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 2026-12-11 | les deux |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 2026-12-11 | les deux |
| Page de saisie du nouveau mot de passe | [x] | 2026-12-11 | les deux |
| Jeton à usage unique, invalidé après emploi | [x] | 2026-12-11 | les deux |
| Message identique que le compte existe ou non | [x] | 2026-12-11 | les deux |
| Limite du nombre de demandes par adresse ou par période | [x] | 2026-12-11 | ETU001944 |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 1 heure, pour permettre de consulter le journal e-mail tout en limitant la durée d’exposition d’un lien intercepté.
- Jeton stocké en clair ou haché, avec la raison : haché en SHA-256 dans SQLite ; le lien brut n’existe que dans le journal local simulant l’e-mail.
- Envoi réel d'e-mail ou envoi simulé (fichier de log, outil de test) : simulé dans `storage/emails.log`, désormais ignoré par Git.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Le jeton expire pour réduire le temps pendant lequel un lien divulgué peut être utilisé.
Une fois le mot de passe changé, le jeton est effacé et sa réutilisation échoue.
Trois demandes par adresse sur une heure sont autorisées ; les suivantes gardent la même réponse générique.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 2026-12-11 | les deux |
| Lien de vérification envoyé à l'inscription | [x] | 2026-12-11 | les deux |
| Renvoi possible du lien | [x] | 2026-12-11 | ETU004200 |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 2026-12-11 | les deux |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 2026-12-11 | ETU004200 |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 2026-12-11 | ETU004200 |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

Les visiteurs peuvent consulter les pages publiques, mais un compte non vérifié ne peut pas se connecter et accéder aux fonctions privées. Le lien à usage unique confirme la possession de l’adresse avant l’ouverture du compte. Pour un changement d’adresse, l’ancienne reste active jusqu’à la confirmation de la nouvelle.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 2026-12-11 | ETU001944 |
| Connexions échouées enregistrées | [x] | 2026-12-11 | ETU001944 |
| Suppressions (logiques et définitives) enregistrées | [x] | 2026-12-11 | les deux |
| Changements de rôle enregistrés | [x] | 2026-12-11 | les deux |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 2026-12-11 | ETU001944 |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 2026-12-11 | ETU001944 |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 2026-12-11 | ETU001944 |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Échec de connexion | Détecter les tentatives sans conserver l’adresse saisie ni le mot de passe. |
| Changement de rôle | Retrouver qui a modifié les droits d’un compte et quand. |
| Suppression ou restauration | Vérifier les opérations sur des fiches du catalogue et des clients. |
| Réinitialisation de mot de passe | Tracer l’événement sans inscrire le nouveau mot de passe ni le jeton. |
| Changement ou confirmation d’adresse | Suivre la demande et la validation sans enregistrer le lien ni le jeton. |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d’historique (groupe de prêt, ancien statut, nouveau statut, utilisateur, date) | [x] | 2026-12-11 | ETU001944 |
| Enregistrement automatique à chaque changement de statut | [x] | 2026-12-11 | ETU001944 |
| Affichage chronologique dans le détail d'un prêt | [x] | 2026-12-11 | ETU001944 |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 2026-12-11 | ETU001944 |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| null (création) | en_cours | création du prêt, utilisateur connecté |
| en_cours | termine | gestionnaire ou administrateur, uniquement au dernier retour |
| en_cours | annule | gestionnaire ou administrateur |
| termine, annule | aucune | aucun changement ultérieur permis |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | GET refusé (302 vers la demande) ; message « Lien invalide ou expiré ». |
| Jeton de réinitialisation déjà utilisé | Refusé | Après réinitialisation, une seconde visite renvoie 302 vers la demande. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Texte générique identique pour les deux adresses. |
| Plusieurs demandes rapprochées | Limite appliquée | Trois liens envoyés ; la quatrième demande n’envoie rien et garde la même réponse. |
| Accès au journal avec un compte non administrateur | Refus (403) | Route `/admin/journal` répond 403. |
| Changement de statut non autorisé par un utilisateur | Refus | POST d’annulation par un compte utilisateur répond 403 ; prêt inchangé. |

**Autres tests réalisés :** Connexion invalide journalisée sans l’adresse ni le mot de passe ; changement de rôle et suppression présents dans l’audit ; profil refusant une tentative d’envoyer `role=administrateur` ; détail d’un prêt tiers renvoyant 404 ; jeton de confirmation d’adresse invalidé après usage. Essais réalisés sur une copie SQLite temporaire.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Dernier commit contrôlé avant la clôture :** [6d05615 — clore le jalon de sécurité](https://github.com/Rindra833/Tp_flight_Binome/commit/6d05615).

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 1 | Codex | Limiter les demandes de réinitialisation et vérifier le cycle du jeton. | SQLite temporaire et requêtes HTTP : 3 envois maximum, réponses identiques, jeton expiré refusé et jeton utilisé une seule fois. | Limite de 3 demandes/heure par empreinte e-mail, transaction SQLite et exclusion du journal d’e-mail dans Git. |
| Étape 3 | Codex | Ajouter le journal d’audit paginé et filtrable. | Base temporaire : échecs, rôles et suppressions enregistrés ; filtres action/utilisateur/date, pagination 1/2, admin 200 et utilisateur 403 ; aucun secret dans les événements. | Table `audit_logs`, helper central et écran `/admin/journal`; seules les valeurs d’action et les références de cible sont stockées. |
| Étape 4 | Codex | Tracer chaque changement de statut d’un prêt et l’afficher sur son détail. | Base temporaire : création `null → en_cours`, retour partiel sans changement, dernier retour `en_cours → termine`, annulation `en_cours → annule`; utilisateur sur annulation refusé 403. | Table `historique_statuts_emprunts`, transition dans la transaction stock/prêt et affichage chronologique. |
| Étape 2 | Codex | Conserver l’ancienne adresse jusqu’à validation de la nouvelle et permettre le renvoi du lien. | Profil HTTP temporaire : ancienne adresse inchangée jusqu’au lien ; ancien jeton invalidé après renvoi ; nouveau jeton accepté une seule fois. | Ajout de `email_en_attente`, index d’unicité, route de confirmation et bouton de renvoi.

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Lors du premier essai du journal, la vue recevait la liste des entrées mais pas la liste des comptes utilisée par le filtre ; le navigateur a renvoyé une erreur 500. L’essai HTTP a révélé la variable absente. Le contrôleur transmet maintenant les deux données et la page répond 200.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | Non chronométrée | Réinitialisation, vérification d’adresse, audit, historique de statut, tests et documentation mis à jour ; le binôme a ensuite confirmé les essais manuels sans problème. | Aucun test fonctionnel de cette partie. | Aucun blocage signalé. |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU004200, Rindra833) | Confirmation différée d’une nouvelle adresse, parcours de vérification, revue et scénario d’ensemble. |
| Membre 2 (ETU001944, hasner-john) | Limitation des demandes de jeton, journal d’audit, transitions et historique des prêts. |

---

## Bilan de la partie 1

**Points réussis :** On a ajouté plusieurs protections importantes au compte : les liens de réinitialisation expirent et ne servent qu'une fois, une nouvelle adresse doit être confirmée avant de remplacer l'ancienne, et l'administrateur peut consulter les actions sensibles. L'historique des statuts de prêt est aussi visible, et les essais réalisés n'ont pas révélé de problème.

**Difficultés principales :** Les e-mails sont simulés dans un fichier local plutôt qu'envoyés réellement. On a aussi dû faire les essais sur une base temporaire pour ne pas effacer les données de démonstration.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** On a compris qu'un lien de réinitialisation ne doit pas contenir un secret conservé directement en base. L'application garde une empreinte du jeton, lui donne une durée limitée et l'efface dès qu'il est utilisé. Cela réduit le risque si le lien est partagé ou retrouvé plus tard.

**Points à reprendre avec l'enseignant :** On n'a pas rencontré de blocage sur les tests de sécurité. On pourrait demander si l'envoi simulé des e-mails et les informations gardées dans le journal d'audit sont suffisants pour le contexte du projet.

# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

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

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'un prêt
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 à revoir avant le rendu :** Les fonctionnalités et tests sont consignés dans le suivi de la partie 1. Il reste au binôme à refaire les parcours de démonstration et à confirmer sa compréhension des contrôles de sécurité.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 2026-12-11 |
| 2 | Alertes du tableau de bord | Terminé | 2026-12-11 |
| 3 | Préférences de l'utilisateur | Terminé | 2026-12-11 |
| 4 | Gestion de la perte de connexion | Terminé | 2026-12-11 |
| 5 | Contrôle qualité final | En cours | — |
| 6 | Jalon final du niveau 3 et démonstration | Terminé | 2026-12-11 |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `supprime_le` est rempli) | [x] | 2026-12-11 | les deux |
| Restauration d'un élément | [x] | 2026-12-11 | ETU001944 |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 2026-12-11 | les deux |
| Restauration et suppression définitive écrites dans le journal | [x] | 2026-12-11 | ETU001944 |
| Règle appliquée aux données liées lors d'une restauration | [x] | 2026-12-11 | les deux |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

La restauration remet uniquement `supprime_le` à `NULL` sur la fiche choisie. Elle ne crée, ne restaure ni ne supprime ses prêts ou ses livres liés : leurs références restent intactes. Une suppression définitive est refusée dès qu’un prêt historique existe, afin de préserver cette relation.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Pas de vidage automatique : les fiches peuvent porter un historique de prêt qu’il faut conserver. Seul un administrateur demande une suppression définitive, et celle-ci est bloquée si un prêt historique existe. Cette règle est une proposition à valider par les deux membres.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 2026-12-11 | ETU004200 |
| Alerte de prêts en retard | [x] | 2026-12-11 | ETU004200 |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 2026-12-11 | ETU004200 |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 2026-12-11 | ETU004200 |
| Calcul des alertes réalisé côté base de données | [x] | 2026-12-11 | ETU004200 |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : valeur fixe de 2 exemplaires disponibles ou moins par titre ; les livres à la corbeille sont exclus.
- Critère d'un prêt en retard : au moins une ligne non rendue dont la date prévue est antérieure à aujourd'hui ; le tableau compte alors le groupe une seule fois.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT id, titre, stock
FROM livres
WHERE supprime_le IS NULL AND stock <= 2
ORDER BY stock, titre;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences utilisateur ajoutée au schéma | [x] | 2026-12-11 | ETU001944 |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 2026-12-11 | ETU001944 |
| Activation et désactivation des notifications | [x] | 2026-12-11 | ETU001944 |
| Préférences enregistrées côté serveur | [x] | 2026-12-11 | ETU001944 |
| Préférences retrouvées après déconnexion puis connexion depuis une session distincte | [x] | 2026-12-11 | ETU001944 |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Les préférences de compte sont dans `preferences_utilisateur`, avec une relation 1:1 vers `utilisateurs`. Le layout traduit les libellés principaux de navigation en français ou en anglais à partir de cette préférence. Les notifications de retard sont enregistrées dans la même table. Test : après avoir enregistré « English » et désactivé les notifications, une autre session de connexion retrouve le menu anglais et la case décochée ; une nouvelle inscription reçoit les valeurs par défaut « français » et activé.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 2026-12-11 | ETU004200 |
| Saisie du formulaire conservée après l'échec | [x] | 2026-12-11 | ETU004200 |
| Bouton pour réessayer | [x] | 2026-12-11 | ETU004200 |
| Détection de l'état en ligne ou hors ligne | [x] | 2026-12-11 | ETU004200 |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 2026-12-11 | ETU004200 |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Le layout détecte les événements en ligne/hors ligne. Sur les créations de client, livre et prêt, l'envoi est fait sans quitter le formulaire : en cas d'échec, les champs restent remplis et le bouton « Réessayer » renvoie les mêmes données. Une simulation Node avec DOM contrôlé a vérifié l'état hors ligne, la conservation des champs, le nouvel essai avec la même clé et une seule action malgré la réponse perdue. Le schéma et la déduplication ont aussi été contrôlés sur SQLite temporaire. Cette simulation confirme le comportement applicatif ; aucun navigateur réel n'était disponible pour utiliser ses outils réseau.

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Une réponse perdue peut arriver après que le serveur a enregistré la création : un nouvel envoi brut risquerait alors de la répéter.
Chaque formulaire de création envoie une clé aléatoire conservée lors d'un nouvel essai, et la base impose son unicité.
Les écritures SQLite ignorent atomiquement une clé déjà traitée ; le serveur renvoie alors l'enregistrement existant sans répéter l'action.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** Les e-mails ne sont pas envoyés réellement ; le mode hors ligne a été simulé dans Node, pas dans un navigateur réel ; les libellés anglais ne couvrent que les éléments principaux du menu. La revue sur téléphone/ordinateur et la relecture des explications par les deux étudiants restent à faire.

**Contrôles réalisés :** aucun fichier de clé privée, journal d'e-mail ou configuration locale n'est suivi par Git ; droits des routes sensibles contrôlés (journal admin, profil connecté, corbeille gestionnaire/admin) ; schéma et données seed chargés dans une base SQLite temporaire ; syntaxe de tous les fichiers PHP de `app/` et du JavaScript du layout vérifiée.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Méthode de réalisation de la démonstration :** Parcours HTTP pilotés sur une copie du projet et une base SQLite recréée dans `/tmp` ; pour la perte réseau, rejet simulé de `fetch` dans le JavaScript du layout puis nouvel envoi avec la même clé. Les données de démonstration du dépôt n'ont pas été modifiées.

**Dernier commit fonctionnel contrôlé :** [9d32453 — déduplication atomique des envois](https://github.com/Rindra833/Tp_flight_Binome/commit/9d32453).

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 1 | Codex | Tester la corbeille, la restauration et la protection des références historiques. | Base temporaire : GET ne restaure plus ; POST CSRF restaure en gardant le prêt ; historique empêche l’effacement définitif ; gestionnaire 403 et administrateur peut effacer une fiche sans historique. | Restauration proposée en POST depuis les deux corbeilles ; bilan et règle de conservation consignés. |
| Étape 3 | Codex | Séparer et vérifier les préférences du compte. | Inscription avec valeurs par défaut, changement de langue et désactivation des notifications, reconnexion dans une session distincte. | Table 1:1 ajoutée et les libellés de navigation principaux prennent en charge le français et l’anglais. |
| Étape 4 | Codex | Préserver les créations lorsqu'un envoi échoue côté réseau. | Simulation Node avec DOM contrôlé : échec, champs conservés, retry avec même clé et une action ; schéma SQLite temporaire vérifié. Une coupure réseau dans un vrai navigateur reste à faire. | Formulaire gardé en place, message hors ligne et bouton de nouvel essai ; contrainte et `ON CONFLICT` empêchent un doublon. |
| Étape 6 | Codex | Parcourir les scénarios fonctionnels de niveau 3 sur une copie isolée. | Requêtes HTTP avec sessions distinctes : reset à usage unique, confirmation d'adresse, préférences, alertes, corbeille/audit et transition finale du prêt vers `termine`. | Huit scénarios consignés comme réussis ; aucune donnée de la base du projet n'a été modifiée. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une première vérification SQL a tenté d'insérer deux fois la même clé de requête ; SQLite a renvoyé une erreur d'unicité, ce qui est le comportement attendu de la contrainte. La logique applicative vérifie maintenant cette clé avant de créer la fiche et redirige vers l'enregistrement existant.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

À reformuler et valider par les deux membres avant le rendu ; le principe à expliquer est celui d'une clé de requête unique pour éviter qu'un nouvel essai répète une création.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | Non chronométrée | Parcours HTTP complets réalisés sur une copie temporaire : réinitialisation et lien à usage unique, inscription/vérification, préférences dans une autre session, alertes et filtre, journal admin, corbeille/restauration avec audit, retours et historique. Échec réseau simulé dans Node. | Revue sur téléphone/ordinateur et validation des explications par les deux membres. | Navigateur réel non disponible dans l'environnement de test. |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU004200, Rindra833) | Alertes du tableau de bord, gestion des formulaires après coupure réseau et clés de déduplication. |
| Membre 2 (ETU001944, hasner-john) | Corbeille/restauration, préférences de langue et de notifications, préparation du contrôle qualité. |

---

## Bilan final du projet

**Points réussis :** Les fonctions de sécurité et de traçabilité de la partie 1 sont réalisées ; la partie 2 ajoute corbeille, alertes, préférences persistantes et reprise d'envoi avec protection contre les doublons.

**Difficultés principales du projet :** L'envoi des courriels reste simulé ; il faut utiliser une base temporaire pour vérifier les flux sans toucher aux données de démonstration. Les derniers essais dans un vrai navigateur et la revue par les deux membres sont encore attendus.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Proposition à reformuler par les deux membres : la route choisit le contrôleur selon l'adresse et la méthode ; le contrôleur vérifie les droits et les champs ; les requêtes PDO modifient la base, et Flight rend la vue.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** À compléter par le binôme après comparaison de son travail de niveau 1 avec les vérifications, corrections et demandes de cette partie.

**Points à reprendre avec l'enseignant :** À définir par le binôme après la démonstration et la relecture des transitions d'emprunt, des règles d'accès et des limites de la traduction.

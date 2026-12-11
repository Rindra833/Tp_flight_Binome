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

**Points de la partie 1 encore fragiles à corriger avant de continuer :** La limitation des demandes de réinitialisation, le journal filtrable complet, l’historique des statuts et les tests de sécurité restent à réaliser.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 2026-12-11 |
| 2 | Alertes du tableau de bord | Terminé | 2026-12-11 |
| 3 | Préférences de l'utilisateur | Terminé | 2026-12-11 |
| 4 | Gestion de la perte de connexion | À faire | … |
| 5 | Contrôle qualité final | À faire | … |
| 6 | Jalon final du niveau 3 et démonstration | À faire | … |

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
| Message clair lorsqu'une requête échoue faute de réseau | [ ] | … | … |
| Saisie du formulaire conservée après l'échec | [ ] | … | … |
| Bouton pour réessayer | [ ] | … | … |
| Détection de l'état en ligne ou hors ligne | [ ] | … | … |
| Aucun doublon créé lorsque l'utilisateur réessaie | [ ] | … | … |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

…

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

…

---

## Étape 5 : Contrôle qualité final

- [ ] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [ ] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [ ] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [ ] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [ ] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [ ] (Optionnel) Tests automatisés sur les parcours critiques

**Faiblesses connues du projet, expliquées honnêtement :** …

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` à jour (installation, lancement, comptes de démonstration)
- [ ] `schema.sql` et `seed.sql` à jour
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [ ] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [ ] Vérifier une adresse e-mail à l'inscription
- [ ] Changer le statut d'une commande et consulter son historique
- [ ] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [ ] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [ ] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [ ] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [ ] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit : …**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 1 | Codex | Tester la corbeille, la restauration et la protection des références historiques. | Base temporaire : GET ne restaure plus ; POST CSRF restaure en gardant le prêt ; historique empêche l’effacement définitif ; gestionnaire 403 et administrateur peut effacer une fiche sans historique. | Restauration proposée en POST depuis les deux corbeilles ; bilan et règle de conservation consignés. |
| Étape 3 | Codex | Séparer et vérifier les préférences du compte. | Inscription avec valeurs par défaut, changement de langue et désactivation des notifications, reconnexion dans une session distincte. | Table 1:1 ajoutée et les libellés de navigation principaux prennent en charge le français et l’anglais. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | … |
| Membre 2 (ETU 2) | … |

---

## Bilan final du projet

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** …

**Points à reprendre avec l'enseignant :** …

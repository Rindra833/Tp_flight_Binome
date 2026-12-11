# Suivi d'avancement du binôme : niveau 2 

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

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 vérifiés avant de continuer :** Le binôme a confirmé le retour/rafraîchissement dans un navigateur, l'affichage sur téléphone et l'essai du parcours par une personne extérieure ; aucun problème n'a été signalé.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | Terminé | 2026-12-08 |
| 2 | Emprunts groupés et lignes d'emprunt | Terminé | 2026-12-11 |
| 3 | Tri, recherche et filtres | Terminé | 2026-12-11 |
| 4 | Formulaires complets | Terminé | 2026-12-11 |
| 5 | Suppression logique et suppression définitive | Terminé | 2026-12-08 |
| 6 | Tableau de bord | Terminé | 2026-12-11 |
| 7 | Profil et paramètres | Terminé | 2026-12-11 |
| 8 | Navigation et retours à l'utilisateur | Terminé | 2026-12-11 |
| 9 | Design finalisé | Terminé | 2026-12-11 |
| 10 | Jalon final et démonstration | Terminé | 2026-12-11 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 2026-12-08 | ETU004200 |
| Liste des produits avec leur catégorie | [x] | 2026-12-08 | ETU004200 |
| Détail d'un produit | [x] | 2026-12-08 | ETU004200 |
| Création et modification d'un livre (titre, auteur, stock, catégorie) | [x] | 2026-12-08 | ETU004200 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 2026-12-08 | ETU004200 |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**

Dans ce projet, `Product` correspond à `livres` et `Category` à `categories`. La clé étrangère obligatoire `livres.categorie_id` garantit une catégorie valide et la contrainte `stock >= 0` empêche un stock négatif. Le prix ne s'applique pas à une bibliothèque qui prête ses ouvrages ; `supprime_le` conserve les livres liés à l'historique des emprunts.

---

## Étape 2 : Emprunts groupés et lignes d'emprunt

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `emprunts_groupes` et `emprunts` reliées dans le schéma | [x] | 2026-12-11 | ETU001944 |
| Création d'un prêt groupé avec plusieurs livres | [x] | 2026-12-11 | ETU001944 |
| Titre et auteur copiés dans la ligne du prêt (pas de prix en bibliothèque) | [x] | 2026-12-11 | ETU001944 |
| Nombre de livres calculé à partir des lignes du prêt (pas de total financier) | [x] | 2026-12-11 | ETU001944 |
| Statuts de prêt (`en_cours`, `termine`, `annule`) et transitions contrôlées | [x] | 2026-12-11 | ETU001944 |
| Liste et détail d'un prêt avec le client et les livres empruntés | [x] | 2026-12-11 | ETU001944 |
| Un utilisateur ne consulte et ne crée que ses propres emprunts | [x] | 2026-12-11 | ETU001944 |
| Annulation d'un prêt par le gestionnaire (livres remis en stock) | [x] | 2026-12-11 | ETU001944 |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**

Le total financier ne s'applique pas à une bibliothèque qui prête ses ouvrages.
Le résumé compte les lignes du groupe dans `emprunts` pour afficher le nombre de livres.
Le titre et l'auteur sont copiés afin que l'historique reste lisible si le catalogue change.

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**

Sur une base SQLite de test en mémoire, le compte propriétaire obtient le prêt et un autre compte n'obtient aucun résultat. La route du détail applique ce filtre et répond en 404 si le prêt n'appartient pas à l'utilisateur.

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur les listes de livres, clients et prêts (côté serveur) | [x] | 2026-12-11 | les deux |
| Recherche textuelle avec délai de déclenchement de 400 ms | [x] | 2026-12-11 | ETU001944 |
| Filtres (statut, date, catégorie) | [x] | 2026-12-11 | les deux |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 2026-12-11 | les deux |
| Message clair quand aucun résultat ne correspond | [x] | 2026-12-11 | les deux |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**

Le formulaire GET met la recherche et les filtres de livres ou de prêts dans l'adresse.
Le contrôleur lit ces paramètres, valide les dates et ajoute des conditions SQL avec paramètres liés.
`paginer()` applique le tri autorisé, le nombre de lignes et l'offset ; les liens gardent les critères de l'adresse.

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** 10 000 livres en SQLite mémoire ; décompte et chargement de 5 lignes en 0,007 s sur cet environnement.

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie non sensible conservée après une erreur (les mots de passe sont effacés)
- [x] Protection contre le double envoi (bouton désactivé à la première soumission)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Client | Nom et prénom obligatoires ; téléphone facultatif, 8–20 chiffres, espaces ou `+` | Obligatoire / format du téléphone |
| Livre | Titre et auteur obligatoires ; catégorie existante ; stock entier de 0 à 1000 | Erreur affichée près du champ concerné |
| Catégorie | Nom non vide et unique | Nom vide ou déjà utilisé |
| Profil | E-mail valide et unique ; mot de passe actuel requis pour changement sensible ; nouveau mot de passe ≥ 8 caractères ; nom/prénom requis ; téléphone au format client | Adresse invalide/indisponible, mot de passe incorrect ou règle du champ |
| Inscription | Nom/prénom requis ; e-mail valide et unique ; mot de passe ≥ 8 caractères | Erreur près du champ invalide |
| Connexion | E-mail valide ; mot de passe vérifié ; maximum 5 tentatives sur 15 minutes ; e-mail vérifié | Identifiants génériques, limitation ou e-mail non vérifié |
| Mot de passe oublié | E-mail au format valide ; réponse identique pour compte connu ou inconnu | Adresse e-mail invalide |
| Réinitialisation | Jeton valide et non expiré ; mot de passe ≥ 8 caractères | Lien invalide/expiré ou mot de passe trop court |
| Prêt groupé | Client actif ; aucun impayé ; au moins un livre disponible, sans doublon | Erreur près du client ou de la sélection des livres |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `supprime_le` présent sur les livres et les clients
- [x] La suppression normale remplit `supprime_le` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées documentée

**Règle choisie pour les données liées et justification :**

La suppression logique est refusée tant qu'un emprunt est en cours ou qu'une pénalité reste impayée. La suppression définitive est refusée dès qu'un emprunt historique existe. Aucune cascade n'est appliquée : les références et l'historique de prêt restent intacts.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Prêts créés aujourd'hui | [x] | 2026-12-11 | ETU004200 |
| Pénalités encaissées (Ar) | [x] | 2026-12-11 | ETU001944 |
| Prêts en cours | [x] | 2026-12-11 | ETU004200 |
| Choix de la période (7, 30 ou 365 jours) | [x] | 2026-12-08 | ETU004200 |
| Graphique d'évolution adapté à la donnée | [x] | 2026-12-11 | ETU001944 |
| Totaux identiques à ceux des listes et de leurs détails | [x] | 2026-12-11 | les deux |

**Type de graphique choisi et justification :** Histogramme chronologique : prêts par jour pour 7/30 jours, par mois pour 365 jours. Les barres rendent les variations du nombre de prêts faciles à comparer.

**Requête SQL principale du tableau de bord (à coller) :**

```sql
SELECT strftime(?, date_emprunt) AS periode, COUNT(*) AS total
FROM emprunts_groupes
WHERE date(date_emprunt) >= date(?) AND statut <> 'annule'
GROUP BY periode
ORDER BY periode;
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [x] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [x] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** Une requête de profil incluant `role=administrateur` a modifié le nom et le mot de passe avec l'ancien mot de passe valide ; le rôle est resté `utilisateur`.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [x] Fil d'Ariane sur les écrans de détail et de formulaire
- [x] Retour arrière et rafraîchissement sans perte de contexte
- [x] Message de succès et d'erreur après chaque action
- [x] Indicateur de chargement ou retour visuel après une action
- [x] État « liste vide » avec consigne
- [x] Aucune trace technique affichée à l'utilisateur
- [x] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans et navigation vérifiés :** En complément des requêtes HTTP locales, le binôme a testé manuellement le retour arrière et le rafraîchissement ; la page filtrée conserve son contexte et aucun problème n'a été signalé.

---

## Étape 9 : Design finalisé

- [x] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [x] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [x] Contraste du texte vérifié avec un calculateur Python (texte courant/fond : 13,04:1)
- [x] Affichage correct sur téléphone
- [x] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Charte retenue :** Logo typographique « 📚 Ma Librairie » ; brun `#4e2f1d` en couleur principale, or `#c9a227` en accent, fond crème `#f6efe2`. Les messages indiquent « Succès » ou « Erreur » en toutes lettres et gardent un repère visuel. Le texte courant `#33241a` sur le fond `#f6efe2` donne 13,04:1 selon la formule de contraste WCAG.

**Remarques des essais :** Le binôme confirme que l'affichage sur téléphone est correct et qu'une personne extérieure a réalisé le parcours de prise d'un livre sans problème signalé.

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Maquettes et charte ajoutées au dépôt
- [x] Note de recherche rédigée avec des sources et relue par le binôme

**Scénario de démonstration réalisé sans erreur :**

- [x] S'inscrire, puis se connecter
- [x] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [x] Créer une commande de deux lignes pour ce client
- [x] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [x] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [x] Confirmer la suppression d’un client ayant un prêt actif et vérifier le refus prévu par la règle des données liées
- [x] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [x] Changer son mot de passe en saisissant l'ancien

**Résultat des essais :** Scénarios HTTP réalisés sur une copie et une base temporaires. Le compte de test s’est inscrit, a vérifié son adresse et s’est connecté ; le formulaire client a signalé les champs invalides avant la création ; un prêt de deux livres a été créé, filtré, trié et ouvert. Le compte d’un autre utilisateur a reçu une 404. La suppression du client lié à un prêt actif a été refusée comme prévu. Le tableau affiche 2 prêts en cours, comme la liste ; un changement de mot de passe a refusé l’ancien et accepté le nouveau. Le binôme confirme aussi que le retour arrière, le rafraîchissement, l’affichage téléphone et l’essai par une personne extérieure ont réussi.

**Dernier commit fonctionnel contrôlé :** `a169171` ; le compte rendu est commité séparément.

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| Étape 1 | Codex | Vérifier les tables, la liste, le détail et les droits du catalogue de livres. | Lecture de `schema.sql`, des routes, des vues et de l’historique Git. | Suivi complété selon le modèle bibliothèque ; aucune modification de code. |
| Étape 2 | Codex | Ajouter un parent aux emprunts pour permettre plusieurs livres par prêt. | Schéma chargé dans SQLite temporaire ; le binôme a confirmé le parcours manuel de prêt groupé. | Table `emprunts_groupes` et lien facultatif depuis chaque ligne d’emprunt ; aucun prix ajouté. |
| Étape 2 | Codex | Enregistrer plusieurs livres dans un même prêt avec mise à jour transactionnelle du stock. | Test SQLite : lot de deux créé, lot avec un livre épuisé annulé sans perte de stock ; parcours manuel vérifié par le binôme. | Route unique ou groupée commune ; chaque ligne est enregistrée avec son groupe et sa date de retour. |
| Étape 2 | Codex | Ajouter l’écran de sélection de plusieurs livres pour un emprunt. | Syntaxe PHP vérifiée et formulaire testé manuellement par le binôme, sans problème signalé. | Formulaire avec choix du client pour le gestionnaire et cases à cocher pour les livres. |
| Étape 2 | Codex | Conserver les informations du livre au moment du prêt. | Test du service en SQLite en mémoire : `Sapiens` et `Yuval Noah Harari` sont copiés ; le binôme a vérifié le parcours dans le navigateur. | Ajout des instantanés titre/auteur sur la ligne d’emprunt ; aucun prix monétaire. |
| Étape 2 | Codex | Adapter les données de démonstration aux prêts groupés. | `schema.sql` et `seed.sql` chargés dans SQLite en mémoire ; le groupe de démonstration contient deux livres. | Un groupe de prêt et deux lignes d’emprunt initialisés ensemble. |
| Étape 2 | Codex | Afficher la liste des prêts groupés et leur détail avec les livres. | `php -l` valide ; test SQL en mémoire : le propriétaire voit 1 prêt, un autre compte n'en voit aucun. | Liste regroupée par client, détail protégé par propriétaire et instantanés titre/auteur affichés. |
| Étape 2 | Codex | Terminer le groupe au dernier retour de livre. | `php -l` valide ; requête testée sur le jeu seed en SQLite en mémoire. | Le groupe reste en cours tant qu'une ligne n'est pas rendue, puis passe à `termine`. |
| Étape 2 | Codex | Ajouter l’annulation d’un prêt groupé par un gestionnaire. | `php -l` valide ; scénario SQLite en mémoire confirme le retour du stock et le statut `annule`. | Action réservée à la gestion, protégée par CSRF et journalisée. |
| Étape 3 | Codex | Déclencher les recherches livres/clients après une pause de saisie. | Vues PHP valides ; saisie et conservation du contexte vérifiées manuellement par le binôme. | Délai de 400 ms ajouté ; la soumission manuelle reste disponible. |
| Étape 3 | Codex | Ajouter un filtre de dates aux prêts et conserver l’état sélectionné. | `php -l` valide ; requête de plage testée sur SQLite en mémoire. | Dates validées côté serveur, période appliquée à la liste et état gardé dans l’URL. |
| Étape 4 | Codex | Afficher les erreurs client près du champ concerné. | Erreurs nom/téléphone vérifiées avec une soumission invalide simulée ; saisie du prénom conservée. | Messages associés aux champs et téléphone avec le même format HTML/serveur. |
| Étape 4 | Codex | Afficher les erreurs du formulaire livre près du champ concerné. | Soumission invalide simulée : stock/catégorie signalés et titre réaffiché ; PHP lint valide. | Contrôles côté serveur associés aux champs et saisie non sensible conservée. |
| Étape 4 | Codex | Afficher les erreurs du profil près des champs et valider le téléphone côté serveur. | Soumission invalide simulée : erreurs email/mot de passe/nom/téléphone associées ; nom et langue conservés. | Règles du profil alignées avec le formulaire ; aucun mot de passe conservé. |
| Étape 4 | Codex | Afficher les erreurs de l’inscription près des champs. | Soumission simulée : e-mail et mot de passe en erreur, nom conservé, secret non réaffiché. | Erreurs associées à leurs champs et messages accessibles. |
| Étape 4 | Codex | Afficher les erreurs de connexion sans révéler si le compte existe. | Connexion simulée avec mauvais mot de passe : message générique, e-mail conservé, secret masqué. | Validation e-mail côté serveur et message associé au mot de passe. |
| Étape 4 | Codex | Afficher l’erreur de réinitialisation près du mot de passe. | Mot de passe trop court simulé : erreur affichée, valeur secrète non conservée. | Le mot de passe invalide n’est jamais réaffiché dans le formulaire. |
| Étape 4 | Codex | Valider l’e-mail de demande de réinitialisation et conserver la saisie invalide. | E-mail mal formé simulé : erreur affichée près du champ et valeur conservée. | La réponse reste identique pour une adresse valide connue ou inconnue. |
| Étape 4 | Codex | Réafficher les erreurs du prêt groupé près de la sélection et garder les choix. | Livre épuisé simulé : message près de la liste, choix réaffichés et livre indisponible désactivé. | La sélection est rendue de nouveau sans créer de prêt partiel. |
| Étape 4 | Codex | Rattacher les erreurs de création de catégorie au champ concerné. | PHP lint valide ; erreur d’un nom vide ou déjà utilisé conservée pour affichage après redirection. | Le nom invalide est réaffiché et le champ reçoit `aria-invalid`. |
| Étape 6 | Codex | Ajouter le nombre de prêts créés aujourd’hui au tableau de bord. | `php -l` valide ; indicateur et liste filtrée concordent sur SQLite en mémoire. | Compte les groupes de prêt et lie vers la liste de la même journée. |
| Étape 6 | Codex | Remplacer le chiffre d’affaires par les pénalités encaissées et fournir leur filtre. | `php -l` valide ; somme et liste testées sur SQLite en mémoire (1 500 Ar, 1 groupe). | Ajout de l’état « pénalités payées » et lien depuis l’indicateur. |
| Étape 6 | Codex | Compter les prêts en cours au même niveau que la liste. | `php -l` valide ; compteur et liste égalent chacun 1 groupe dans le jeu seed. | Le tableau compte les groupes, pas les livres individuels. |
| Étape 6 | Codex | Remplacer les prêts par catégorie par une évolution temporelle. | PHP lint valide ; requêtes SQLite vérifiées sur 7 et 365 jours, groupes annulés exclus. | Barres par jour ou mois selon la période sélectionnée. |
| Étape 6 | Codex | Aligner l’indicateur de retard sur les groupes affichés par la liste. | `php -l` valide ; compteur et liste indiquent 1 groupe de retard, ses 2 lignes restent visibles au détail. | Le tableau compte les prêts groupés plutôt que chaque livre en retard. |
| Étape 8 | Codex | Ajouter une consigne et une action dans les listes vides. | `php -l` valide sur les vues clients, livres et prêts. | L’état vide propose d’ajuster les filtres, créer un élément ou revenir au catalogue. |
| Étape 8 | Codex | Ajouter un fil d’Ariane au formulaire de prêt et à la confirmation de suppression. | `php -l` valide sur les contrôleurs concernés. | Liens vers la liste et le détail source ajoutés ; les pages gardent l’accueil comme racine. |
| Prérequis | Codex | Corriger le lancement documenté du projet, qui référençait une configuration absente. | `php -l` valide ; chemin de la configuration comparé à `public/index.php` et `sql/init.php`. | Ajout de `config.example.php` et précision que la réinitialisation remplace la base. |
| Étape 8 | Codex | Vérifier le retour HTTP après connexion, l’accès aux emprunts et le rechargement d’une liste filtrée. | Sur copie et base temporaires : connexion 302, liste et formulaire 200, filtre chargé deux fois en 200 ; le binôme a ensuite validé manuellement le retour navigateur. | Aucun changement de code ; résultats HTTP et essai manuel consignés. |
| Étape 9 | Codex | Décrire la charte et améliorer l’affichage étroit. | Contraste calculé en Python (13,04:1), règles CSS relues et affichage sur téléphone confirmé par le binôme. | Charte notée dans le suivi et règles CSS ajoutées pour navigation, formulaires et tableaux. |
| Étape 10 | Codex | Préparer une maquette basse fidélité des écrans principaux. | Écrans comparés aux routes et vues existantes ; le binôme a confirmé l'affichage sur mobile. | Ajout des vues catalogue, prêt groupé, détail et tableau de bord dans `maquette/ecrans.md`. |
| Étape 10 | Codex | Résumer les recherches sur FlightPHP, les requêtes PDO et les clés étrangères SQLite. | Sources officielles consultées et comparées à l'application ; le binôme a confirmé sa relecture. | Note rédigée avec les liens dans `avancement/Note-recherche-niveau2.md`. |
| Étape 10 | Codex | Vérifier le scénario de démonstration du jalon sur une copie temporaire. | Requêtes HTTP locales pour inscription, formulaires, prêt groupé, droits, suppression liée, tableau et changement de mot de passe ; parcours manuel confirmé par le binôme. | Les résultats sont consignés dans le compte rendu. |
| Prérequis | Codex | Refaire les contrôles de base sur une copie locale. | Inscription/vérification/connexion/déconnexion en 302 ; clients 200/302 ; route administrateur en 403 pour un utilisateur ; initialisation temporaire réussie. | Aucun changement de code ; essais isolés documentés dans les prérequis et le jalon. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Un test provisoire a pris `lastInsertId()` pour l’identifiant du groupe de prêt. La création ajoute aussi des lignes ensuite, donc cet identifiant pointait sur une ligne. Le contrôle a révélé l’erreur ; le scénario a été corrigé en retrouvant le groupe par sa requête, sans modifier le code de l’application.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

On a compris qu'un formulaire ne communique pas directement avec la base. Il envoie ses valeurs à une route ; le contrôleur vérifie les droits et les données, puis passe les valeurs à PDO dans une requête préparée. Flight affiche ensuite la vue qui correspond au résultat.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 2026-12-11 | Non chronométrée | Parcours HTTP, navigation arrière/rafraîchissement, affichage téléphone et essai extérieur confirmés sans problème ; note de recherche relue. | Aucun élément de cette fiche. | Aucun blocage signalé. |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU004200, Rindra833) | Catalogue et suppression logique, indicateurs du tableau de bord, profil, configuration de démarrage, charte et maquettes. |
| Membre 2 (ETU001944, hasner-john) | Emprunts groupés, recherche et filtres, formulaires, graphique du tableau de bord, listes vides, styles mobiles et note de recherche. |

---

## Bilan du binôme

**Points réussis :** On a réussi à gérer les livres et les prêts groupés sans perdre l'historique des titres empruntés. Le stock est mis à jour correctement, les filtres et le tableau de bord fonctionnent, et les essais sur ordinateur et téléphone n'ont pas révélé de problème. Le test par une personne extérieure s'est aussi bien passé.

**Difficultés principales du projet :** Il a fallu adapter un modèle de commande à une bibliothèque, où un prêt peut contenir plusieurs livres et où il n'y a pas de prix à calculer. On a aussi fait attention à garder le stock et l'historique cohérents, tout en testant sur une copie de la base.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** On a appris à suivre une action du début à la fin : le formulaire envoie les données, la route appelle le contrôleur, puis celui-ci vérifie les valeurs avant de mettre à jour SQLite. Les requêtes préparées nous aident à transmettre les valeurs sans les coller directement dans le SQL.

**Points à reprendre avec l'enseignant :** On n'a pas rencontré de blocage pendant les tests. On aimerait avoir un avis sur la façon dont on conserve l'historique d'un prêt lorsqu'un livre ou un client est supprimé.

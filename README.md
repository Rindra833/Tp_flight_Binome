# Gestion_Bibliothèque (FlightPHP + SQLite)

1. Installer les dépendances : `composer install`
2. Créer la configuration locale : `cp app/config/config.example.php app/config/config.php`
3. Pour créer ou recréer la base de démonstration : `php sql/init.php`
4. Lancer le serveur : `php -S localhost:8000 -t public`

**Attention :** `php sql/init.php` remplace la base SQLite existante par les données de démonstration. Ne le relancez pas si vous voulez conserver vos données.

Comptes de démonstration (mot de passe demo1234) : admin@demo.mg, gestion@demo.mg, rabe@demo.mg
Les e-mails (vérification, mot de passe oublié) sont écrits dans storage/emails.log.

## Fonctions disponibles

- Comptes avec vérification d’adresse, changement d’adresse confirmé et réinitialisation de mot de passe à lien temporaire.
- Catalogue, corbeille/restauration, prêts groupés, historique de statut et pénalités.
- Tableau de bord avec alertes de retard et de stock bas (seuil : 2 exemplaires).
- Préférences de langue (français/anglais pour les libellés principaux) et d’alertes de retard.
- Journal d’audit consultable par un administrateur.
- Sur les créations de clients, livres et prêts, le formulaire peut être renvoyé après une perte de connexion sans créer de doublon.
- API de lecture du catalogue en versions v1 et v2 ; voir [`docs/API.md`](docs/API.md).

## Vérifications et limites restantes

Les parcours serveur et SQLite ont été vérifiés sur des bases temporaires. Le binôme a ensuite confirmé les essais manuels sur ordinateur et téléphone, le retour/rafraîchissement, le test par une personne extérieure et la coupure réseau sans anomalie signalée. L’envoi des e-mails est simulé dans un fichier local ; aucune livraison réelle n’est configurée. La traduction anglaise couvre les libellés principaux du menu, pas l’ensemble des pages.

Après une modification du schéma, recréez la base de démonstration avec `php sql/init.php` (cette commande efface les données locales existantes).

## Vérification et réinitialisation des e-mails

L’envoi d’e-mail est simulé : les liens d’inscription, de confirmation d’adresse et de réinitialisation sont écrits dans `storage/emails.log`. Ce fichier est ignoré par Git, car il contient des liens à usage unique. Une adresse doit être vérifiée avant la connexion. Lors d’un changement d’adresse depuis le profil, l’ancienne reste active jusqu’à la confirmation de la nouvelle.

Un lien de réinitialisation expire après une heure. Trois demandes par adresse sur une heure sont autorisées ; la réponse reste identique que le compte existe ou non. Les administrateurs peuvent consulter le journal d’audit dans `/admin/journal`. L’historique des statuts d’un prêt se trouve dans son écran de détail.

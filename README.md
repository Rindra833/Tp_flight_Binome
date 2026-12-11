# Gestion_Bibliothèque (FlightPHP + SQLite)

1. Installer les dépendances : `composer install`
2. Créer la configuration locale : `cp app/config/config.example.php app/config/config.php`
3. Pour créer ou recréer la base de démonstration : `php sql/init.php`
4. Lancer le serveur : `php -S localhost:8000 -t public`

**Attention :** `php sql/init.php` remplace la base SQLite existante par les données de démonstration. Ne le relancez pas si vous voulez conserver vos données.

Comptes de démonstration (mot de passe demo1234) : admin@demo.mg, gestion@demo.mg, rabe@demo.mg
Les e-mails (vérification, mot de passe oublié) sont écrits dans storage/emails.log.

## Vérification et réinitialisation des e-mails

L’envoi d’e-mail est simulé : les liens d’inscription, de confirmation d’adresse et de réinitialisation sont écrits dans `storage/emails.log`. Ce fichier est ignoré par Git, car il contient des liens à usage unique. Une adresse doit être vérifiée avant la connexion. Lors d’un changement d’adresse depuis le profil, l’ancienne reste active jusqu’à la confirmation de la nouvelle.

Un lien de réinitialisation expire après une heure. Trois demandes par adresse sur une heure sont autorisées ; la réponse reste identique que le compte existe ou non. Les administrateurs peuvent consulter le journal d’audit dans `/admin/journal`. L’historique des statuts d’un prêt se trouve dans son écran de détail.

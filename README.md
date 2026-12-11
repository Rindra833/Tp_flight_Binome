# Gestion_Bibliothèque (FlightPHP + SQLite)

1. Installer les dépendances : `composer install`
2. Créer la configuration locale : `cp app/config/config.example.php app/config/config.php`
3. Pour créer ou recréer la base de démonstration : `php sql/init.php`
4. Lancer le serveur : `php -S localhost:8000 -t public`

**Attention :** `php sql/init.php` remplace la base SQLite existante par les données de démonstration. Ne le relancez pas si vous voulez conserver vos données.

Comptes de démonstration (mot de passe demo1234) : admin@demo.mg, gestion@demo.mg, rabe@demo.mg
Les e-mails (vérification, mot de passe oublié) sont écrits dans storage/emails.log.

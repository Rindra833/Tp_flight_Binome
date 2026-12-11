# Note de recherche — routes et données de la bibliothèque

**Projet :** Gestion_Bibliothèque — FlightPHP et SQLite  
**Consultation des sources :** 11 décembre 2026

## 1. Une requête traverse la route, le contrôleur et la vue

Le navigateur envoie une méthode HTTP et une adresse. Flight associe cette paire à une route, puis exécute sa fonction. Dans ce projet, les contrôleurs vérifient les droits et traitent les données avant de demander à Flight d’afficher une vue. Par exemple, `GET /emprunts` appelle la route de liste, qui filtre les prêts selon le rôle et les critères d’adresse.

Ce découpage permet de repérer où se trouvent le routage (`public/index.php` et les fichiers de `app/controllers`), le rendu (`app/views`) et les règles communes (`app/helpers.php`).

## 2. Les valeurs SQL sont transmises comme paramètres

Les formulaires et les paramètres d’adresse ne doivent pas être collés directement dans le texte SQL. PDO permet de préparer une requête, puis de lui passer les valeurs séparément. Le helper `q()` applique cette règle aux requêtes du projet. Les noms de colonnes de tri ne sont pas des valeurs SQL paramétrables : `paginer()` choisit donc parmi une liste blanche de colonnes autorisées.

## 3. Les relations et les emprunts doivent rester cohérents

Les clés étrangères décrivent les liens entre clients, livres et prêts. SQLite doit activer leur contrôle sur chaque connexion ; `public/index.php` applique `PRAGMA foreign_keys = ON`. La création d’un prêt groupé met à jour le stock et ajoute plusieurs lignes : ces opérations sont exécutées dans une transaction afin d’annuler l’ensemble si un livre n’est plus disponible.

## Sources consultées

- FlightPHP, « Routing », documentation v3 : <https://docs.flightphp.com/en/v3/learn/routing>
- PHP, « PDO::prepare » : <https://www.php.net/manual/en/pdo.prepare.php>
- SQLite, « Foreign Key Support » : <https://www.sqlite.org/foreignkeys.html>

Les explications sont reliées aux choix du projet. Le binôme les a relues et s'appuie sur ces exemples pour expliquer le fonctionnement de l'application.

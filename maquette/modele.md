# Modèle de données actuel

Ce diagramme complète `modele.png` avec les tables ajoutées pour les préférences, la sécurité, l'historique des prêts et la reprise après envoi.

```mermaid
erDiagram
    UTILISATEURS ||--o| PREFERENCES_UTILISATEUR : configure
    UTILISATEURS ||--o| CLIENTS : possede
    UTILISATEURS ||--o{ JOURNAL : agit
    UTILISATEURS ||--o{ AUDIT_LOGS : agit
    UTILISATEURS ||--o{ HISTORIQUE_STATUTS_EMPRUNTS : modifie
    CLIENTS ||--o{ EMPRUNTS_GROUPES : recoit
    EMPRUNTS_GROUPES ||--o{ EMPRUNTS : contient
    EMPRUNTS_GROUPES ||--o{ HISTORIQUE_STATUTS_EMPRUNTS : historise
    CATEGORIES ||--o{ LIVRES : classe
    LIVRES ||--o{ EMPRUNTS : concerne
    EMPRUNTS ||--o| PENALITES : peut_generer

    UTILISATEURS {
        int id PK
        string email UK
        string role
        datetime email_verifie_le
        string email_en_attente
    }
    PREFERENCES_UTILISATEUR {
        int utilisateur_id PK, FK
        string langue
        boolean notifications
    }
    CLIENTS {
        int id PK
        int utilisateur_id FK
        string requete_id UK
        string nom
        string prenom
        datetime supprime_le
    }
    CATEGORIES {
        int id PK
        string nom UK
    }
    LIVRES {
        int id PK
        int categorie_id FK
        string requete_id UK
        string titre
        string auteur
        int stock
        datetime supprime_le
    }
    EMPRUNTS_GROUPES {
        int id PK
        int client_id FK
        string requete_id UK
        date date_emprunt
        string statut
    }
    EMPRUNTS {
        int id PK
        int groupe_id FK
        int client_id FK
        int livre_id FK
        date date_retour_prevue
        date date_retour
    }
    HISTORIQUE_STATUTS_EMPRUNTS {
        int id PK
        int groupe_id FK
        int utilisateur_id FK
        string ancien_statut
        string nouveau_statut
        datetime cree_le
    }
    PENALITES {
        int id PK
        int emprunt_id FK
        int montant
        datetime payee_le
    }
    JOURNAL {
        int id PK
        int utilisateur_id FK
        string action
        datetime cree_le
    }
    AUDIT_LOGS {
        int id PK
        int utilisateur_id FK
        string action
        string cible_type
        int cible_id
        datetime cree_le
    }
```

`tentatives` et `demandes_reinitialisation` sont des tables techniques sans clé étrangère : elles gardent respectivement les compteurs de connexion et les empreintes d'e-mail pour la limite des demandes de réinitialisation.

PRAGMA foreign_keys = ON;

CREATE TABLE utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'utilisateur'
        CHECK (role IN ('utilisateur', 'gestionnaire', 'administrateur')),
    email_verifie_le TEXT,
    email_en_attente TEXT,
    jeton TEXT,
    jeton_expire_le TEXT
);

CREATE UNIQUE INDEX idx_utilisateurs_email_en_attente
    ON utilisateurs (email_en_attente) WHERE email_en_attente IS NOT NULL;

CREATE TABLE preferences_utilisateur (
    utilisateur_id INTEGER PRIMARY KEY REFERENCES utilisateurs(id) ON DELETE CASCADE,
    langue TEXT NOT NULL DEFAULT 'fr' CHECK (langue IN ('fr', 'en')),
    notifications INTEGER NOT NULL DEFAULT 1 CHECK (notifications IN (0, 1))
);

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    requete_id TEXT UNIQUE,
    utilisateur_id INTEGER UNIQUE REFERENCES utilisateurs(id),
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    telephone TEXT,
    supprime_le TEXT
);

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE livres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    requete_id TEXT UNIQUE,
    categorie_id INTEGER NOT NULL REFERENCES categories(id),
    titre TEXT NOT NULL,
    auteur TEXT NOT NULL,
    stock INTEGER NOT NULL DEFAULT 1 CHECK (stock >= 0),
    supprime_le TEXT
);

CREATE TABLE emprunts_groupes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    requete_id TEXT UNIQUE,
    client_id INTEGER NOT NULL REFERENCES clients(id),
    date_emprunt TEXT NOT NULL DEFAULT (date('now')),
    statut TEXT NOT NULL DEFAULT 'en_cours'
        CHECK (statut IN ('en_cours', 'termine', 'annule'))
);

CREATE TABLE historique_statuts_emprunts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    groupe_id INTEGER NOT NULL REFERENCES emprunts_groupes(id),
    ancien_statut TEXT,
    nouveau_statut TEXT NOT NULL CHECK (nouveau_statut IN ('en_cours', 'termine', 'annule')),
    utilisateur_id INTEGER REFERENCES utilisateurs(id) ON DELETE SET NULL,
    cree_le TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_historique_statuts_groupe_date
    ON historique_statuts_emprunts (groupe_id, cree_le, id);

CREATE TABLE emprunts (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    groupe_id INTEGER REFERENCES emprunts_groupes(id),
    client_id INTEGER NOT NULL REFERENCES clients(id),
    livre_id INTEGER NOT NULL REFERENCES livres(id),
    titre_livre TEXT,
    auteur_livre TEXT,
    date_emprunt TEXT NOT NULL DEFAULT (date('now')),
    date_retour_prevue TEXT NOT NULL,
    date_retour TEXT
);

CREATE TABLE penalites (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    emprunt_id INTEGER NOT NULL UNIQUE REFERENCES emprunts(id),
    montant INTEGER NOT NULL CHECK (montant > 0),
    payee_le TEXT
);

CREATE TABLE journal (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER REFERENCES utilisateurs(id),
    action TEXT NOT NULL,
    cree_le TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE tentatives (
    email TEXT NOT NULL,
    cree_le INTEGER NOT NULL
);

CREATE TABLE demandes_reinitialisation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email_hash TEXT NOT NULL,
    demande_le INTEGER NOT NULL
);
CREATE INDEX idx_demandes_reinitialisation_email_temps
    ON demandes_reinitialisation (email_hash, demande_le);


CREATE TABLE audit_logs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER REFERENCES utilisateurs(id) ON DELETE SET NULL,
    action TEXT NOT NULL,
    cible_type TEXT,
    cible_id INTEGER,
    cree_le TEXT NOT NULL DEFAULT (datetime('now'))
);
CREATE INDEX idx_audit_logs_date ON audit_logs (cree_le);
CREATE INDEX idx_audit_logs_action ON audit_logs (action);
CREATE INDEX idx_audit_logs_cible ON audit_logs (cible_type, cible_id);

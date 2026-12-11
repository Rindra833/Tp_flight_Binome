-- Comptes de démonstration, mot de passe : demo1234
INSERT INTO utilisateurs (email, mot_de_passe, role) VALUES
('admin@demo.mg', '$2y$10$6zXqzoMUGQi7zj4nLDVAeePlgBioL1DkQlgn0p98MvE2JlDb94z9i', 'administrateur'),
('gestion@demo.mg', '$2y$10$6zXqzoMUGQi7zj4nLDVAeePlgBioL1DkQlgn0p98MvE2JlDb94z9i', 'gestionnaire'),
('rabe@demo.mg', '$2y$10$6zXqzoMUGQi7zj4nLDVAeePlgBioL1DkQlgn0p98MvE2JlDb94z9i', 'utilisateur');

UPDATE utilisateurs SET email_verifie_le = datetime('now');
INSERT INTO preferences_utilisateur (utilisateur_id, langue, notifications)
SELECT id, 'fr', 1 FROM utilisateurs;

INSERT INTO clients (utilisateur_id, nom, prenom, telephone) VALUES
(3, 'Rabe', 'Jean', '0340000001'),
(NULL, 'Rasoa', 'Marie', '0340000002');

INSERT INTO categories (nom) VALUES ('Roman'), ('Informatique'), ('Histoire');

INSERT INTO livres (categorie_id, titre, auteur, stock) VALUES
(1, 'Les Misérables', 'Victor Hugo', 2),
(2, 'Clean Code', 'Robert C. Martin', 1),
(3, 'Sapiens', 'Yuval Noah Harari', 3);

INSERT INTO emprunts_groupes (id, client_id, date_emprunt) VALUES
(1, 1, date('now', '-20 days'));

INSERT INTO emprunts (groupe_id, client_id, livre_id, titre_livre, auteur_livre, date_emprunt, date_retour_prevue)
SELECT 1, 1, id, titre, auteur, date('now', '-20 days'), date('now', '-6 days')
FROM livres WHERE id IN (1, 2);
UPDATE livres SET stock = stock - 1 WHERE id IN (1, 2);

INSERT INTO historique_statuts_emprunts (groupe_id, ancien_statut, nouveau_statut, utilisateur_id)
VALUES (1, NULL, 'en_cours', NULL);

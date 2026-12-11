<?php
Flight::route('GET /', function () {
    vue('accueil', 'Accueil');
});

Flight::route('GET|POST /inscription', function () {
    if (moi()) aller('/');
    $erreurs = [];
    if (Flight::request()->method === 'POST') {
        $email = strtolower(post('email'));
        if (post('nom') === '') $erreurs['nom'] = 'Le nom est obligatoire.';
        if (post('prenom') === '') $erreurs['prenom'] = 'Le prénom est obligatoire.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs['email'] = 'Adresse e-mail invalide.';
        foreach (erreurs_mot_de_passe((string) ($_POST['mot_de_passe'] ?? '')) as $message) $erreurs['mot_de_passe'] = $message;
        if (!$erreurs && q('SELECT 1 FROM utilisateurs WHERE email = ? OR email_en_attente = ?', [$email, $email])->fetch()) {
            $erreurs['email'] = 'Inscription impossible avec ces informations.';
        }
        if (!$erreurs) {
            q('INSERT INTO utilisateurs (email, mot_de_passe) VALUES (?, ?)', [$email, password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT)]);
            $id = (int) Flight::db()->lastInsertId();
            q('INSERT INTO clients (utilisateur_id, nom, prenom) VALUES (?, ?, ?)', [$id, post('nom'), post('prenom')]);
            q("INSERT INTO preferences_utilisateur (utilisateur_id, langue, notifications) VALUES (?, 'fr', 1)", [$id]);
            envoyer_lien($id, $email, '/verifier');
            aller('/connexion', 'Compte créé. Ouvrez le lien de vérification (storage/emails.log).');
        }
    }
    vue('auth/inscription', 'Inscription', compact('erreurs'));
});

Flight::route('GET /verifier', function () {
    $u = par_jeton('/verifier', get('jeton')) ?? aller('/connexion', 'Lien invalide ou expiré.', 'erreur');
    q("UPDATE utilisateurs SET email_verifie_le = datetime('now'), jeton = NULL WHERE id = ?", [$u['id']]);
    journal_audit('adresse e-mail vérifiée', 'utilisateur', (int) $u['id']);
    aller('/connexion', 'Adresse vérifiée.');
});

Flight::route('GET /verifier-nouvelle-adresse', function () {
    $u = par_jeton('/verifier-nouvelle-adresse', get('jeton'));
    if (!$u || !$u['email_en_attente']) aller('/connexion', 'Lien invalide ou expiré.', 'erreur');
    $occupee = q('SELECT 1 FROM utilisateurs WHERE email = ? AND id <> ?', [$u['email_en_attente'], $u['id']])->fetch();
    if ($occupee) aller('/connexion', 'Cette adresse ne peut plus être utilisée.', 'erreur');
    $n = q("UPDATE utilisateurs SET email = email_en_attente, email_en_attente = NULL,
            email_verifie_le = datetime('now'), jeton = NULL, jeton_expire_le = NULL
            WHERE id = ? AND email_en_attente IS NOT NULL", [$u['id']])->rowCount();
    if (!$n) aller('/connexion', 'Lien invalide ou expiré.', 'erreur');
    journal_audit('nouvelle adresse e-mail vérifiée', 'utilisateur', (int) $u['id']);
    aller('/connexion', 'Nouvelle adresse vérifiée.');
});

Flight::route('GET|POST /connexion', function () {
    if (moi()) aller('/');
    $erreurs = [];
    if (Flight::request()->method === 'POST') {
        $email = strtolower(post('email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            journal_audit('échec de connexion');
            $erreurs['email'] = 'Adresse e-mail invalide.';
        } else {
            $recentes = q('SELECT COUNT(*) FROM tentatives WHERE email = ? AND cree_le > ?', [$email, time() - 900])->fetchColumn();
            $u = q('SELECT * FROM utilisateurs WHERE email = ?', [$email])->fetch();
            if ($recentes >= 5) {
                $erreurs['email'] = 'Trop de tentatives. Réessayez dans 15 minutes.';
            } elseif (!$u || !password_verify((string) ($_POST['mot_de_passe'] ?? ''), $u['mot_de_passe'])) {
                q('INSERT INTO tentatives (email, cree_le) VALUES (?, ?)', [$email, time()]);
                journal_audit('échec de connexion', $u ? 'utilisateur' : null, $u ? (int) $u['id'] : null);
                $erreurs['mot_de_passe'] = 'Adresse e-mail ou mot de passe incorrect.';
            } elseif (!$u['email_verifie_le']) {
                envoyer_lien((int) $u['id'], $email, '/verifier');
                journal_audit('connexion refusée : adresse non vérifiée', 'utilisateur', (int) $u['id']);
                $erreurs['email'] = 'Adresse non vérifiée : un nouveau lien a été écrit dans storage/emails.log.';
            } else {
                q('DELETE FROM tentatives WHERE email = ?', [$email]);
                session_regenerate_id(true);
                $_SESSION['id'] = $u['id'];
                aller('/', 'Connexion réussie.');
            }
        }
    }
    vue('auth/connexion', 'Connexion', compact('erreurs'));
});

Flight::route('POST /deconnexion', function () {
    $_SESSION = [];
    session_regenerate_id(true);
    aller('/', 'Vous êtes déconnecté.');
});

Flight::route('GET|POST /oubli', function () {
    $erreurs = [];
    if (Flight::request()->method === 'POST') {
        $email = strtolower(post('email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Adresse e-mail invalide.';
        } else {
            $maintenant = time();
            $empreinteEmail = hash('sha256', $email);
            $db = Flight::db();
            $db->beginTransaction();
            try {
                q('DELETE FROM demandes_reinitialisation WHERE demande_le < ?', [$maintenant - 3600]);
                q('INSERT INTO demandes_reinitialisation (email_hash, demande_le) VALUES (?, ?)', [$empreinteEmail, $maintenant]);
                $demandes = (int) q('SELECT COUNT(*) FROM demandes_reinitialisation WHERE email_hash = ? AND demande_le >= ?',
                    [$empreinteEmail, $maintenant - 3600])->fetchColumn();
                $db->commit();
            } catch (Throwable $e) {
                if ($db->inTransaction()) $db->rollBack();
                throw $e;
            }
            if ($demandes <= 3) {
                $u = q('SELECT * FROM utilisateurs WHERE email = ?', [$email])->fetch();
                if ($u) envoyer_lien((int) $u['id'], $u['email'], '/reinitialiser');
            }
            aller('/connexion', 'Si ce compte existe, un lien a été envoyé.');
        }
    }
    vue('auth/oubli', 'Mot de passe oublié', compact('erreurs'));
});

Flight::route('GET|POST /reinitialiser', function () {
    $jeton = get('jeton');
    $u = par_jeton('/reinitialiser', $jeton) ?? aller('/oubli', 'Lien invalide ou expiré.', 'erreur');
    $erreurs = [];
    if (Flight::request()->method === 'POST') {
        foreach (erreurs_mot_de_passe((string) ($_POST['mot_de_passe'] ?? '')) as $message) $erreurs['mot_de_passe'] = $message;
        if (!$erreurs) {
            q("UPDATE utilisateurs SET mot_de_passe = ?, jeton = NULL, email_verifie_le = COALESCE(email_verifie_le, datetime('now')) WHERE id = ?",
                [password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT), $u['id']]);
            journal_audit('mot de passe réinitialisé', 'utilisateur', (int) $u['id']);
            aller('/connexion', 'Mot de passe modifié.');
        }
    }
    vue('auth/reinitialiser', 'Nouveau mot de passe', compact('erreurs'));
});

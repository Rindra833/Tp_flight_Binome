<?php
$u = moi();
$en = ($u['langue'] ?? 'fr') === 'en';
$t = fn(string $fr, string $an) => $en ? $an : $fr;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$retards = 0;
if ($u && $u['notifications'] && $u['client_id']) {
    $retards = (int) q("SELECT COUNT(*) FROM emprunts WHERE client_id = ? AND date_retour IS NULL AND date_retour_prevue < date('now')", [$u['client_id']])->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> - Bibliothèque</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<nav>
    <a href="/"><?= $t('Accueil', 'Home') ?></a>
    <a href="/livres"><?= $t('Livres', 'Books') ?></a>
    <a href="/classement"><?= $t('Classement', 'Ranking') ?></a>
    <?php if ($u): ?><a href="/emprunts"><?= $t('Emprunts', 'Loans') ?></a><?php endif ?>
    <?php if (est_gestion()): ?><a href="/clients">Clients</a><a href="/tableau-de-bord"><?= $t('Tableau de bord', 'Dashboard') ?></a><?php endif ?>
    <?php if (($u['role'] ?? '') === 'administrateur'): ?><a href="/utilisateurs"><?= $t('Utilisateurs', 'Users') ?></a><a href="/admin/journal">Journal</a><?php endif ?>
    <?php if ($u): ?>
        <a href="/profil"><?= $t('Profil', 'Profile') ?></a>
        <form method="post" action="/deconnexion"><?= champ_csrf() ?><button><?= $t('Déconnexion', 'Log out') ?></button></form>
    <?php else: ?>
        <a href="/connexion">Connexion</a><a href="/inscription">Inscription</a>
    <?php endif ?>
</nav>
<main>
    <p class="fil"><a href="/"><?= $t('Accueil', 'Home') ?></a><?php foreach ($fil as $nom => $url): ?> › <a href="<?= e($url) ?>"><?= e($nom) ?></a><?php endforeach ?> › <?= e($titre) ?></p>
    <?php if ($flash): ?><p class="message <?= e($flash[0]) ?>"><?= $flash[0] === 'erreur' ? 'Erreur : ' : 'Succès : ' ?><?= e($flash[1]) ?></p><?php endif ?>
    <?php if ($retards): ?><p class="message erreur">Attention : vous avez <?= $retards ?> livre(s) en retard.</p><?php endif ?>
    <p id="etat-reseau" class="message" role="status" aria-live="polite"></p>
    <?= $contenu ?>
</main>
<script>
// Les formulaires de création restent en place si le réseau coupe. Leur clé
// unique permet de renvoyer sans créer une deuxième fiche ou un deuxième prêt.
const etatReseau = document.getElementById('etat-reseau');
function afficherReseau() {
    etatReseau.textContent = navigator.onLine ? '' : 'Hors ligne : vos formulaires restent disponibles. Le nouvel envoi se fera au retour du réseau.';
    etatReseau.className = navigator.onLine ? 'message' : 'message erreur';
}
window.addEventListener('online', afficherReseau);
window.addEventListener('offline', afficherReseau);
afficherReseau();

document.querySelectorAll('form[data-resilient-create]').forEach(f => f.addEventListener('submit', async event => {
    event.preventDefault();
    const bouton = f.querySelector('button[type=submit], button:not([type])');
    let retour = f.querySelector('[data-retry-message]');
    if (!retour) {
        retour = document.createElement('p');
        retour.dataset.retryMessage = '1';
        retour.className = 'message erreur';
        retour.setAttribute('role', 'alert');
        f.append(retour);
    }
    if (bouton) bouton.disabled = true;
    retour.textContent = 'Envoi en cours…';
    try {
        const reponse = await fetch(f.action || location.href, {
            method: 'POST', body: new FormData(f), credentials: 'same-origin', redirect: 'follow'
        });
        if (!reponse.ok) throw new Error('HTTP ' + reponse.status);
        if (reponse.redirected) {
            location.assign(reponse.url);
        } else {
            document.open();
            document.write(await reponse.text());
            document.close();
        }
    } catch (_) {
        retour.textContent = 'Envoi non confirmé : vérifiez votre connexion puis réessayez. Le formulaire est conservé.';
        let retry = f.querySelector('[data-retry]');
        if (!retry) {
            retry = document.createElement('button');
            retry.type = 'button';
            retry.dataset.retry = '1';
            retry.textContent = 'Réessayer';
            retry.addEventListener('click', () => f.requestSubmit());
            retour.after(retry);
        }
        if (bouton) bouton.disabled = false;
    }
}));

// Chargement et blocage du double envoi des autres actions
document.querySelectorAll('form[method=post]:not([data-resilient-create])').forEach(f => f.addEventListener('submit', () => {
    const b = f.querySelector('button');
    if (b) { b.disabled = true; b.textContent = 'Envoi…'; }
}));

// Recherche déclenchée après une courte pause de saisie.
document.querySelectorAll('form[data-recherche-debounce]').forEach(f => {
    const champ = f.querySelector('input[name=recherche]');
    if (!champ) return;
    let attente;
    champ.addEventListener('input', () => {
        window.clearTimeout(attente);
        attente = window.setTimeout(() => f.requestSubmit(), 400);
    });
});
</script>
</body>
</html>

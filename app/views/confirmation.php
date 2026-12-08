<h1>Confirmer l'action</h1>
<p>Voulez-vous <strong><?= $action === 'definitif' ? 'supprimer définitivement' : e($action) ?></strong> « <?= e($nom) ?> » ?</p>
<form method="post"><?= champ_csrf() ?><button>Confirmer</button> <a href="/">Annuler</a></form>

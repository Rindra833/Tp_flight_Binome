<h1><?= e($livre['titre']) ?></h1>
<p><?= e($livre['auteur']) ?> — <?= e($livre['categorie']) ?> — <?= (int) $livre['stock'] ?> exemplaire(s) disponible(s)</p>
<p><a href="/livres">Retour à la liste</a>
<?php if (est_gestion()): ?> | <a href="/livres/<?= (int) $livre['id'] ?>/modifier">Modifier</a>
<?php if (!$livre['supprime_le']): ?> | <a href="/livres/<?= (int) $livre['id'] ?>/supprimer">Supprimer</a><?php endif ?><?php endif ?></p>
<?php if (moi() && $livre['stock'] > 0 && !$livre['supprime_le']): ?>
<form method="post" action="/livres/<?= (int) $livre['id'] ?>/emprunter" data-resilient-create><?= champ_csrf() ?>
<input type="hidden" name="requete_id" value="<?= e($requeteId) ?>">
<?php if (est_gestion()): ?><label>Client <select name="client_id">
<?php foreach ($clients as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['nom'] . ' ' . $c['prenom']) ?></option><?php endforeach ?></select></label><?php endif ?>
<button>Emprunter</button></form>
<?php endif ?>
<?php if (est_gestion()): ?><h2>Historique</h2>
<?php if (!$historique): ?><p>Aucun emprunt.</p><?php else: ?><table><tr><th>Client</th><th>Emprunté le</th><th>Rendu le</th></tr>
<?php foreach ($historique as $h): ?><tr><td><?= e($h['nom'] . ' ' . $h['prenom']) ?></td><td><?= e($h['date_emprunt']) ?></td><td><?= e($h['date_retour'] ?: 'en cours') ?></td></tr><?php endforeach ?></table><?php endif ?><?php endif ?>

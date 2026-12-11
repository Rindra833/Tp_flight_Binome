<h1>Journal des actions</h1>
<form method="get">
<label for="action">Action</label><input id="action" name="action" value="<?= e($action) ?>">
<label for="utilisateur">Utilisateur</label><select id="utilisateur" name="utilisateur"><option value="">Tous</option><?php foreach ($utilisateurs as $u): ?><option value="<?= (int) $u['id'] ?>" <?= $utilisateur === (string) $u['id'] ? 'selected' : '' ?>><?= e($u['email']) ?></option><?php endforeach ?></select>
<label for="debut">Du</label><input id="debut" type="date" name="debut" value="<?= e($debut) ?>">
<label for="fin">Au</label><input id="fin" type="date" name="fin" value="<?= e($fin) ?>">
<button>Filtrer</button> <a href="/admin/journal">Effacer</a>
</form>
<?php foreach ($erreurs as $erreur): ?><p class="message erreur" role="alert">Erreur : <?= e($erreur) ?></p><?php endforeach ?>
<?php if (!$r['lignes']): ?><p>Aucune action ne correspond aux filtres.</p><?php else: ?>
<table><thead><tr><th><?= entete_tri('date', 'Date') ?></th><th><?= entete_tri('utilisateur', 'Compte') ?></th><th><?= entete_tri('action', 'Action') ?></th><th>Cible</th></tr></thead><tbody>
<?php foreach ($r['lignes'] as $ligne): ?><tr><td><?= e($ligne['cree_le']) ?></td><td><?= e($ligne['utilisateur'] ?? 'Système / compte inconnu') ?></td><td><?= e($ligne['action']) ?></td><td><?= e($ligne['cible_type'] ? $ligne['cible_type'] . ' #' . $ligne['cible_id'] : '—') ?></td></tr><?php endforeach ?>
</tbody></table><?= pagination($r) ?>
<?php endif ?>

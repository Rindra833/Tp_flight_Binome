<h1>Utilisateurs</h1>
<p><a href="/admin/journal">Consulter le journal complet</a></p>
<table><tr><th>E-mail</th><th>Rôle</th></tr>
<?php foreach ($utilisateurs as $x): ?><tr><td><?= e($x['email']) ?></td><td><form method="post" action="/utilisateurs/<?= (int) $x['id'] ?>/role"><?= champ_csrf() ?>
<select name="role"><?php foreach (['utilisateur', 'gestionnaire', 'administrateur'] as $role): ?><option <?= $role === $x['role'] ? 'selected' : '' ?>><?= $role ?></option><?php endforeach ?></select> <button>Changer</button></form></td></tr><?php endforeach ?></table>
<h2>Journal des actions</h2>
<?php if (!$journal): ?><p>Aucune action.</p><?php else: ?><ul><?php foreach ($journal as $j): ?><li><?= e($j['cree_le'] . ' — ' . $j['action']) ?></li><?php endforeach ?></ul><?php endif ?>

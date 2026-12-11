<h1>Emprunts</h1>
<p><a href="/emprunts/nouveau">Nouvel emprunt</a></p>
<p><a href="/emprunts">Tous</a> | <a href="?etat=en_cours">En cours</a> | <a href="?etat=retard">En retard</a> | <a href="?etat=impaye">Pénalités impayées</a></p>
<?php if (!$r['lignes']): ?><p>Aucun emprunt à afficher.</p><?php else: ?>
<table>
<tr><?php if (est_gestion()): ?><?= entete_tri('client', 'Client') ?><?php endif ?><?= entete_tri('date', 'Date') . entete_tri('livres', 'Livres') . entete_tri('statut', 'Statut') ?><th>Action</th></tr>
<?php foreach ($r['lignes'] as $g): ?>
<tr>
<?php if (est_gestion()): ?><td><?= e($g['nom'] . ' ' . $g['prenom']) ?></td><?php endif ?>
<td><?= e($g['date_emprunt']) ?></td><td><?= (int) $g['nb_livres'] ?></td><td><?= e($g['statut']) ?></td>
<td><a href="/emprunts/<?= (int) $g['id'] ?>">Détail</a></td>
</tr>
<?php endforeach ?>
</table><?= pagination($r) ?><?php endif ?>

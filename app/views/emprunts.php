<h1>Emprunts</h1>
<p><a href="/emprunts/nouveau">Nouvel emprunt</a></p>
<p><a href="/emprunts">Tous</a> | <a href="?etat=en_cours">En cours</a> | <a href="?etat=retard">En retard</a> | <a href="?etat=impaye">Pénalités impayées</a></p>
<?php if (!$r['lignes']): ?><p>Aucun emprunt à afficher.</p><?php else: ?>
<table><tr><?= entete_tri('client', 'Client') . entete_tri('titre', 'Livre') . entete_tri('date', 'Retour prévu') ?><th>Rendu</th><th>Pénalité</th></tr>
<?php foreach ($r['lignes'] as $x): ?>
<tr><td><?= e($x['nom'] . ' ' . $x['prenom']) ?></td><td><?= e($x['titre']) ?></td><td><?= e($x['date_retour_prevue']) ?></td>
<td><?php if ($x['date_retour']): echo e($x['date_retour']); elseif (est_gestion()): ?><form method="post" action="/emprunts/<?= (int) $x['id'] ?>/retour"><?= champ_csrf() ?><button>Retourner</button></form><?php else: ?>en cours<?php endif ?></td>
<td><?php if (!$x['montant']): ?>-<?php else: echo e($x['montant']) . ' Ar'; if ($x['payee_le']): ?> (payée)<?php elseif (est_gestion() && $x['date_retour']): ?> <form method="post" action="/penalites/<?= (int) $x['penalite_id'] ?>/payer"><?= champ_csrf() ?><button>Payer</button></form><?php else: ?> (impayée)<?php endif; endif ?></td></tr>
<?php endforeach ?></table><?= pagination($r) ?><?php endif ?>

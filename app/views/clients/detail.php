<h1><?= e($client['prenom'] . ' ' . $client['nom']) ?></h1>
<p>Téléphone : <?= e($client['telephone'] ?: 'non renseigné') ?></p>
<p><a href="/clients">Retour à la liste</a> | <a href="/clients/<?= (int) $client['id'] ?>/modifier">Modifier</a>
<?php if (!$client['supprime_le']): ?> | <a href="/clients/<?= (int) $client['id'] ?>/supprimer">Supprimer</a><?php endif ?></p>
<h2>Historique des emprunts</h2>
<?php if (!$emprunts): ?><p>Aucun emprunt.</p><?php else: ?>
<table><tr><th>Livre</th><th>Retour prévu</th><th>Rendu le</th><th>Pénalité</th></tr>
<?php foreach ($emprunts as $x): ?>
<tr><td><?= e($x['titre']) ?></td><td><?= e($x['date_retour_prevue']) ?></td><td><?= e($x['date_retour'] ?: 'en cours') ?></td>
<td><?= $x['montant'] ? e($x['montant']) . ' Ar' . ($x['payee_le'] ? ' (payée)' : ' (impayée)') : '-' ?></td></tr>
<?php endforeach ?></table><?php endif ?>

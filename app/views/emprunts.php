<h1>Emprunts</h1>
<p><a href="/emprunts/nouveau">Nouvel emprunt</a></p>
<p><a href="<?= lien(['etat' => '', 'page' => 1]) ?>">Tous</a> | <a href="<?= lien(['etat' => 'en_cours', 'page' => 1]) ?>">En cours</a> | <a href="<?= lien(['etat' => 'retard', 'page' => 1]) ?>">En retard</a> | <a href="<?= lien(['etat' => 'impaye', 'page' => 1]) ?>">Pénalités impayées</a> | <a href="<?= lien(['etat' => 'payee', 'page' => 1]) ?>">Pénalités payées</a></p>
<form method="get" action="/emprunts">
<?php if (get('etat') !== ''): ?><input type="hidden" name="etat" value="<?= e(get('etat')) ?>"><?php endif ?>
<label>Du <input type="date" name="debut" value="<?= e($debut) ?>"></label>
<label>Au <input type="date" name="fin" value="<?= e($fin) ?>"></label>
<button>Filtrer par date</button>
</form>
<?php foreach ($erreurs as $erreur): ?><p class="message erreur">Erreur : <?= e($erreur) ?></p><?php endforeach ?>
<?php if (!$r['lignes']): ?><p>Aucun prêt ne correspond. Modifiez les filtres ou <a href="/emprunts/nouveau">créez un prêt</a>.</p><?php else: ?>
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

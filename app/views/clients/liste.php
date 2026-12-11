<h1><?= $corbeille ? 'Corbeille des clients' : 'Clients' ?></h1>
<p><a href="/clients/nouveau">Ajouter un client</a> | <a href="/clients<?= $corbeille ? '' : '?corbeille=1' ?>"><?= $corbeille ? 'Retour à la liste' : 'Corbeille' ?></a></p>
<form data-recherche-debounce><?php if ($corbeille): ?><input type="hidden" name="corbeille" value="1"><?php endif ?>
<input name="recherche" placeholder="Nom, prénom, téléphone" value="<?= e(get('recherche')) ?>"> <button>Rechercher</button></form>
<?php if (!$r['lignes']): ?><p>Aucun client ne correspond. Modifiez la recherche ou <a href="/clients/nouveau">ajoutez un client</a>.</p><?php else: ?>
<table><tr><?= entete_tri('nom', 'Nom') . entete_tri('prenom', 'Prénom') ?><th>Téléphone</th><th>Actions</th></tr>
<?php foreach ($r['lignes'] as $c): ?>
<tr><td><?= e($c['nom']) ?></td><td><?= e($c['prenom']) ?></td><td><?= e($c['telephone']) ?></td>
<td><a href="/clients/<?= (int) $c['id'] ?>">Détail</a>
<?php if ($corbeille): ?> <form method="post" action="/clients/<?= (int) $c['id'] ?>/restaurer"><?= champ_csrf() ?><button>Restaurer</button></form>
<?php if (moi()['role'] === 'administrateur'): ?> <a href="/clients/<?= (int) $c['id'] ?>/definitif">Supprimer définitivement</a><?php endif ?><?php endif ?></td></tr>
<?php endforeach ?></table><?= pagination($r) ?><?php endif ?>

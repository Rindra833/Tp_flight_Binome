<h1><?= $corbeille ? 'Corbeille des livres' : 'Livres' ?></h1>
<?php if (est_gestion()): ?>
<p><a href="/livres/nouveau">Ajouter un livre</a> | <a href="/livres<?= $corbeille ? '' : '?corbeille=1' ?>"><?= $corbeille ? 'Retour à la liste' : 'Corbeille' ?></a></p>
<form method="post" action="/categories"><?= champ_csrf() ?><label for="nouvelle-categorie">Nouvelle catégorie</label>
<input id="nouvelle-categorie" name="nom" required <?= $erreurCategorie ? 'aria-invalid="true" aria-describedby="erreur-categorie"' : '' ?> value="<?= e($ancienneCategorie) ?>">
<?php if ($erreurCategorie): ?><small id="erreur-categorie" class="erreur-champ" role="alert"><?= e($erreurCategorie) ?></small><?php endif ?>
<button>Ajouter</button></form>
<?php endif ?>
<form data-recherche-debounce><?php if ($corbeille): ?><input type="hidden" name="corbeille" value="1"><?php endif ?>
<input name="recherche" placeholder="Titre ou auteur" value="<?= e(get('recherche')) ?>">
<select name="categorie"><option value="">Toutes les catégories</option>
<?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= get('categorie') == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option><?php endforeach ?></select>
<input type="checkbox" name="disponible" value="1" <?= get('disponible') ? 'checked' : '' ?>> Disponibles
<input type="checkbox" name="stock_bas" value="1" <?= get('stock_bas') ? 'checked' : '' ?>> Stock bas (≤ <?= SEUIL_STOCK_BAS ?>)
<button>Filtrer</button></form>
<?php if (!$r['lignes']): ?><p>Aucun livre ne correspond. Modifiez la recherche ou le filtre de catégorie.
<?php if (est_gestion() && !$corbeille): ?> <a href="/livres/nouveau">Ajoutez un livre</a>.<?php endif ?>
<?php if ($corbeille): ?> <a href="/livres">Retournez au catalogue</a>.<?php endif ?></p><?php else: ?>
<table><tr><?= entete_tri('titre', 'Titre') . entete_tri('auteur', 'Auteur') . entete_tri('categorie', 'Catégorie') . entete_tri('stock', 'Stock') ?><th>Actions</th></tr>
<?php foreach ($r['lignes'] as $l): ?>
<tr><td><?= e($l['titre']) ?></td><td><?= e($l['auteur']) ?></td><td><?= e($l['categorie']) ?></td><td><?= (int) $l['stock'] ?></td>
<td><a href="/livres/<?= (int) $l['id'] ?>">Détail</a>
<?php if ($corbeille): ?> <form method="post" action="/livres/<?= (int) $l['id'] ?>/restaurer"><?= champ_csrf() ?><button>Restaurer</button></form>
<?php if (moi()['role'] === 'administrateur'): ?> <a href="/livres/<?= (int) $l['id'] ?>/definitif">Supprimer définitivement</a><?php endif ?><?php endif ?></td></tr>
<?php endforeach ?></table><?= pagination($r) ?><?php endif ?>

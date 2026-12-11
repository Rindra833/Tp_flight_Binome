<h1><?= $livre ? 'Modifier le livre' : 'Nouveau livre' ?></h1>
<form method="post" <?= $livre ? '' : 'data-resilient-create' ?>><?= champ_csrf() ?>
<?php if (!$livre): ?><input type="hidden" name="requete_id" value="<?= e($requeteId) ?>"><?php endif ?>
<label for="titre">Titre</label>
<input id="titre" name="titre" required <?= isset($erreurs['titre']) ? 'aria-invalid="true" aria-describedby="erreur-titre"' : '' ?> value="<?= e($_POST['titre'] ?? $livre['titre'] ?? '') ?>">
<?php if (isset($erreurs['titre'])): ?><small id="erreur-titre" class="erreur-champ" role="alert"><?= e($erreurs['titre']) ?></small><?php endif ?>
<label for="auteur">Auteur</label>
<input id="auteur" name="auteur" required <?= isset($erreurs['auteur']) ? 'aria-invalid="true" aria-describedby="erreur-auteur"' : '' ?> value="<?= e($_POST['auteur'] ?? $livre['auteur'] ?? '') ?>">
<?php if (isset($erreurs['auteur'])): ?><small id="erreur-auteur" class="erreur-champ" role="alert"><?= e($erreurs['auteur']) ?></small><?php endif ?>
<label for="categorie_id">Catégorie</label>
<select id="categorie_id" name="categorie_id" required <?= isset($erreurs['categorie_id']) ? 'aria-invalid="true" aria-describedby="erreur-categorie"' : '' ?>>
<option value="">Choisir une catégorie</option>
<?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= ($_POST['categorie_id'] ?? $livre['categorie_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option><?php endforeach ?></select>
<?php if (isset($erreurs['categorie_id'])): ?><small id="erreur-categorie" class="erreur-champ" role="alert"><?= e($erreurs['categorie_id']) ?></small><?php endif ?>
<label for="stock">Stock</label>
<input id="stock" type="number" min="0" max="1000" step="1" name="stock" required <?= isset($erreurs['stock']) ? 'aria-invalid="true" aria-describedby="erreur-stock"' : '' ?> value="<?= e($_POST['stock'] ?? $livre['stock'] ?? 1) ?>">
<?php if (isset($erreurs['stock'])): ?><small id="erreur-stock" class="erreur-champ" role="alert"><?= e($erreurs['stock']) ?></small><?php endif ?>
<button>Enregistrer</button> <a href="/livres">Annuler</a>
</form>

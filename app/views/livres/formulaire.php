<h1><?= $livre ? 'Modifier le livre' : 'Nouveau livre' ?></h1>
<?php Flight::render('erreurs', ['erreurs' => $erreurs]) ?>
<form method="post"><?= champ_csrf() ?>
<label>Titre <input name="titre" required value="<?= e($_POST['titre'] ?? $livre['titre'] ?? '') ?>"></label>
<label>Auteur <input name="auteur" required value="<?= e($_POST['auteur'] ?? $livre['auteur'] ?? '') ?>"></label>
<label>Catégorie <select name="categorie_id">
<?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= ($_POST['categorie_id'] ?? $livre['categorie_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['nom']) ?></option><?php endforeach ?></select></label>
<label>Stock <input type="number" min="0" max="1000" name="stock" required value="<?= e($_POST['stock'] ?? $livre['stock'] ?? 1) ?>"></label>
<button>Enregistrer</button> <a href="/livres">Annuler</a>
</form>

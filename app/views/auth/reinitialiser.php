<h1>Nouveau mot de passe</h1>
<?php Flight::render('erreurs', ['erreurs' => $erreurs]) ?>
<form method="post"><?= champ_csrf() ?>
<label>Mot de passe <input type="password" name="mot_de_passe" minlength="8" required></label>
<button>Enregistrer</button>
</form>

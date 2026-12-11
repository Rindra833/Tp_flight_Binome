<h1>Nouveau mot de passe</h1>
<form method="post"><?= champ_csrf() ?>
<label for="mot_de_passe">Mot de passe</label>
<input id="mot_de_passe" type="password" name="mot_de_passe" minlength="8" required <?= isset($erreurs['mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-mot-de-passe"' : '' ?>>
<?php if (isset($erreurs['mot_de_passe'])): ?><small id="erreur-mot-de-passe" class="erreur-champ" role="alert"><?= e($erreurs['mot_de_passe']) ?></small><?php endif ?>
<button>Enregistrer</button>
</form>

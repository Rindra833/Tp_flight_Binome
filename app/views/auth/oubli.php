<h1>Mot de passe oublié</h1>
<form method="post"><?= champ_csrf() ?>
<label for="email">E-mail</label>
<input id="email" type="email" name="email" required <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?> value="<?= e(post('email')) ?>">
<?php if (isset($erreurs['email'])): ?><small id="erreur-email" class="erreur-champ" role="alert"><?= e($erreurs['email']) ?></small><?php endif ?>
<button>Recevoir un lien</button> <a href="/connexion">Annuler</a>
</form>

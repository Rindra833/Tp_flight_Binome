<h1>Connexion</h1>
<form method="post"><?= champ_csrf() ?>
<label for="email">E-mail</label>
<input id="email" type="email" name="email" required <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?> value="<?= e(post('email')) ?>">
<?php if (isset($erreurs['email'])): ?><small id="erreur-email" class="erreur-champ" role="alert"><?= e($erreurs['email']) ?></small><?php endif ?>
<label for="mot_de_passe">Mot de passe</label>
<input id="mot_de_passe" type="password" name="mot_de_passe" required <?= isset($erreurs['mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-mot-de-passe"' : '' ?>>
<?php if (isset($erreurs['mot_de_passe'])): ?><small id="erreur-mot-de-passe" class="erreur-champ" role="alert"><?= e($erreurs['mot_de_passe']) ?></small><?php endif ?>
<button>Se connecter</button> <a href="/oubli">Mot de passe oublié ?</a>
</form>

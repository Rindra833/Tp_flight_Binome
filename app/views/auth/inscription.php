<h1>Inscription</h1>
<form method="post"><?= champ_csrf() ?>
<label for="nom">Nom</label>
<input id="nom" name="nom" required <?= isset($erreurs['nom']) ? 'aria-invalid="true" aria-describedby="erreur-nom"' : '' ?> value="<?= e(post('nom')) ?>">
<?php if (isset($erreurs['nom'])): ?><small id="erreur-nom" class="erreur-champ" role="alert"><?= e($erreurs['nom']) ?></small><?php endif ?>
<label for="prenom">Prénom</label>
<input id="prenom" name="prenom" required <?= isset($erreurs['prenom']) ? 'aria-invalid="true" aria-describedby="erreur-prenom"' : '' ?> value="<?= e(post('prenom')) ?>">
<?php if (isset($erreurs['prenom'])): ?><small id="erreur-prenom" class="erreur-champ" role="alert"><?= e($erreurs['prenom']) ?></small><?php endif ?>
<label for="email">E-mail</label>
<input id="email" type="email" name="email" required <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?> value="<?= e(post('email')) ?>">
<?php if (isset($erreurs['email'])): ?><small id="erreur-email" class="erreur-champ" role="alert"><?= e($erreurs['email']) ?></small><?php endif ?>
<label for="mot_de_passe">Mot de passe</label>
<input id="mot_de_passe" type="password" name="mot_de_passe" minlength="8" required <?= isset($erreurs['mot_de_passe']) ? 'aria-invalid="true" aria-describedby="erreur-mot-de-passe"' : '' ?>>
<?php if (isset($erreurs['mot_de_passe'])): ?><small id="erreur-mot-de-passe" class="erreur-champ" role="alert"><?= e($erreurs['mot_de_passe']) ?></small><?php endif ?>
<button>S'inscrire</button> <a href="/">Annuler</a>
</form>

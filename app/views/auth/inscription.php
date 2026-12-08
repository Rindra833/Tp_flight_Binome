<h1>Inscription</h1>
<?php Flight::render('erreurs', ['erreurs' => $erreurs]) ?>
<form method="post"><?= champ_csrf() ?>
<label>Nom <input name="nom" required value="<?= e(post('nom')) ?>"></label>
<label>Prénom <input name="prenom" required value="<?= e(post('prenom')) ?>"></label>
<label>E-mail <input type="email" name="email" required value="<?= e(post('email')) ?>"></label>
<label>Mot de passe <input type="password" name="mot_de_passe" minlength="8" required></label>
<button>S'inscrire</button> <a href="/">Annuler</a>
</form>

<h1>Connexion</h1>
<?php Flight::render('erreurs', ['erreurs' => $erreurs]) ?>
<form method="post"><?= champ_csrf() ?>
<label>E-mail <input type="email" name="email" required value="<?= e(post('email')) ?>"></label>
<label>Mot de passe <input type="password" name="mot_de_passe" required></label>
<button>Se connecter</button> <a href="/oubli">Mot de passe oublié ?</a>
</form>

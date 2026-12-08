<h1>Mot de passe oublié</h1>
<form method="post"><?= champ_csrf() ?>
<label>E-mail <input type="email" name="email" required></label>
<button>Recevoir un lien</button> <a href="/connexion">Annuler</a>
</form>

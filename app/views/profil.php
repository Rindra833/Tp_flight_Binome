<h1>Mon profil</h1>
<?php Flight::render('erreurs', ['erreurs' => $erreurs]) ?>
<form method="post"><?= champ_csrf() ?>
<?php if ($client): foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'telephone' => 'Téléphone'] as $k => $texte): ?>
<label><?= $texte ?> <input name="<?= $k ?>" value="<?= e($_POST[$k] ?? $client[$k]) ?>"></label>
<?php endforeach; endif ?>
<label>E-mail <input type="email" name="email" required value="<?= e($_POST['email'] ?? $u['email']) ?>"></label>
<label>Langue du menu <select name="langue"><option value="fr">Français</option><option value="en" <?= $u['langue'] === 'en' ? 'selected' : '' ?>>English</option></select></label>
<label><input type="checkbox" name="notifications" <?= $u['notifications'] ? 'checked' : '' ?>> M'alerter en cas de retard</label>
<h2>Sécurité</h2>
<p>Le mot de passe actuel est exigé pour changer l'e-mail ou le mot de passe.</p>
<label>Mot de passe actuel <input type="password" name="actuel"></label>
<label>Nouveau mot de passe <input type="password" name="nouveau" minlength="8"></label>
<button>Enregistrer</button> <a href="/">Annuler</a>
</form>

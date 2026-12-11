<h1>Mon profil</h1>
<?php if (!empty($u['email_en_attente'])): ?>
<p class="message succes">Confirmez la nouvelle adresse <?= e($u['email_en_attente']) ?>. L’adresse actuelle reste utilisée jusque-là.</p>
<form method="post" action="/verifier-nouvelle-adresse/renvoyer"><?= champ_csrf() ?><button>Renvoyer le lien de confirmation</button></form>
<?php endif ?>
<form method="post"><?= champ_csrf() ?>
<?php if ($client): foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'telephone' => 'Téléphone'] as $k => $texte): ?>
<label for="<?= $k ?>"><?= $texte ?></label>
<input id="<?= $k ?>" name="<?= $k ?>" <?= $k === 'telephone' ? 'type="tel" pattern="[0-9 +]{8,20}"' : 'required' ?>
    <?= isset($erreurs[$k]) ? 'aria-invalid="true" aria-describedby="erreur-' . $k . '"' : '' ?>
    value="<?= e($_POST[$k] ?? $client[$k]) ?>">
<?php if (isset($erreurs[$k])): ?><small id="erreur-<?= $k ?>" class="erreur-champ" role="alert"><?= e($erreurs[$k]) ?></small><?php endif ?>
<?php endforeach; endif ?>
<label for="email">E-mail</label>
<input id="email" type="email" name="email" required <?= isset($erreurs['email']) ? 'aria-invalid="true" aria-describedby="erreur-email"' : '' ?> value="<?= e($_POST['email'] ?? $u['email']) ?>">
<?php if (isset($erreurs['email'])): ?><small id="erreur-email" class="erreur-champ" role="alert"><?= e($erreurs['email']) ?></small><?php endif ?>
<label>Langue du menu <select name="langue"><option value="fr" <?= ($_POST['langue'] ?? $u['langue']) === 'fr' ? 'selected' : '' ?>>Français</option><option value="en" <?= ($_POST['langue'] ?? $u['langue']) === 'en' ? 'selected' : '' ?>>English</option></select></label>
<label><input type="checkbox" name="notifications" <?= (array_key_exists('notifications', $_POST) ? isset($_POST['notifications']) : (bool) $u['notifications']) ? 'checked' : '' ?>> M'alerter en cas de retard</label>
<h2>Sécurité</h2>
<p>Le mot de passe actuel est exigé pour changer l'e-mail ou le mot de passe.</p>
<label for="actuel">Mot de passe actuel</label>
<input id="actuel" type="password" name="actuel" <?= isset($erreurs['actuel']) ? 'aria-invalid="true" aria-describedby="erreur-actuel"' : '' ?>>
<?php if (isset($erreurs['actuel'])): ?><small id="erreur-actuel" class="erreur-champ" role="alert"><?= e($erreurs['actuel']) ?></small><?php endif ?>
<label for="nouveau">Nouveau mot de passe</label>
<input id="nouveau" type="password" name="nouveau" minlength="8" <?= isset($erreurs['nouveau']) ? 'aria-invalid="true" aria-describedby="erreur-nouveau"' : '' ?>>
<?php if (isset($erreurs['nouveau'])): ?><small id="erreur-nouveau" class="erreur-champ" role="alert"><?= e($erreurs['nouveau']) ?></small><?php endif ?>
<button>Enregistrer</button> <a href="/">Annuler</a>
</form>

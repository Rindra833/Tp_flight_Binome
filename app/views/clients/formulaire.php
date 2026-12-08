<h1><?= $client ? 'Modifier le client' : 'Nouveau client' ?></h1>
<?php Flight::render('erreurs', ['erreurs' => $erreurs]) ?>
<form method="post"><?= champ_csrf() ?>
<?php foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'telephone' => 'Téléphone'] as $k => $texte): ?>
<label><?= $texte ?> <input name="<?= $k ?>" <?= $k === 'telephone' ? 'type="tel"' : 'required' ?> value="<?= e($_POST[$k] ?? $client[$k] ?? '') ?>"></label>
<?php endforeach ?>
<button>Enregistrer</button> <a href="/clients">Annuler</a>
</form>

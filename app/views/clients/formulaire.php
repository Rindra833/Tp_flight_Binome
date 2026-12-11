<h1><?= $client ? 'Modifier le client' : 'Nouveau client' ?></h1>
<form method="post" <?= $client ? '' : 'data-resilient-create' ?>><?= champ_csrf() ?>
<?php if (!$client): ?><input type="hidden" name="requete_id" value="<?= e($requeteId) ?>"><?php endif ?>
<?php foreach (['nom' => 'Nom', 'prenom' => 'Prénom', 'telephone' => 'Téléphone'] as $k => $texte): ?>
<label for="<?= $k ?>"><?= $texte ?></label>
<input id="<?= $k ?>" name="<?= $k ?>" <?= $k === 'telephone' ? 'type="tel" pattern="[0-9 +]{8,20}"' : 'required' ?>
    <?= isset($erreurs[$k]) ? 'aria-invalid="true" aria-describedby="erreur-' . $k . '"' : '' ?>
    value="<?= e($_POST[$k] ?? $client[$k] ?? '') ?>">
<?php if (isset($erreurs[$k])): ?><small id="erreur-<?= $k ?>" class="erreur-champ" role="alert"><?= e($erreurs[$k]) ?></small><?php endif ?>
<?php endforeach ?>
<button>Enregistrer</button> <a href="/clients">Annuler</a>
</form>

<h1>Nouvel emprunt</h1>
<?php if (!$livres): ?>
<p>Aucun livre n'est disponible pour le moment.</p>
<?php elseif (est_gestion() && !$clients): ?>
<p>Aucun client actif ne peut recevoir cet emprunt.</p>
<?php else: ?>
<form method="post" action="/emprunts/groupes" data-resilient-create>
<?= champ_csrf() ?>
<input type="hidden" name="requete_id" value="<?= e($requeteId) ?>">
<?php if (est_gestion()): ?>
<label for="client_id">Client</label>
<select id="client_id" name="client_id" required <?= isset($erreurs['client_id']) ? 'aria-invalid="true" aria-describedby="erreur-client"' : '' ?>>
<?php foreach ($clients as $client): ?>
<option value="<?= (int) $client['id'] ?>" <?= $clientSelection === (int) $client['id'] ? 'selected' : '' ?>><?= e($client['nom'] . ' ' . $client['prenom']) ?></option>
<?php endforeach ?>
</select>
<?php if (isset($erreurs['client_id'])): ?><small id="erreur-client" class="erreur-champ" role="alert"><?= e($erreurs['client_id']) ?></small><?php endif ?>
<?php endif ?>
<fieldset <?= isset($erreurs['livres']) ? 'aria-invalid="true" aria-describedby="erreur-livres"' : '' ?>>
<legend>Choisissez un ou plusieurs livres</legend>
<?php if (isset($erreurs['livres'])): ?><small id="erreur-livres" class="erreur-champ" role="alert"><?= e($erreurs['livres']) ?></small><?php endif ?>
<?php foreach ($livres as $livre): ?>
<label><input type="checkbox" name="livres[]" value="<?= (int) $livre['id'] ?>"
    <?= in_array((int) $livre['id'], $selection, true) ? 'checked' : '' ?>
    <?= (int) $livre['stock'] === 0 ? 'disabled' : '' ?>>
<?= e($livre['titre']) ?> — <?= e($livre['auteur']) ?> (<?= (int) $livre['stock'] ?> disponible(s))</label>
<?php endforeach ?>
</fieldset>
<button>Enregistrer l'emprunt</button>
</form>
<?php endif ?>

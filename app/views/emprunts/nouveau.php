<h1>Nouvel emprunt</h1>
<?php if (!$livres): ?>
<p>Aucun livre n'est disponible pour le moment.</p>
<?php elseif (est_gestion() && !$clients): ?>
<p>Aucun client actif ne peut recevoir cet emprunt.</p>
<?php else: ?>
<form method="post" action="/emprunts/groupes">
<?= champ_csrf() ?>
<?php if (est_gestion()): ?>
<label>Client
<select name="client_id" required>
<?php foreach ($clients as $client): ?>
<option value="<?= (int) $client['id'] ?>"><?= e($client['nom'] . ' ' . $client['prenom']) ?></option>
<?php endforeach ?>
</select>
</label>
<?php endif ?>
<fieldset>
<legend>Choisissez un ou plusieurs livres</legend>
<?php foreach ($livres as $livre): ?>
<label><input type="checkbox" name="livres[]" value="<?= (int) $livre['id'] ?>">
<?= e($livre['titre']) ?> — <?= e($livre['auteur']) ?> (<?= (int) $livre['stock'] ?> disponible(s))</label><br>
<?php endforeach ?>
</fieldset>
<button>Enregistrer l'emprunt</button>
</form>
<?php endif ?>

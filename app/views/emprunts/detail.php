<h1>Prêt n°<?= (int) $groupe['id'] ?></h1>
<p>Client : <?= e($groupe['prenom'] . ' ' . $groupe['nom']) ?></p>
<p>Créé le <?= e($groupe['date_emprunt']) ?> — Statut : <?= e($groupe['etat']) ?></p>
<?php if (est_gestion() && $groupe['etat'] === 'en_cours'): ?>
<form method="post" action="/emprunts/<?= (int) $groupe['id'] ?>/annuler" onsubmit="return confirm('Annuler ce prêt et remettre les livres en stock ?')">
<?= champ_csrf() ?><button>Annuler le prêt</button>
</form>
<?php endif ?>
<h2>Livres empruntés</h2>
<?php if (!$lignes): ?>
<p>Ce prêt ne contient aucun livre.</p>
<?php else: ?>
<table><tr><th>Titre</th><th>Auteur</th><th>Retour prévu</th><th>Rendu le</th><th>Pénalité</th><?php if (est_gestion()): ?><th>Action</th><?php endif ?></tr>
<?php foreach ($lignes as $ligne): ?>
<tr>
<td><?= e($ligne['titre']) ?></td><td><?= e($ligne['auteur']) ?></td><td><?= e($ligne['date_retour_prevue']) ?></td>
<td><?= e($ligne['date_retour'] ?: 'En cours') ?></td>
<td><?php if (!$ligne['montant']): ?>-<?php else: ?><?= e($ligne['montant']) ?> Ar<?= $ligne['payee_le'] ? ' (payée)' : ' (impayée)' ?><?php endif ?></td>
<?php if (est_gestion()): ?><td><?php if (!$ligne['date_retour']): ?><form method="post" action="/emprunts/<?= (int) $ligne['id'] ?>/retour"><?= champ_csrf() ?><button>Retourner</button></form><?php endif ?>
<?php if ($ligne['montant'] && !$ligne['payee_le'] && $ligne['date_retour']): ?><form method="post" action="/penalites/<?= (int) $ligne['penalite_id'] ?>/payer"><?= champ_csrf() ?><button>Payer la pénalité</button></form><?php endif ?></td><?php endif ?>
</tr>
<?php endforeach ?></table>
<?php endif ?>
<p><a href="/emprunts">Retour à la liste</a></p>

<h2>Historique des statuts</h2>
<?php if (!$historique): ?><p>Aucun changement enregistré.</p><?php else: ?>
<ol><?php foreach ($historique as $changement): ?>
<li><?= e($changement['cree_le']) ?> — <?= e($changement['ancien_statut'] ?? 'création') ?> → <?= e($changement['nouveau_statut']) ?><?php if ($changement['email']): ?> (<?= e($changement['email']) ?>)<?php else: ?> (système)<?php endif ?></li>
<?php endforeach ?></ol>
<?php endif ?>

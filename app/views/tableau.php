<h1>Tableau de bord</h1>
<p>Données de la base au <?= date('d/m/Y H:i') ?></p>
<table><?php foreach ($indicateurs as $nom => [$valeur, $url]): ?><tr><td><a href="<?= e($url) ?>"><?= e($nom) ?></a></td><td><?= (int) $valeur ?></td></tr><?php endforeach ?></table>
<h2>Évolution des prêts</h2>
<form>Période : <select name="jours"><?php foreach ([7, 30, 365] as $j): ?><option value="<?= $j ?>" <?= $j === $jours ? 'selected' : '' ?>><?= $j ?> jours</option><?php endforeach ?></select> <button>Afficher</button></form>
<?php if (!$graphique): ?><p>Aucun emprunt sur cette période.</p><?php else: $max = max(array_column($graphique, 'total')); ?>
<p>Nombre de prêts par <?= e($uniteGraphique) ?>.</p>
<?php foreach ($graphique as $g): ?><p><?= e($g['periode']) ?> : <?= (int) $g['total'] ?></p><div class="barre" role="img" aria-label="<?= e($g['periode']) ?> : <?= (int) $g['total'] ?> prêt(s)" style="width: <?= (int) (100 * $g['total'] / $max) ?>%"></div><?php endforeach ?><?php endif ?>
<p><a href="/livres/nouveau">Ajouter un livre</a> | <a href="/clients/nouveau">Ajouter un client</a></p>

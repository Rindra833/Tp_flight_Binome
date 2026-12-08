<h1>Les livres les plus empruntés</h1>
<?php if (!$lignes): ?><p>Aucun livre.</p><?php else: ?><table><tr><th>Rang</th><th>Titre</th><th>Catégorie</th><th>Emprunts</th></tr>
<?php foreach ($lignes as $i => $l): ?><tr><td><?= $i + 1 ?></td><td><a href="/livres/<?= (int) $l['id'] ?>"><?= e($l['titre']) ?></a></td><td><?= e($l['categorie']) ?></td><td><?= (int) $l['total'] ?></td></tr><?php endforeach ?></table><?php endif ?>

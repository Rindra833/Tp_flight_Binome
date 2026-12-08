<?php
// Recrée la base : php sql/init.php
$chemin = __DIR__ . '/bibliotheque.sqlite';
if (file_exists($chemin)) {
    unlink($chemin);
}
$db = new PDO('sqlite:' . $chemin);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db->exec(file_get_contents(__DIR__ . '/schema.sql'));
$db->exec(file_get_contents(__DIR__ . '/seed.sql'));
echo "Base créée.\n";

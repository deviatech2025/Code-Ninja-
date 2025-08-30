<?php
// Chargement config BDD
$dbConfig = require __DIR__ . '/config/db/db.php';

$pdo = new PDO(
    "{$dbConfig['driver']}:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset=utf8mb4",
    $dbConfig['username'],
    $dbConfig['password']
);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Récupérer toutes les migrations
$migrations = [];

foreach (glob(__DIR__ . '/database/migration/*.php') as $file) {
    echo "Migration trouvée : $file\n";
    require_once $file;

    $className = pathinfo($file, PATHINFO_FILENAME);
  if (class_exists($className)) {
        // Vérifie si la classe a défini $order, sinon valeur haute par défaut
        $order = property_exists($className, 'order') ? $className::$order : 9999;

        $migrations[] = [
            'class' => $className,
            'file'  => $file,
            'order' => $order
        ];
    } else {
        echo "❌ Classe $className non trouvée dans $file.\n";
    }
}

// Trier les migrations par ordre croissant
usort($migrations, fn($a, $b) => $a['order'] <=> $b['order']);

// Exécuter les migrations dans le bon ordre
foreach ($migrations as $migration) {
    $className = $migration['class'];
    echo "➡️ Exécution de la migration : {$className} (ordre {$migration['order']})...\n";
    $className::up($pdo);
    echo "✅ Migration $className exécutée avec succès.\n";
}

echo "🎉 Toutes les migrations ont été exécutées avec succès.\n";

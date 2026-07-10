<?php
$dsn = 'mysql:host=127.0.0.1;port=3306;dbname=rs4;charset=utf8mb4';
$pdo = new PDO($dsn, 'root', '');

// Get all tables
$stmt = $pdo->query('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = "rs4" ORDER BY TABLE_NAME');
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

$result = [
    'all_tables' => $tables,
    'tables_detail' => []
];

// Get column structure for each table
foreach ($tables as $table) {
    $stmt = $pdo->query("DESCRIBE $table");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $result['tables_detail'][$table] = $columns;
}

// Specifically check for substitution-related tables
$result['substitution_related_tables'] = array_filter($tables, function($t) {
    return stripos($t, 'substitusi') !== false || stripos($t, 'bahan_substitusi') !== false;
});

echo json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>

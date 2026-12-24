<?php
require 'session_config.php';
require 'connect.php';
require 'blade.php';

$q = trim($_GET['q'] ?? '');

$stmt = $pdo->prepare('SELECT * FROM Products WHERE ProductName LIKE ?');
$stmt->execute(['%' . $q . '%']);
$products = $stmt->fetchAll();

echo $blade->run('products', [
    'products' => $products,
    'q' => $q,
]);

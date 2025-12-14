<?php
require_once 'connect.php';
header('Content-Type: application/json; charset=utf-8');

$query = isset($_GET['query']) ? trim($_GET['query']) : '';

if ($query === '') {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT Id, Name, ResultImage, Category, Kitchen FROM Recipe WHERE Name LIKE ? OR Ingridients LIKE ? LIMIT 20");
$like = "%$query%";
$stmt->execute([$like, $like]);

$recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($recipes, JSON_UNESCAPED_UNICODE);
?>
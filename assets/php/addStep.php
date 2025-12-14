<?php
session_start();
require_once '../../vendor/autoload.php';
require_once 'connect.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dzgmeqs7u',
        'api_key' => '971448417736731',
        'api_secret' => 'dMqaZQqfbV1R9bBYgNCAo0o3O_4'
    ],
    'url' => [
        'secure' => true
    ]
]);

if (!isset($_SESSION["user"])) {
    header('Location: 404.php');
    exit();
}

$login = $_SESSION["user"];
$result = $pdo->query("SELECT * FROM `User` WHERE `Login`='$login'");
$user = $result->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "Пользователь не найден";
    exit;
}

$id = (int)$user["Id"];
$text = $_POST["text"];
$recipeid = (int)$_POST["recipeid"];
$numberstep = (int)$_POST["numberstep"];

if (empty($_FILES['photo']['tmp_name']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    echo "Ошибка загрузки файла";
    exit;
}

$fileTmpPath = $_FILES['photo']['tmp_name'];

try {
    $upload = (new UploadApi())->upload($fileTmpPath, [
        'folder' => 'steps'
    ]);
    $photoUrl = $upload['secure_url'];
} catch (Exception $e) {
    echo "Ошибка загрузки в Cloudinary: " . $e->getMessage();
    exit;
}

$stmt = $pdo->prepare("INSERT INTO Images (IdRecipe, IdUser, NumberStep, StepFormula, ImageUrl) VALUES (?, ?, ?, ?, ?)");
$result = $stmt->execute([$recipeid, $id, $numberstep, $text, $photoUrl]);

if ($result && $stmt->rowCount() > 0) {
    echo "OK";
} else {
    echo "Ошибка вставки: " . print_r($stmt->errorInfo(), true);
}

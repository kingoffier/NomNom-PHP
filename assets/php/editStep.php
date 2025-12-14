<?php
session_start();
require_once '../../vendor/autoload.php';
require_once 'connect.php';

use Cloudinary\Configuration\Configuration;
use Cloudinary\Api\Upload\UploadApi;

Configuration::instance([
    'cloud' => [
        'cloud_name' => 'dzgmeqs7u',
        'api_key'    => '971448417736731',
        'api_secret' => 'dMqaZQqfbV1R9bBYgNCAo0o3O_4'
    ],
    'url' => [
        'secure' => true
    ]
]);

if (isset($_SESSION["user"])) {
    $login = $_SESSION["user"];

    try {
        $stmtUser = $pdo->prepare("SELECT Id FROM `User` WHERE `Login` = :login");
        $stmtUser->execute(['login' => $login]);
        $user = $stmtUser->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            die('User not found');
        }
        $userId = (int) $user["Id"];

        $text = isset($_POST["text"]) ? trim($_POST["text"]) : "";
        $recipeid = isset($_POST["recipeid"]) ? (int) $_POST["recipeid"] : 0;
        $numberstep = isset($_POST["numberstep"]) ? (int) $_POST["numberstep"] : 0;

        if ($recipeid === 0 || $numberstep === 0) {
            die("Invalid parameters");
        }

        $photoUrl = null;

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['photo']['tmp_name'];
            $upload = (new UploadApi())->upload($fileTmpPath, [
                'folder' => 'steps'
            ]);
            $photoUrl = $upload['secure_url'];
        }

        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM `Images` WHERE `IdRecipe` = :rid AND `NumberStep` = :nstep");
        $checkStmt->execute(['rid' => $recipeid, 'nstep' => $numberstep]);
        $exists = $checkStmt->fetchColumn() > 0;

        if ($exists) {

            if ($photoUrl) {
                $sql = "UPDATE `Images` 
                        SET `IdUser` = :uid, 
                            `StepFormula` = :text, 
                            `ImageUrl` = :img 
                        WHERE `IdRecipe` = :rid AND `NumberStep` = :nstep";
                $params = [
                    'uid'   => $userId,
                    'text'  => $text,
                    'img'   => $photoUrl,
                    'rid'   => $recipeid,
                    'nstep' => $numberstep
                ];
            } else {
                $sql = "UPDATE `Images` 
                        SET `IdUser` = :uid, 
                            `StepFormula` = :text
                        WHERE `IdRecipe` = :rid AND `NumberStep` = :nstep";
                $params = [
                    'uid'   => $userId,
                    'text'  => $text,
                    'rid'   => $recipeid,
                    'nstep' => $numberstep
                ];
            }

            $updateStmt = $pdo->prepare($sql);
            if ($updateStmt->execute($params)) {
                echo "OK";
            } else {
                echo "Error updating";
            }
        } else {
            $finalPhotoUrl = $photoUrl ? $photoUrl : "";

            $sql = "INSERT INTO `Images` (`IdRecipe`, `IdUser`, `NumberStep`, `StepFormula`, `ImageUrl`) 
                    VALUES (:rid, :uid, :nstep, :text, :img)";

            $insertStmt = $pdo->prepare($sql);
            $params = [
                'rid'   => $recipeid,
                'uid'   => $userId,
                'nstep' => $numberstep,
                'text'  => $text,
                'img'   => $finalPhotoUrl
            ];

            if ($insertStmt->execute($params)) {
                echo "OK";
            } else {
                echo "Error inserting";
            }
        }
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('Location: 404.php');
    exit();
}

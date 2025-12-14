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
if (isset($_SESSION["user"])) {
    $firstname = $_POST['firstname'];
    $secondname = $_POST['secondname'];
    $email = $_POST['email'];
    $login = $_POST['login'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $date1 = strtotime($_POST['date']);
    $date = date("Y-m-d H:i:s", $date1);
    $id = $_POST['id'];
    if (!empty($_FILES['avatar']['tmp_name'])) {
        $fileTmpPath = $_FILES['avatar']['tmp_name'];
        $upload = (new UploadApi())->upload($fileTmpPath, [
            'folder' => 'avatars'
        ]);
        $photoUrl = $upload['secure_url'];
        if ($password != "") {
            $hashedpas=password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE `User` SET `FirstName`='$firstname',`SecondName`='$secondname',`AvatarUrl`='$photoUrl',
            `Email`='$email',`Login`='$login',`Password`='$hashedpas',`Role`='$role',`CreatedAt`='$date' WHERE `Id`='$id'";
            if ($pdo->query($sql)) {
                echo "OK";
            } else {
                $str = "Ошибка";
                var_dump($str);
            }
        } else {
            $sql = "UPDATE `User` SET `FirstName`='$firstname',`SecondName`='$secondname',`AvatarUrl`='$photoUrl',
            `Email`='$email',`Login`='$login',`Role`='$role',`CreatedAt`='$date' WHERE `Id`='$id'";
            if ($pdo->query($sql)) {
                echo "OK";
            } else {
                $str = "Ошибка";
                var_dump($str);
            }
        }
    } else {
        if ($password != "") {
            $hashedpas=password_hash($password, PASSWORD_DEFAULT);
            $sql = "UPDATE `User` SET `FirstName`='$firstname',`SecondName`='$secondname',
            `Email`='$email',`Login`='$login',`Password`='$hashedpas',`Role`='$role',`CreatedAt`='$date' WHERE `Id`='$id'";
            if ($pdo->query($sql)) {
                echo "OK";
            } else {
                $str = "Ошибка";
                var_dump($str);
            }
        } else {
            $sql = "UPDATE `User` SET `FirstName`='$firstname',`SecondName`='$secondname',
            `Email`='$email',`Login`='$login',`Role`='$role',`CreatedAt`='$date' WHERE `Id`='$id'";
            if ($pdo->query($sql)) {
                echo "OK";
            } else {
                $str = "Ошибка";
                var_dump($str);
            }
        }
    }
}

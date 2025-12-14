<?php
session_start();
require_once 'connect.php';
if (isset($_POST['idUser'])) {
    $iduser = $_POST['idUser'];
    $sql = "DELETE FROM `User` WHERE `Id`='$iduser'";
    if ($pdo->query($sql)) {
        echo "OK";
    } else {
        $str = "Ошибка";
        var_dump($str);
    }
} else {
    header('Location: 404.php');
    exit();
}
?>
<?php
session_start();
require_once 'connect.php';
if (isset($_POST['idrecipe'])) {
    $idrecipe = $_POST['idrecipe'];
    $sql = "DELETE FROM `Recipe` WHERE `Id`='$idrecipe'";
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
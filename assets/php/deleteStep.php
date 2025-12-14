<?php
session_start();
require_once 'connect.php';

if (!isset($_SESSION["user"])) {
    die("No user");
}

$recipeid = isset($_POST["idRecipe"]) ? (int)$_POST["idRecipe"] : 0;
$stepNumberToDelete = isset($_POST["step"]) ? (int)$_POST["step"] : 0;

if ($recipeid > 0 && $stepNumberToDelete > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM `Images` WHERE `IdRecipe` = :rid AND `NumberStep` = :nstep");
        $stmt->execute(['rid' => $recipeid, 'nstep' => $stepNumberToDelete]);

        if ($stmt->rowCount() > 0) {
            $sqlShift = "UPDATE `Images` 
                         SET `NumberStep` = `NumberStep` - 1 
                         WHERE `IdRecipe` = :rid AND `NumberStep` > :deletedStep";

            $stmtShift = $pdo->prepare($sqlShift);
            $stmtShift->execute(['rid' => $recipeid, 'deletedStep' => $stepNumberToDelete]);

            echo "OK";
        } else {
            echo "OK";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('Location: 404.php');
    exit();
}

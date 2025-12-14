<?php
require_once 'connect.php';
if (isset($_POST["recipe_id"])) {
    $recipeId = $_POST["recipe_id"];
    $userId = $_POST["user_id"];
    if ($pdo->query("DELETE FROM RecipeBook WHERE `IdRecipe`=$recipeId and `IdUser`=$userId")) {
        $saves = $pdo->query("SELECT `Saves` FROM `Recipe` WHERE `Id`='$recipeId'");
        $res = $saves->fetchColumn();
        $res--;
        if ($pdo->query("UPDATE `Recipe` SET `Saves`='$res' WHERE `Id`='$recipeId'")) {
            echo "OK";
        }
    } else {
        header('Location: 404.php');
        exit();
    }
}

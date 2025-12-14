<?php
session_start();
require_once "connect.php";

if (isset($_POST['idRecipe'])) {
    $idRecipe = $_POST['idRecipe'];
    $recipeinfo = $pdo->query("SELECT * FROM `Recipe` WHERE `Id`='$idRecipe'");
    $resrecipe = $recipeinfo->fetch(PDO::FETCH_ASSOC);
    $stepsinfo = $pdo->query("SELECT * FROM `Images` WHERE `IdRecipe`='$idRecipe' ORDER BY `NumberStep` ASC");
    $resstepsinfo = $stepsinfo->fetchAll(PDO::FETCH_ASSOC);
    $resingredients = explode(",", $resrecipe["Ingridients"]);
    $ingredients = [];
    $idingr = 0;
    $idstep = 0;
    foreach ($resingredients as $ingridient) {
        $idingr += 1;
        $alloptions = explode(":", $ingridient);
        $resunits = explode(" ", $alloptions[1]);
        $options = [
            "uid" => $idingr,
            "text" => $alloptions[0],
            "count" => $resunits[0],
            "unit" => $resunits[1],
        ];
        array_push($ingredients, $options);
    }
    $steps = [];
    foreach ($resstepsinfo as $step) {
        $idstep += 1;
        $step = [
            "uid" => $idstep,
            "text" => $step['StepFormula'],
            "photopreview" => "",
            "photourl" => $step['ImageUrl'],
        ];
        array_push($steps, $step);
    }
    echo json_encode([
        "ingredients" => $ingredients,
        "steps" => $steps
    ]);
} else {
    header('Location: 404.php');
    exit();
}
?>
<?PHP
session_start();
require_once "connect.php";
if (isset($_SESSION["user"])){
    $user = $_SESSION["user"];
    $result = $pdo->query("SELECT `Id` FROM `User` WHERE `Login`='$user'");
    $row = $result->fetch(PDO::FETCH_ASSOC);
    $id= $row["Id"];
    $recipebook=$pdo->query("SELECT `IdRecipe` FROM `RecipeBook` WHERE `IdUser`=$id");
    $recipesid=$recipebook->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($recipesid);
}

?>
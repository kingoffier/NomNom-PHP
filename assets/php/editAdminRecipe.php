<?PHP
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
    $login = $_SESSION["user"];
    $result = $pdo->query("SELECT * FROM `User` WHERE `Login`='$login'");
    $user = $result->fetch(PDO::FETCH_ASSOC);
    $id = $user["Id"];
    $hasError = false;
    $errorTimeMax = false;
    $errorEmptyCategory = false;
    $errorEmptyKitchen = false;
    $errorEmpty = false;
    $residrecipe = $_POST['idrecipe'];
    $namedish = $_POST['namedish'];
    $countportion = $_POST['countportion'];
    $time = $_POST['time'];
    $calories = $_POST['calories'];
    $proteins = $_POST['proteins'];
    $fats = $_POST['fats'];
    $carbs = $_POST['carbs'];
    $category = $_POST['category'];
    $kitchen = $_POST['kitchen'];
    $history = $_POST['history'];
    $resingredients = $_POST['ingredients'];
    $recipetip = $_POST['tip'];
    $likes = $_POST['likes'];
    $saves = $_POST['saves'];
    $author = $_POST['author'];
    $date1 = strtotime($_POST['date']);
    $date = date("Y-m-d H:i:s", $date1);
    $restime = explode(':', $time);
    if (isset($_FILES['resimage'])) {
        $fileTmpPath = $_FILES['resimage']['tmp_name'];
        $upload = (new UploadApi())->upload($fileTmpPath, [
            'folder' => 'recipes'
        ]);
        $photoUrl = $upload['secure_url'];
        $sql = "UPDATE `Recipe` SET `Name`='$namedish',`Time`='$time',`NumberServings`='$countportion',`ResultImage`='$photoUrl',
            `Category`='$category',`Kitchen`='$kitchen',`RecipeHistory`='$history',`Ingridients`='$resingredients',`Calories`='$calories',
            `Proteins`='$proteins',`Fats`='$fats',`Carbs`='$carbs',`Likes`='$likes',`Saves`='$saves',`CreatedAt`='$date',`IdUser`='$author',
            `RecipeTip`='$recipetip' WHERE `Id`='$residrecipe'";
        if ($pdo->query($sql)) {
            echo "OK " . $residrecipe;
        } else {
            $str = "Ошибка";
            var_dump($str);
        }
    } else {
        $sql = "UPDATE `Recipe` SET `Name`='$namedish',`Time`='$time',`NumberServings`='$countportion',
            `Category`='$category',`Kitchen`='$kitchen',`RecipeHistory`='$history',`Ingridients`='$resingredients',`Calories`='$calories',
            `Proteins`='$proteins',`Fats`='$fats',`Carbs`='$carbs',`Likes`='$likes',`Saves`='$saves',`CreatedAt`='$date',`IdUser`='$author',
            `RecipeTip`='$recipetip' WHERE `Id`='$residrecipe'";
        if ($pdo->query($sql)) {
            echo "OK ".$residrecipe;
        } else {
            $str = "Ошибка";
            var_dump($str);
        }
    }
} else {
    header('Location: 404.php');
    exit();
}

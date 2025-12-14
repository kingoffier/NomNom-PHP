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
    $likes = 0;
    $saves = 0;
    $date = date("Y-m-d H:i:s");
    $restime = explode(':', $time);
    if ((int) $restime[0] < 0 || (int) $restime[1] < 0) {
        $errorTimeMax = true;
        $hasError = true;
    }
    if ($category == "value1") {
        $errorEmptyCategory = true;
        $hasError = true;
    }
    if ($kitchen == "value1") {
        $errorEmptyKitchen = true;
        $hasError = true;
    }
    if (
        $namedish == "" ||
        $countportion == "" ||
        $resingredients == "" ||
        $calories == "" ||
        $time == ":" ||
        $resingredients == ":0 0,:0 0"
    ) {
        $errorEmpty = true;
        $hasError = true;
    }
    if ($hasError == false) {
        if (!empty($_FILES['resimage']['tmp_name'])) {
            $fileTmpPath = $_FILES['resimage']['tmp_name'];
            $upload = (new UploadApi())->upload($fileTmpPath, [
                'folder' => 'recipes'
            ]);
            $photoUrl = $upload['secure_url'];
            $sql = "UPDATE `Recipe` SET `Name`='$namedish',`Time`='$time',
            `NumberServings`='$countportion',`ResultImage`='$photoUrl',
            `Category`='$category',`Kitchen`='$kitchen',`RecipeHistory`='$history',
            `Ingridients`='$resingredients',`Calories`='$calories',
            `Proteins`='$proteins',`Fats`='$fats',`Carbs`='$carbs',`Likes`='$likes',
            `Saves`='$saves',`CreatedAt`='$date',
            `RecipeTip`='$recipetip' WHERE `Id`='$residrecipe'";
            if ($pdo->query($sql)) {
                echo "OK " . $residrecipe;
            } else {
                $str = "Ошибка";
                var_dump($str);
            }
        }
        else{
            $sql = "UPDATE `Recipe` SET `Name`='$namedish',`Time`='$time',
            `NumberServings`='$countportion',`Category`='$category',
            `Kitchen`='$kitchen',`RecipeHistory`='$history',`Ingridients`='$resingredients',
            `Calories`='$calories',`Proteins`='$proteins',`Fats`='$fats',`Carbs`='$carbs',
            `Likes`='$likes',`Saves`='$saves',`CreatedAt`='$date',
            `RecipeTip`='$recipetip' WHERE `Id`='$residrecipe'";
            if ($pdo->query($sql)) {
                echo "OK " . $residrecipe;
            } else {
                $str = "Ошибка";
                var_dump($str);
            }
        }
    } else {
        if ($errorTimeMax)
            echo "errorTimeMax,";
        if ($errorEmptyCategory)
            echo "errorEmptyCategory,";
        if ($errorEmptyKitchen)
            echo "errorEmptyKitchen,";
        if ($errorEmpty)
            echo "errorEmpty,";
    }
} else {
    header('Location: 404.php');
    exit();
}
?>
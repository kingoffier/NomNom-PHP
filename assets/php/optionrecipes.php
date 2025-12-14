<?PHP
session_start();
require_once "assets/php/connect.php";
function handleOptionRecipes(PDO $pdo):array
{
    $user = null;
    $login = null;

    if (isset($_SESSION["user"])) {
        $login = $_SESSION["user"];
        $stmt = $pdo->prepare("SELECT * FROM `User` WHERE `Login` = ?");
        $stmt->execute([$login]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
    $stmt = $pdo->query("SELECT COUNT(*) FROM `Recipe`");

    $difficulty = filter_input(INPUT_GET, 'difficulty', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'value1';
    $time = filter_input(INPUT_GET, 'time', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'value1';
    $kitchen = filter_input(INPUT_GET, 'kitchen', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'value1';
    $category = filter_input(INPUT_GET, 'category', FILTER_SANITIZE_SPECIAL_CHARS) ?? 'value1';

    $conditions = [];
    $params = [];
    $paramTypes = '';
    if ($difficulty !== 'value1') {
        if ($difficulty == "Новичок") {
            $conditions[] = "STR_TO_DATE(`Time`, '%H:%i') <= STR_TO_DATE('00:40', '%H:%i') AND (LENGTH(Ingridients) - LENGTH(REPLACE(Ingridients, ',', '')) + 1)<=4";
        }
        if ($difficulty == "Обычная") {
            $conditions[] = "STR_TO_DATE(`Time`, '%H:%i') <= STR_TO_DATE('01:10', '%H:%i') AND (LENGTH(Ingridients) - LENGTH(REPLACE(Ingridients, ',', '')) + 1)<=6";
        }
        if ($difficulty == "Профи") {
            $conditions[] = "STR_TO_DATE(`Time`, '%H:%i') >= STR_TO_DATE('01:10', '%H:%i') AND (LENGTH(Ingridients) - LENGTH(REPLACE(Ingridients, ',', '')) + 1)>=6";
        }
    }
    if ($time !== 'value1') {
        if ($time == '30') {
            $conditions[] = "STR_TO_DATE(`Time`, '%H:%i') <= STR_TO_DATE('00:30', '%H:%i')";
        } elseif ($time == 'меньше 1') {
            $conditions[] = "STR_TO_DATE(`Time`, '%H:%i') < STR_TO_DATE('01:00', '%H:%i')";
        } elseif ($time == 'больше 1') {
            $conditions[] = "STR_TO_DATE(`Time`, '%H:%i') >= STR_TO_DATE('01:00', '%H:%i')";
        }
    }
    if ($kitchen !== 'value1') {
        $conditions[] = "`Kitchen` = ?";
        $params[] = $kitchen;
    }
    if ($category !== 'value1') {
        $conditions[] = "`Category` = ?";
        $params[] = $category;
    }
    $where = '';
    if (count($conditions) > 0) {
        $where = 'WHERE ' . implode(' AND ', $conditions);
    }
    $sql = "SELECT * FROM `Recipe` $where";
    $optionrecipes = $pdo->prepare($sql);
    $optionrecipes->execute($params);
    $resultoption = $optionrecipes->fetchAll(PDO::FETCH_ASSOC);
    $totalRecipes = count($resultoption);
    return [
        'resultoption' => $resultoption,
        'totalRecipes' => $totalRecipes,
        'login' => $login,
        'user' => $user,
    ];
}

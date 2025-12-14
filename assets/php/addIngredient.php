<?PHP
require_once 'connect.php';
if (isset($_POST['ingredient_id'])) {
    $resingredients = json_decode($_POST['ingredient_id'], true);
    $lastuid = $resingredients[count($resingredients) - 1]['uid'];
    array_push($resingredients, [
        "uid" => $lastuid + 1,
        "text" => "",
        "count" => 0,
        "unit" => 0,
    ]);
    echo json_encode($resingredients, JSON_UNESCAPED_UNICODE);
}
else{
    header('Location: 404.php');
    exit();
}
?>
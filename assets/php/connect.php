<?PHP
// $dbname = "kingoffier";
// $username = "kingoffier";
// $password = "Mama123123123";
// try {
//     $pdo = new PDO("mysql:host=FVH2.spaceweb.ru.;port=3308;dbname=$dbname;charset=utf8", $username, $password);
//     $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     die("Ошибка подключения: " . $e->getMessage());
// }
$pdo = new PDO("mysql:host=MySQL-8.0;dbname=nomnom;", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
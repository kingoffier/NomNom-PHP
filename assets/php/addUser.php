<?php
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
$firstname = '';
$lastname = '';
$email = '';
$login = '';
$avatar = '';
$password = '';
$hasError = false;
$showModal = false;
$showMinError = false;
$showMaxError = false;
$showEmptyFirstname = false;
$secondnameMin = false;
$secondnameMax = false;
$showEmptyEmail = false;
$showLoginMinError = false;
$showLoginMaxError = false;
$showLoginEngError = false;
$showEmptyLogin = false;
$showEmptyAvatar = false;
$showPasswordMinError = false;
$showPasswordMaxError = false;
$showPasswordEngError = false;
$showEmptyPassword = false;
$showLoginError = false;
$hasError = false;
$showModal = false;
$firstname = $_POST['firstname'];
$lastname = $_POST['secondname'];
$email = $_POST['email'];
$login = strtolower($_POST['login']);
$password = $_POST['password'];
$avatar = $_FILES['avatar'];
$role = $_POST['role'];
$date = date('Y-m-d H:i:s');
if (trim($password) === "") {
    $showEmptyPassword = true;
    $hasError = true;
}
if (strlen($password) < 5 && strlen($password) > 0) {
    $showPasswordMinError = true;
    $hasError = true;
}
if (strlen($password) > 50) {
    $showPasswordMaxError = true;
    $hasError = true;
}
if (preg_match('/[А-Яа-яЁё]/u', $password)) {
    $showPasswordEngError = true;
    $hasError = true;
}
if (trim($firstname) === "") {
    $showEmptyFirstname = true;
    $hasError = true;
}
if (strlen($firstname) < 3 && strlen($firstname) > 0) {
    $showMinError = true;
    $hasError = true;
}
if (strlen($firstname) > 50) {
    $showMaxError = true;
    $hasError = true;
}
if (strlen($lastname) < 3 && strlen($lastname) > 0) {
    $secondnameMin = true;
    $hasError = true;
}
if (strlen($lastname) > 50) {
    $secondnameMax = true;
    $hasError = true;
}
if (trim($login) === "") {
    $showEmptyLogin = true;
    $hasError = true;
}
if (strlen($login) < 5 && strlen($login) > 0) {
    $showLoginMinError = true;
    $hasError = true;
}
if (strlen($login) > 50) {
    $showLoginMaxError = true;
    $hasError = true;
}
if (trim($login) != "" && preg_match('/[А-Яа-яЁё]/u', $login)) {
    $showLoginEngError = true;
    $hasError = true;
}
if (trim($email) === "") {
    $showEmptyEmail = true;
    $hasError = true;
}
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] != UPLOAD_ERR_OK) {
    $showEmptyAvatar = true;
    $hasError = true;
}
if ($hasError == false) {
    $fileTmpPath = $_FILES['avatar']['tmp_name'];
    $upload = (new UploadApi())->upload($fileTmpPath, [
        'folder' => 'avatars'
    ]);
    $avatar = $upload['secure_url'];
    $sqlsearch = "SELECT * FROM `User` WHERE `Login`='$login'";
    $result = $pdo->query($sqlsearch);
    $arrResult = $result->fetchAll(PDO::FETCH_ASSOC);
    if (count($arrResult) == 0) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "insert into User(FirstName, SecondName,Email,Login,Password,AvatarUrl,Role,CreatedAt) values ('$firstname', '$lastname',
                '$email','$login','$hashed_password','$avatar','$role','$date')";
        if ($pdo->query($sql)) {
            echo "OK";
        } else {
            $str = "Ошибка";
            var_dump($str);
        }
    } else {
        echo "ERROR";
    }
} else {
    header('Location: 404.php');
    exit();
}

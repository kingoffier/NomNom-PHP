<?PHP
require_once 'vendor/autoload.php';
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
function addRecipe(PDO $pdo)
{
    if (isset($_POST['namedish'])) {
        echo "OK";
    } else {
        echo "No";
    }
}
function handleAuthorisation(PDO $pdo): array
{
    $showError = false;
    $username = '';
    if (isset($_POST['enter'])) {
        $username = strtolower($_POST['login']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM `User` WHERE `Login` = :login LIMIT 1");
        $stmt->execute(['login' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['Password'])) {
            $_SESSION["user"] = $username;
            header('Location: ../../index.php');
            exit;
        } else {
            $showError = true;
        }
    }

    return [
        'showError' => $showError,
        'username' => $username
    ];
}
function handleRegistration(PDO $pdo): array
{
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
    $showEmailError = false;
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
    if (isset($_POST['reg'])) {
        $hasError = false;
        $showModal = false;
        $firstname = $_POST['firstname'];
        $lastname = $_POST['lastname'];
        $email = $_POST['email'];
        $login = strtolower($_POST['login']);
        $password = $_POST['password'];
        $avatar = $_FILES['file'];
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
        if (isset($_FILES['file']) && $_FILES['file']['error'] != UPLOAD_ERR_OK) {
            $showEmptyAvatar = true;
            $hasError = true;
        }
        if ($hasError == false) {
            $fileTmpPath = $_FILES['file']['tmp_name'];
            $upload = (new UploadApi())->upload($fileTmpPath, [
                'folder' => 'avatars'
            ]);
            $avatar = $upload['secure_url'];
            $sqlsearch = "SELECT * FROM `User` WHERE `Login`='$login'";
            $result = $pdo->query($sqlsearch);
            $arrResult = $result->fetchAll(PDO::FETCH_ASSOC);
            if (count($arrResult) == 0) {
                $sqlsearch = "SELECT * FROM `User` WHERE `Email`='$email'";
                $result = $pdo->query($sqlsearch);
                $arrResult = $result->fetchAll(PDO::FETCH_ASSOC);
                if (count($arrResult) == 0) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "insert into User(FirstName, SecondName,Email,Login,Password,AvatarUrl,CreatedAt) values ('$firstname', '$lastname',
                '$email','$login','$hashed_password','$avatar','$date')";
                    if ($pdo->query($sql)) {
                        $_SESSION['auth'] = true;
                        $_SESSION["user"] = $login;
                        $showModal = true;
                    } else {
                        $str = "Ошибка";
                        var_dump($str);
                    }
                } else {
                    $showEmailError = true;
                }
            } else {
                $showLoginError = true;
            }
        }
    }
    return [
        'firstname' => $firstname,
        'lastname' => $lastname,
        'email' => $email,
        'login' => $login,
        'avatar' => $avatar,
        'password' => $password,
        'showModal' => $showModal,
        'showMinError' => $showMinError,
        'showMaxError' => $showMaxError,
        'showEmptyFirstname' => $showEmptyFirstname,
        'secondnameMin' => $secondnameMin,
        'secondnameMax' => $secondnameMax,
        'showEmptyEmail' => $showEmptyEmail,
        'showLoginMinError' => $showLoginMinError,
        'showLoginMaxError' => $showLoginMaxError,
        'showLoginEngError' => $showLoginEngError,
        'showEmptyLogin' => $showEmptyLogin,
        'showEmptyAvatar' => $showEmptyAvatar,
        'showPasswordMinError' => $showPasswordMinError,
        'showPasswordMaxError' => $showPasswordMaxError,
        'showPasswordEngError' => $showPasswordEngError,
        'showEmptyPassword' => $showEmptyPassword,
        'showLoginError' => $showLoginError,
        'showEmailError' => $showEmailError,
        'hasError' => $hasError,
    ];
}

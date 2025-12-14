<?PHP
session_unset();
session_start();
require_once 'assets/php/connect.php';
require_once 'assets/php/functions.php';
$data = handleAuthorisation($pdo);
extract($data);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/auth.css">
  <title>Document</title>
</head>

<body>
  <div class="all">
    <form class="regForm" method="POST">
      <header class="formheader">
        <h1>Войти в аккаунт</h1>
      </header>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Логин</label>
          </div>
        </div>
        <div class="right">
          <input type="text" name="login" placeholder="Введите логин" value="<?php echo htmlspecialchars($username ?? ''); ?>" />
        </div>
      </section>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Пароль</label>
          </div>
        </div>
        <div class="right">
          <input type="password" name="password" placeholder="********" />
          <?php if ($showError): ?>
            <p class="error">Неправильный логин или пароль</p>
          <?php endif; ?>
        </div>
      </section>
      <button name="enter" type="submit">Войти</button>
      <div class="loginin">
        <p>Ещё нет аккаунта?</p>
        <a href="registration.php">Зарегистрироваться</a>
      </div>
    </form>
  </div>
</body>

</html>
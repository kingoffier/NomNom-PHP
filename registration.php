<?PHP
session_start();
require_once 'assets/php/connect.php';
require_once 'assets/php/functions.php';
$data = handleRegistration($pdo);
extract($data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>

<body>
  <div class="all">
    <form class="regForm" method="POST" action="" enctype="multipart/form-data">
      <header class="formheader">
        <h1>Регистрация</h1>
      </header>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Имя</label>
          </div>
        </div>
        <div class="right">
          <input type="text" name="firstname" placeholder="Иван"
            value="<?php echo htmlspecialchars($firstname ?? ''); ?>" />
          <?php if ($showMinError): ?>
            <p class="error">Минимальная длина 3 буквы</p>
          <?php endif; ?>
          <?php if ($showMaxError): ?>
            <p class="error">Максимальная длина 50 букв</p>
          <?php endif; ?>
          <?php if ($showEmptyFirstname): ?>
            <p class="error">Поле обязательно к заполнению</p>
          <?php endif; ?>
        </div>
      </section>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Фамилия</label>
          </div>
        </div>
        <div class="right">
          <input type="text" name="lastname" placeholder="Иванов"
            value="<?php echo htmlspecialchars($lastname ?? ''); ?>" />
          <?php if ($secondnameMin): ?>
            <p class="error">Минимальная длина 3 буквы</p>
          <?php endif; ?>
          <?php if ($secondnameMax): ?>
            <p class="error">Максимальная длина 50 букв</p>
          <?php endif; ?>
        </div>
      </section>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Почта</label>
          </div>
        </div>
        <div class="right">
          <input type="email" name="email" placeholder="lalala@gmailcom"
            value="<?php echo htmlspecialchars($email ?? ''); ?>" />
          <?php if ($showEmptyEmail): ?>
            <p class="error">Поле обязательно к заполнению</p>
          <?php endif; ?>
          <?php if ($showEmailError): ?>
            <p class="error">
              Пользователь с такой почтой уже существует
            </p>
          <?php endif; ?>
        </div>
      </section>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Логин</label>
          </div>
        </div>
        <div class="right">
          <input type="text" name="login" placeholder="neket2007"
            value="<?php echo htmlspecialchars($login ?? ''); ?>" />
          <?php if ($showLoginMinError): ?>
            <p class="error">Минимальная длина 5 букв</p>
          <?php endif; ?>
          <?php if ($showLoginMaxError): ?>
            <p class="error">Максимальная длина 50 букв</p>
          <?php endif; ?>
          <?php if ($showLoginEngError): ?>
            <p class="error">
              Логин должен содержать только английские буквы
            </p>
          <?php endif; ?>
          <?php if ($showLoginError): ?>
            <p class="error">
              Пользователь с таким логином уже существует
            </p>
          <?php endif; ?>
          <?php if ($showEmptyLogin): ?>
            <p class="error">Поле обязательно к заполнению</p>
          <?php endif; ?>
        </div>
      </section>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Фото профиля</label>
          </div>
        </div>
        <div class="right">
          <input type="file" name="file" accept="image/png, image/jpeg" />
          <?php if ($showEmptyAvatar): ?>
            <p class="error">Поле обязательно к заполнению</p>
          <?php endif; ?>
        </div>
      </section>
      <section class="formfield">
        <div class="left">
          <div class="pice">
            <label>Пароль</label>
          </div>
        </div>
        <div class="right">
          <input type="password" name="password" placeholder="********"
            value="<?php echo htmlspecialchars($password ?? ''); ?>" />
          <?php if ($showPasswordMinError): ?>
            <p class="error">Минимальная длина 5 букв</p>
          <?php endif; ?>
          <?php if ($showPasswordMaxError): ?>
            <p class="error">Максимальная длина 50 букв</p>
          <?php endif; ?>
          <?php if ($showPasswordEngError): ?>
            <p class="error">
              Пароль должен содержать только английские буквы
            </p>
          <?php endif; ?>
          <?php if ($showEmptyPassword): ?>
            <p class="error">Поле обязательно к заполнению</p>
          <?php endif; ?>
        </div>
      </section>
      <button type="submit" class="submit" name="reg">
        Зарегистрироваться
      </button>
      <div class="loginin">
        <p>Уже есть аккаунт? </p>
        <a href="authorisation.php">Войти</Link>
      </div>
    </form>
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
      aria-labelledby="staticBackdropLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="staticBackdropLabel">Регистрация успешна!</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
          </div>
          <div class="modal-body">
            Вы зарегистрировались на сайте
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="goHomeBtn">Авторизоваться</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="assets/js/bootstrap.min.js"></script>
  <?php if ($showModal): ?>
    <script>
      var myModal = new bootstrap.Modal(document.getElementById('staticBackdrop'));
      myModal.show();
    </script>
  <?php endif; ?>
</body>

</html>
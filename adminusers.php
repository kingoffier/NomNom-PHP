<?php
session_start();
require_once 'assets/php/connect.php'; 
if (!isset($_SESSION['user'])) {
    header('Location: authorisation.php');
    exit();
}
$login = $_SESSION["user"];
try {
    $stmt = $pdo->prepare("SELECT `Role` FROM `User` WHERE `Login` = :login");
    $stmt->execute(['login' => $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header('Location: authorisation.php');
        exit();
    }
    $role = $user["Role"];
    if ($role != 2) {
        header('Location: authorisation.php');
        exit();
    }
} catch (PDOException $e) {
    die('Ошибка подключения к базе данных.'); 
}
$totalRecipes = $pdo->query("SELECT COUNT(*) FROM `Recipe`")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM `User`")->fetchColumn();
$totalSaves = $pdo->query("SELECT COUNT(*) FROM `RecipeBook`")->fetchColumn();

$users_stmt = $pdo->query("SELECT * FROM `User`");
$all_users = $users_stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AdminPanel</title>
    <link rel="stylesheet" href="assets/css/adminusers.css">
</head>

<body>
    <div class="sidebar">
        <h2>NomNom</h2>
        <a href="adminpanel.php">📊 Рецепты</a>
        <a href="adminusers.php">👤 Пользователи</a>
    </div>

    <div class="main">
        <h1>Панель администратора</h1>
        <div class="cards">
            <div class="card">
                <h3>Всего рецептов</h3>
                <?php echo $totalRecipes; ?>
            </div>
            <div class="card">
                <h3>Пользователей</h3>
                <?php echo $totalUsers; ?>
            </div>
            <div class="card">
                <h3>Сохранений</h3>
                <?php echo $totalSaves; ?>
            </div>
        </div>

        <div class="table">
            <div class="title">
                <h3>Пользователи</h3>
                <button onclick="addUser()">Добавить пользователя</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Имя</th>
                        <th>Фамилия</th>
                        <th>Почта</th>
                        <th>Логин</th>
                        <th class="passworduser">Пароль</th>
                        <th>Аватар</th>
                        <th>Роль</th>
                        <th class="createdate">Дата создания</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($all_users as $user) {
                    ?>
                        <tr id="user<?php echo $user['Id'] ?>">
                            <td><?php echo htmlspecialchars($user['FirstName']) ?></td> 
                            <td><?php echo htmlspecialchars($user['SecondName']) ?></td>
                            <td><?php echo htmlspecialchars($user['Email']) ?></td>
                            <td><?php echo htmlspecialchars($user['Login']) ?></td>
                            <td class="passworduser"><?php echo htmlspecialchars($user['Password']) ?></td>
                            <td><?php echo htmlspecialchars($user['AvatarUrl']) ?></td>
                            <td><?php echo $user['Role'] == 2 ? "Админ" : "Пользователь" ?></td>
                            <td class="createdate"><?php echo htmlspecialchars($user['CreatedAt']) ?></td>
                            <td>
                                <button class="redbutton" onclick="openEditUser(<?php echo htmlspecialchars($user['Id']) ?>)">Редактировать</button>
                                <button class="editbutton" onclick="openEditUser(<?php echo htmlspecialchars($user['Id']) ?>)">Изменить</button>
                                <button onclick="deleteUser(<?php echo htmlspecialchars($user['Id']) ?>)">Удалить</button>
                            </td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td class="edituser" colspan="9">
                                <h4>Редактирование пользователя</h4>
                            </td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Имя</td>
                            <td><input class="firstname<?php echo $user['Id'] ?>" type="text" value="<?php echo htmlspecialchars($user['FirstName']) ?>"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Фамилия</td>
                            <td><input class="secondname<?php echo $user['Id'] ?>" type="text" value="<?php echo htmlspecialchars($user['SecondName']) ?>"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Почта</td>
                            <td><input class="email<?php echo $user['Id'] ?>" type="text" value="<?php echo htmlspecialchars($user['Email']) ?>"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Логин</td>
                            <td><input class="login<?php echo $user['Id'] ?>" type="text" value="<?php echo htmlspecialchars($user['Login']) ?>"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Пароль</td>
                            <td><input class="password<?php echo $user['Id'] ?>" type="text"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Аватар</td>
                            <td><input onchange="handlePhotoChange(<?php echo htmlspecialchars($user['Id']) ?>)" class="avatar<?php echo $user['Id'] ?>" type="file" name="file" accept="image/png, image/jpeg"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Роль</td>
                            <td><select class="role<?php echo $user['Id'] ?>">
                                    <option value="1" <?= $user['Role'] == "1" ? "selected" : "" ?>>Пользователь</option>
                                    <option value="2" <?= $user['Role'] == "2" ? "selected" : "" ?>>Админ</option>
                                </select>
                            </td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td>Дата создания</td>
                            <td><input class="createdAt<?php echo $user['Id'] ?>" type="text" value="<?php echo htmlspecialchars($user['CreatedAt']) ?>"></td>
                        </tr>
                        <tr id="edituser<?php echo $user['Id'] ?>">
                            <td id="editbtn<?php echo $user['Id'] ?>" colspan="9">
                                <p class="error" id="error<?php echo $user['Id'] ?>">● Данные не обновлены</p>
                                <button class="updateUserBtn" onclick="editUser(<?php echo htmlspecialchars($user['Id']) ?>)">Обновить данные</button>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
            
            <div class="modalBackdrop1" id="modalbackDrop1">
                <div class="modal1">
                    <h2>
                        Вы уверены что хотите удалить рецепт?
                    </h2>
                    <div class="choicemodal">
                        <button onclick="handleCloseModal3()" class="modalclose">Нет</button>
                        <button onclick="deleteRecipeModal()"
                            class="modalyes">Да</button>
                    </div>
                </div>
            </div>
            <div class="modalBackdrop1" id="modalbackDrop2">
                <div class="modal1">
                    <div class="center">
                        <h2>
                            Добавление пользователя
                        </h2>
                    </div>
                    <div class="center">
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Имя</p>
                            </div>
                            <input class="username" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Фамилия</p>
                            </div>
                            <input class="secondname" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Почта</p>
                            </div>
                            <input class="email" type="email">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Логин</p>
                            </div>
                            <input class="login" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Пароль</p>
                            </div>
                            <input class="password" type="password">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Аватар</p>
                            </div>
                            <input onchange="changeUserAvatarModal()" class="avatar" type="file" name="file" accept="image/png, image/jpeg">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Роль</p>
                            </div>
                            <select class="role">
                                <option value="1" selected>Пользователь</option>
                                <option value="2">Админ</option>
                            </select>
                        </div>
                    </div>
                    <p class="error" id="errormodal">● Данные не обновлены</p>
                    <div class="choicemodal1">
                        <button onclick="handleCloseModal3()" class="modalclose">Отмена</button>
                        <button onclick="addUserModal()"
                            class="modalyes">Добавить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

<script src="assets/js/adminusers.js"></script>
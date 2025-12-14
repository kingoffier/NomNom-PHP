<?php
session_start();
require_once 'assets/php/connect.php';

if (!isset($_SESSION['user'])) {
    header('Location: authorisation.php');
    exit();
}
$login = $_SESSION["user"];
$stmt = $pdo->prepare("SELECT * FROM `User` WHERE `Login` = :login");
$stmt->bindParam(':login', $login);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: authorisation.php');
    exit();
}

$role = $user["Role"];
if ($role != 2) {
    header('Location: authorisation.php');
    exit();
}

$ingredients = [
    [
        "uid" => 1,
        "text" => "",
        "count" => 0,
        "unit" => 0,
    ],
    [
        "uid" => 2,
        "text" => "",
        "count" => 0,
        "unit" => 0,
    ]
];
$steps = [
    [
        "uid" => 1,
        "text" => "",
        "photopreview" => "",
        "photourl" => null,
    ],
    [
        "uid" => 2,
        "text" => "",
        "photopreview" => "",
        "photourl" => null,
    ]
];
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>AdminPanel</title>
    <link rel="stylesheet" href="assets/css/adminpanel.css">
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
                <p><?php
                    $recipes = "SELECT COUNT(*) FROM `Recipe`";
                    $countrecipes = $pdo->query($recipes);
                    $totalRecipes = $countrecipes->fetchColumn();
                    echo htmlspecialchars($totalRecipes);
                    ?></p>
            </div>
            <div class="card">
                <h3>Пользователей</h3>
                <p>
                    <?php
                    $users = "SELECT COUNT(*) FROM `User`";
                    $countusers = $pdo->query($users);
                    $totalUsers = $countusers->fetchColumn();
                    echo htmlspecialchars($totalUsers);
                    ?></p>
            </div>
            <div class="card">
                <h3>Сохранений</h3>
                <p>
                    <?php
                    $saves = "SELECT COUNT(*) FROM `RecipeBook`";
                    $countsaves = $pdo->query($saves);
                    $totalSaves = $countsaves->fetchColumn();
                    echo htmlspecialchars($totalSaves);
                    ?></p>
            </div>
        </div>

        <div class="table">
            <div class="title">
                <h3>Рецепты</h3>
                <button onclick="addRecipe()">Добавить рецепт</button>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Автор</th>
                        <th class="recipedate">Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($pdo->query("SELECT * FROM `Recipe`") as $recipe) {
                    ?>
                        <tr id="recipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td><?php echo htmlspecialchars($recipe['Name']) ?></td>
                            <td><?php
                                $stmtName = $pdo->prepare("SELECT FirstName,SecondName FROM `User` WHERE `Id` = :id");
                                $stmtName->bindParam(':id', $recipe['IdUser']);
                                $stmtName->execute();
                                $res = $stmtName->fetchAll(PDO::FETCH_ASSOC);

                                $authorName = "";
                                if ($res) {
                                    $authorName = htmlspecialchars($res[0]["FirstName"]) . " " . htmlspecialchars($res[0]["SecondName"]);
                                }
                                echo $authorName;
                                ?></td>
                            <td class="recipedate"><?php echo htmlspecialchars($recipe['CreatedAt']) ?></td>
                            <td>
                                <button onclick="editRecipe(<?php echo htmlspecialchars($recipe['Id']) ?>)">Редактировать</button>
                                <button onclick="deleteRecipe(<?php echo htmlspecialchars($recipe['Id']) ?>)">Удалить</button>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>
                                <h4>Редактирование рецепта</h4>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Название</td>
                            <td><input class="namedish<?php echo htmlspecialchars($recipe['Id']) ?>" id="namedish" type="text" value="<?php echo htmlspecialchars($recipe['Name']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Время готовки</td>
                            <td class="test">
                                <div class="time">
                                    <input class="inputhours<?php echo htmlspecialchars($recipe['Id']) ?>" type="number"
                                        value="<?php
                                                $restime = explode(":", $recipe['Time']);
                                                echo htmlspecialchars($restime[0] ?? 0);
                                                ?>" class="timeinput">
                                    <p>часов</p>
                                </div>
                                <div class="time">
                                    <input class="inputminutes<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($restime[1] ?? 0); ?>" class="timeinput">
                                    <p>секунд</p>
                                </div>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Кол-во порций</td>
                            <td><input class="countPortion<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['NumberServings']) ?>">
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Итоговое изображение</td>
                            <td><input type="file" id="resimgfile" accept="image/*" onchange="handlePhotoChange(<?php echo htmlspecialchars($recipe['Id']) ?>)" class="resimg<?php echo htmlspecialchars($recipe['Id']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Категория</td>
                            <td>
                                <select class="choice<?php echo htmlspecialchars($recipe['Id']) ?>">
                                    <option value="value1">Выберите категорию</option>
                                    <option value="Завтрак" <?= htmlspecialchars($recipe['Category']) == "Завтрак" ? "selected" : "" ?>>
                                        Завтрак</option>
                                    <option value="Обед" <?= htmlspecialchars($recipe['Category']) == "Обед" ? "selected" : "" ?>>Обед
                                    </option>
                                    <option value="Ужин" <?= htmlspecialchars($recipe['Category']) == "Ужин" ? "selected" : "" ?>>Ужин
                                    </option>
                                    <option value="Другое" <?= htmlspecialchars($recipe['Category']) == "Другое" ? "selected" : "" ?>>Другое
                                    </option>
                                </select>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Кухня</td>
                            <td>
                                <select class="choice<?php echo htmlspecialchars($recipe['Id']) ?>">
                                    <option value="value1">Выберите кухню</option>
                                    <option value="Русская кухня" <?= htmlspecialchars($recipe['Kitchen']) == "Русская кухня" ? "selected" : "" ?>>Русская
                                        кухня</option>
                                    <option value="Итальянская кухня" <?= htmlspecialchars($recipe['Kitchen']) == "Итальянская кухня" ? "selected" : "" ?>>
                                        Итальянская кухня
                                    </option>
                                    <option value="Грузинская кухня" <?= htmlspecialchars($recipe['Kitchen']) == "Грузинская кухня" ? "selected" : "" ?>>
                                        Грузинская кухня
                                    </option>
                                    <option value="Французская кухня" <?= htmlspecialchars($recipe['Kitchen']) == "Французская кухня" ? "selected" : "" ?>>
                                        Французская кухня
                                    </option>
                                    <option value="Американская кухня" <?= htmlspecialchars($recipe['Kitchen']) == "Американская кухня" ? "selected" : "" ?>>
                                        Американская кухня
                                    </option>
                                    <option value="Другая кухня" <?= htmlspecialchars($recipe['Kitchen']) == "Другая кухня" ? "selected" : "" ?>>
                                        Другая
                                        кухня</option>
                                </select>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>История рецепта</td>
                            <td>
                                <h5>Название</h5>
                                <input class="titlehistory<?php echo htmlspecialchars($recipe['Id']) ?>" type="text"
                                    value="<?php
                                            $reshitory = [];
                                            if (str_contains($recipe['RecipeHistory'], "/")) {
                                                $reshitory = explode('/', $recipe['RecipeHistory'], 2);
                                                echo htmlspecialchars($reshitory[0] ?? "");
                                            } else {
                                                echo "";
                                            } ?>">
                                <h5>История</h5>
                                <textarea class="history<?php echo htmlspecialchars($recipe['Id']) ?>" type="text"
                                    id="history"><?php
                                                    if (str_contains($recipe['RecipeHistory'], "/")) {
                                                        echo htmlspecialchars($reshitory[1] ?? "");
                                                    } else {
                                                        echo htmlspecialchars(trim($recipe['RecipeHistory']));
                                                    }
                                                    ?>
                                </textarea>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Ингредиенты</td>
                            <td colspan="2" class="test">
                                <div id="ingredientsoption<?php echo htmlspecialchars($recipe['Id']) ?>">
                                </div>
                                <button id="addIngredientBtn<?php echo htmlspecialchars($recipe['Id']) ?>">Добавить рецепт</button>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Калории</td>
                            <td><input class="calories<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['Calories']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Белки</td>
                            <td><input class="proteins<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['Proteins']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Жиры</td>
                            <td><input class="fats<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['Fats']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Углеводы</td>
                            <td><input class="carbs<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['Carbs']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Лайки</td>
                            <td><input class="likes<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['Likes']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Сохранения</td>
                            <td><input class="saves<?php echo htmlspecialchars($recipe['Id']) ?>" type="number" value="<?php echo htmlspecialchars($recipe['Saves']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Дата добавления</td>
                            <td><input class="date<?php echo htmlspecialchars($recipe['Id']) ?>" type="text" value="<?php echo htmlspecialchars($recipe['CreatedAt']) ?>"></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Пошаговая инструкция</td>
                            <td colspan="2" class="test">
                                <div class="stepsoption" id="stepsoption<?php echo htmlspecialchars($recipe['Id']) ?>">
                                </div>
                                <button class="addStepBtn" id="addStepBtn<?php echo htmlspecialchars($recipe['Id']) ?>">Добавить шаг к
                                    рецепту</button>
                            </td>

                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Пожелания к рецепту</td>
                            <td><textarea id="recipetip" type="text" class="recipetip<?php echo htmlspecialchars($recipe['Id']) ?>"><?php echo htmlspecialchars($recipe['RecipeTip']) ?></textarea></td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>Автор</td>
                            <td>
                                <select class="authors" onchange="getAuthor(<?php echo htmlspecialchars($recipe['Id']) ?>)" id="authors<?php echo htmlspecialchars($recipe['Id']) ?>">
                                    <?php
                                    foreach ($pdo->query("SELECT * FROM `User`") as $userOption) {
                                        $isSelected = ($userOption["Id"] == $recipe["IdUser"]) ? "selected" : "";
                                    ?>
                                        <option value="<?php echo htmlspecialchars($userOption["Id"]); ?>" <?php echo $isSelected; ?>>
                                            <?php echo htmlspecialchars($userOption["FirstName"] . " " . $userOption["SecondName"]) ?>
                                        </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr id="editrecipe<?php echo htmlspecialchars($recipe['Id']) ?>">
                            <td>
                                <div>
                                    <p class="error" id="error<?php echo htmlspecialchars($recipe['Id']) ?>">● Данные не обновлены</p>
                                    <button onclick="updateRecipe(<?php echo htmlspecialchars($recipe['Id']) ?>)">Обновить данные</button>
                                </div>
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
                        <button onclick="handleCloseModal2()" class="modalclose">Нет</button>
                        <button onclick="deleteRecipeModal()" class="modalyes">Да</button>
                    </div>
                </div>
            </div>
            <div class="modalBackdrop1" id="modalbackDrop2">
                <div class="modal1">
                    <div class="center">
                        <h2>
                            Добавление рецепта
                        </h2>
                    </div>
                    <div class="center">
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Название</p>
                            </div>
                            <input class="disname" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Время готовки</p>
                            </div>
                            <div class="modaltimeinput">
                                <input class="hours" type="text">
                                <p>часов</p>
                                <input class="minutes" type="text">
                                <p>сек</p>
                            </div>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Кол-во порций</p>
                            </div>
                            <input class="countportions" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Итоговое изображение</p>
                            </div>
                            <input onchange="changeRecipeImage()" class="avatar" type="file" name="file" accept="image/png, image/jpeg">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Категория</p>
                            </div>
                            <select class="category">
                                <option value="value1">Выберите категорию</option>
                                <option value="Завтрак">
                                    Завтрак</option>
                                <option value="Обед">Обед
                                </option>
                                <option value="Ужин">Ужин
                                </option>
                                <option value="Другое">Другое
                                </option>
                            </select>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Кухня</p>
                            </div>
                            <select class="kitchen">
                                <option value="value1">Выберите кухню</option>
                                <option value="Русская кухня">Русская
                                    кухня</option>
                                <option value="Итальянская кухня">
                                    Итальянская кухня
                                </option>
                                <option value="Грузинская кухня">
                                    Грузинская кухня
                                </option>
                                <option value="Французская кухня">
                                    Французская кухня
                                </option>
                                <option value="Американская кухня">
                                    Американская кухня
                                </option>
                                <option value="Другая кухня">
                                    Другая
                                    кухня</option>
                            </select>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>История рецепта</p>
                            </div>
                            <div class="addhistory">
                                <div>
                                    <p>Заголовок</p>
                                    <input class="titlehistorymodal" type="text">
                                </div>
                                <div>
                                    <p>История</p>
                                    <textarea class="historymodal" type="text"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Ингредиенты</p>
                            </div>
                            <div class="rightingredientmodal">
                                <div class="ingridients" id="ingredientsContainer">
                                </div>
                                <button id="addIngredientModal">Добавить ингридиент</button>
                            </div>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Калории</p>
                            </div>
                            <input class="calories" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Белки</p>
                            </div>
                            <input class="proteins" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Жиры</p>
                            </div>
                            <input class="fats" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Углеводы</p>
                            </div>
                            <input class="carbs" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Лайки</p>
                            </div>
                            <input class="likes" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Сохранения</p>
                            </div>
                            <input class="saves" type="text">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Инструкция</p>
                            </div>
                            <div class="rightingredientmodal">
                                <div class="steps" id="stepsContainer">
                                </div>
                                <button id="addSteptBtnModal">Добавить шаг</button>
                            </div>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Пожелания к рецепту</p>
                            </div>
                            <textarea class="recipetipmodal" type="text"></textarea>
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Дата добавления</p>
                            </div>
                            <input class="date" type="date">
                        </div>
                        <div class="modalinput">
                            <div class="useroption">
                                <p>Автор</p>
                            </div>
                            <select class="authors" id="authorsmodal">
                                <?php
                                foreach ($pdo->query("SELECT * FROM `User`") as $userOption) {
                                    $isSelected = (isset($recipe) && $userOption["Id"] == $recipe["IdUser"]) ? "selected" : "";
                                ?>
                                    <option value="<?php echo htmlspecialchars($userOption["Id"]); ?>" <?php echo $isSelected; ?>>
                                        <?php echo htmlspecialchars($userOption["FirstName"] . " " . $userOption["SecondName"]) ?>
                                    </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <p class="error" id="errormodal">● Данные не обновлены</p>
                    <div class="choicemodal1">
                        <button onclick="handleCloseModal2()" class="modalclose">Отмена</button>
                        <button onclick="addRecipeModal()" class="modalyes">Добавить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
<script>
    let ingredients = <?php echo json_encode($ingredients); ?>;
    let steps = <?php echo json_encode($steps); ?>;
</script>
<script src="assets/js/adminpanel.js"></script>
<?PHP
session_start();
require_once "assets/php/connect.php";
$idrecipes = [];
if (isset($_SESSION["user"])) {
    $login = $_SESSION["user"];
    $result = $pdo->query("SELECT * FROM `User` WHERE `Login`='$login'");
    $user = $result->fetch(PDO::FETCH_ASSOC);
    $id = $user["Id"];
    $recipebook = $pdo->query("SELECT `Id` FROM `Recipe` WHERE `IdUser`=$id");
    $recipesid = $recipebook->fetchAll(PDO::FETCH_ASSOC);
    foreach ($recipesid as $recipes) {
        array_push($idrecipes, $recipes["Id"]);
    }
}
$recipes = $pdo->query("SELECT * FROM `Recipe`");
$stmt = $pdo->query("SELECT COUNT(*) FROM `Recipe`");
$totalRecipes = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/myrecipes.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/selection.css">
    <title>RecipeBook</title>
</head>

<body>
    <?php include 'assets/includes/header.php' ?>
    <?php include 'assets/includes/selection.php' ?>
    <main>
        <div>
            <div class="page">
                <div class="centerpage">
                    <div class="title">
                        <h1 class="firsth1">Мои рецепты</h1>
                        <p class="titlep">
                            То, что сделал сам
                        </p>
                    </div>
                    <div class="allcategory">
                        <div class="strip1"></div>
                        <div class="allfilter">
                            <div class="filter">
                                <div class="leftfilter">
                                    <p>Сортировать:</p>
                                </div>
                                <ul class="rightfilter">
                                    <button class="namefilter" data-sort="popular">
                                        <p>по популярности</p>
                                        <img id="arrowUp" src="assets/images/arrowUp.png" alt="стрелка" />
                                        <img id="arrowDown" src="assets/images/arrowDown.png" alt="стрелка" />
                                    </button>
                                    <button class="namefilter" data-sort="date">
                                        <p>по дате добавления</p>
                                        <img id="arrowUp" src="assets/images/arrowUp.png" alt="стрелка" />
                                        <img id="arrowDown" src="assets/images/arrowDown.png" alt="стрелка" />
                                    </button>
                                    <button class="namefilter" data-sort="time">
                                        <p>по времени приготовления</p>
                                        <img id="arrowUp" src="assets/images/arrowUp.png" alt="стрелка" />
                                        <img id="arrowDown" src="assets/images/arrowDown.png" alt="стрелка" />
                                    </button>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="mainpage">
                        <a>
                            <?php
                            foreach ($pdo->query("SELECT * FROM `Recipe`") as $recipe) {
                                if (in_array($recipe['Id'], $idrecipes)) {
                            ?>
                                    <div class="recipe" id="recipe<?php echo htmlspecialchars($recipe['Id']) ?>"
                                        data-saves="<?php echo htmlspecialchars($recipe['Saves']) ?>"
                                        data-date="<?php echo htmlspecialchars($recipe['CreatedAt']) ?>"
                                        data-time="<?php $time = explode(":", $recipe['Time']);
                                                    if ($time[0] == 0 && $time[1] > 0) {
                                                        echo htmlspecialchars($time[1]);
                                                    }
                                                    if ($time[0] > 0 && $time[1] == 0) {
                                                        echo htmlspecialchars($time[0] * 60);
                                                    }
                                                    if ($time[0] > 0 && $time[1] > 0) {
                                                        echo htmlspecialchars($time[0] * 60 + $time[1]);
                                                    } ?>">
                                        <div class="left3">
                                            <img src="<?= htmlspecialchars($recipe['ResultImage']) ?>" alt="recipe.name" />
                                        </div>
                                        <div class="right3">
                                            <div class="top">
                                                <p class="category"><?= htmlspecialchars($recipe['Category']) ?></p>
                                                <p class="dot">•</p>
                                                <p class="kitchen"><?= htmlspecialchars($recipe['Kitchen']) ?></p>
                                            </div>
                                            <img src="assets/images/whitelogo2.png" class="logo" alt="логотип" />
                                            <p class="dishname"><?= htmlspecialchars($recipe['Name']) ?></p>
                                            <p class="author">Автор: <?php
                                                                        $stmt_author = $pdo->prepare("SELECT FirstName, SecondName FROM `User` WHERE `Id` = :id");
                                                                        $stmt_author->execute([':id' => $recipe['IdUser']]);
                                                                        $res = $stmt_author->fetchAll(PDO::FETCH_ASSOC);
                                                                        echo htmlspecialchars($res[0]["FirstName"]) . " " . htmlspecialchars($res[0]["SecondName"]);
                                                                        ?></p>
                                            <div class="middle">
                                                <div class="topmiddle">
                                                    <button class="mainingridients"
                                                        onclick="showIngredientsList(<?php echo htmlspecialchars($recipe['Id']) ?>)">
                                                        <p>
                                                            <?php $ingridients = explode(",", $recipe['Ingridients']);
                                                            echo count($ingridients) . " ингредиентов" ?>
                                                        </p>
                                                        <img src="assets/images/arrowDown.png" alt="стрелка" />
                                                    </button>
                                                    <div class="ingredientsList" style="display: none;"
                                                        id="<?php echo htmlspecialchars($recipe['Id']) ?>">
                                                        <div class="centeringredientsList">
                                                            <div class="topingredientsList">
                                                                <div class="leftingridient">
                                                                    <p>
                                                                        <b>Ингредиенты</b>
                                                                    </p>
                                                                </div>
                                                                <div class="rightingridient">
                                                                    <p><?php if ($recipe['NumberServings'] > 4) {
                                                                            echo htmlspecialchars($recipe['NumberServings']) . " порций";
                                                                        } else {
                                                                            echo htmlspecialchars($recipe['NumberServings']) . " порции";
                                                                        } ?></p>
                                                                </div>
                                                            </div>
                                                            <ul class="ulingredientList">
                                                                <?php
                                                                $stmt_ing = $pdo->prepare("SELECT Ingridients FROM `Recipe` WHERE `Id` = :id");
                                                                $stmt_ing->execute([':id' => $recipe["Id"]]);
                                                                $allingredients = $stmt_ing->fetchAll(PDO::FETCH_ASSOC);
                                                                $resingredients = explode(',', $allingredients[0]["Ingridients"]);
                                                                foreach ($resingredients as $ingredient) {
                                                                    $ingredientname = explode(':', $ingredient);
                                                                ?>
                                                                    <div class="ingridient">
                                                                        <p class="ingridientname">
                                                                            <?php echo htmlspecialchars($ingredientname[0]) ?>
                                                                        </p>
                                                                        <p class="ingridientstrip"></p>
                                                                        <p class="ingridientgram">
                                                                            <?php echo htmlspecialchars($ingredientname[1]) ?>
                                                                        </p>
                                                                    </div>
                                                                <?php
                                                                }
                                                                ?>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                </div>
                                                <p class="strip">|</p>
                                                <div class="rightmiddle">
                                                    <div class="info">
                                                        <div class="leftinfo">
                                                            <img src="assets/images/pot.png" class="pot" alt="кастрюля" />
                                                        </div>
                                                        <div class="righinfo">
                                                            <p><?php if ($recipe['NumberServings'] > 4) {
                                                                    echo htmlspecialchars($recipe['NumberServings']) . " порций";
                                                                } else {
                                                                    echo htmlspecialchars($recipe['NumberServings']) . " порции";
                                                                } ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="info">
                                                        <div class="leftinfo">
                                                            <img src="assets/images/stopwatch.png" class="stopwatch"
                                                                alt="секундомер" />
                                                        </div>
                                                        <div class="righinfo">
                                                            <p>
                                                                <?
                                                                $time = explode(":", $recipe['Time']);
                                                                if ($time[0] == 0 && $time[1] > 0) {
                                                                    echo htmlspecialchars($time[1] . " минут");
                                                                }
                                                                if ($time[0] > 0 && $time[1] == 0) {
                                                                    if ($time[0] == 1) {
                                                                        echo htmlspecialchars($time[0] . " час");
                                                                    } else {
                                                                        echo htmlspecialchars($time[0] . " часа");
                                                                    }
                                                                }
                                                                if ($time[0] > 0 && $time[1] > 0) {
                                                                    if ($time[0] == 1) {
                                                                        echo htmlspecialchars($time[0] . " час " . $time[1] . " минут");
                                                                    } else {
                                                                        echo htmlspecialchars($time[0] . " часа " . $time[1] . " минут");
                                                                    }
                                                                }
                                                                ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bottom">
                                                <div class="bot">
                                                    <button onclick="gotoEditPage(<?php echo htmlspecialchars($recipe['Id']) ?>)">
                                                        <div class="editrecipe">
                                                            <img src="assets/images/edit.png" alt="Редактировать" />
                                                            <p>Редактировать</p>
                                                        </div>
                                                    </button>
                                                    <button onclick="deleteRecipe(<?php echo htmlspecialchars($recipe['Id']) ?>)">
                                                        <div class="removerecipe">
                                                            <img src="assets/images/delete.png" alt="Редактировать" />
                                                            <p>Удалить</p>
                                                        </div>
                                                    </button>
                                                </div>
                                                <div class="about">
                                                    <div class="other">
                                                        <div class="otherimg">
                                                            <img src="assets/images/graybest.png" alt="избранное" />
                                                        </div>
                                                        <div class="count">
                                                            <p><?= htmlspecialchars($recipe['Saves']) ?></p>
                                                        </div>
                                                    </div>
                                                    <div class="other">
                                                        <div class="otherimg">
                                                            <img src="assets/images/like.png" alt="лайк" />
                                                        </div>
                                                        <div class="count">
                                                            <p><?= htmlspecialchars($recipe['Likes']) ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                            <?php
                                }
                            }
                            ?>
                        </a>
                    </div>
                </div>
            </div>
            <div class="modalBackdrop1" id="modalbackDrop1">
                <div class="modal1">
                    <h2>
                        Вы уверены что хотите удалить рецепт?
                    </h2>
                    <div class="choicemodal">
                        <button onclick="handleCloseModal1()" class="modalclose">Нет</button>
                        <button id="deleteRecipeButton" data-recipe-id="" onclick="deleteRecipeModal(this.getAttribute('data-recipe-id'))"
                            class="modalyes">Да</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <?php include 'assets/includes/footer.php' ?>
</body>
<script src="assets/js/myrecipes.js"></script>


</html>
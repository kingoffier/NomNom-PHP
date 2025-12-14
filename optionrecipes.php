<?PHP
session_start();
require_once 'assets/php/connect.php';
require_once 'assets/php/optionrecipes.php';
$data = handleOptionRecipes($pdo);
extract($data);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/main.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/selection.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <title>NomNom</title>
</head>

<body>
    <?PHP include 'assets/includes/header.php' ?>
    <?PHP include 'assets/includes/selection.php' ?>
    <main>
        <div class="page">
            <div class="centerpage">
                <div class="title">
                    <h1 class="firsth1">Рецепты</h1>
                    <p class="titlep">
                        Ищите рецепты, выбирая категорию блюда, его подкатегорию, кухню
                        или меню. А в дополнительных фильтрах можно искать по нужному (или
                        ненужному) ингредиенту: просто начните писать его название и сайт
                        подберет соответствующий.
                    </p>
                </div>
                <div class="mainpage">
                    <p class="mainsearch">Найдено <?php echo $totalRecipes ?> рецепта</p>
                    <?php
                    foreach ($resultoption as $recipe) {
                    ?>
                        <a href="#" onclick="gotoRecipePage(<?php echo htmlspecialchars($recipe['Id']) ?>)">
                            <div class="recipe">
                                <div class="left3">
                                    <img src="<?= htmlspecialchars($recipe['ResultImage']) ?>" alt="<?= htmlspecialchars($recipe['Name']) ?>" />
                                </div>
                                <div class="right3">
                                    <div class="top">
                                        <p class="category"><?= htmlspecialchars($recipe['Category']) ?></p>
                                        <p class="dot">•</p>
                                        <p class="kitchen"><?= htmlspecialchars($recipe['Kitchen']) ?></p>
                                    </div>
                                    <img src="./assets/images/whitelogo2.png" class="logo" alt="логотип" />
                                    <p class="dishname"><?= htmlspecialchars($recipe['Name']) ?></p>
                                    <p class="author">Автор: <?php
                                                                $stmt_author = $pdo->prepare("SELECT FirstName, SecondName FROM `User` WHERE `Id` = ?");
                                                                $stmt_author->execute([$recipe['IdUser']]);
                                                                $res = $stmt_author->fetch(PDO::FETCH_ASSOC);
                                                                if ($res) {
                                                                    echo htmlspecialchars($res["FirstName"]) . " " . htmlspecialchars($res["SecondName"]);
                                                                }
                                                                ?></p>
                                    <div class="middle">
                                        <div class="topmiddle">
                                            <button class="mainingridients"
                                                onclick="showIngredientsList(<?php echo htmlspecialchars($recipe['Id']) ?>)">
                                                <p>
                                                    <?php $ingridients = explode(",", $recipe['Ingridients']);
                                                    echo count($ingridients) . " ингредиентов" ?>
                                                </p>
                                                <img src="./assets/images/arrowDown.png" alt="стрелка" />
                                            </button>
                                            <div class="ingredientsList" style="display: none;"
                                                id="ingridientsList<?php echo htmlspecialchars($recipe['Id']) ?>">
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
                                                        $stmt_ingredients = $pdo->prepare("SELECT Ingridients FROM `Recipe` WHERE `Id` = ?");
                                                        $stmt_ingredients->execute([$recipe["Id"]]);
                                                        $allingredients = $stmt_ingredients->fetch(PDO::FETCH_ASSOC);

                                                        $resingredients = $allingredients ? explode(',', $allingredients["Ingridients"]) : [];
                                                        foreach ($resingredients as $ingredient) {
                                                            $ingredientname = explode(':', $ingredient);
                                                        ?>
                                                            <div class="ingridient">
                                                                <p class="ingridientname">
                                                                    <?php echo htmlspecialchars($ingredientname[0]) ?>
                                                                </p>
                                                                <p class="ingridientstrip"></p>
                                                                <p class="ingridientgram">
                                                                    <?php echo htmlspecialchars($ingredientname[1] ?? '') ?>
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
                                                    <img src="./assets/images/pot.png" class="pot" alt="кастрюля" />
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
                                                    <img src="./assets/images/stopwatch.png" class="stopwatch"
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
                                            <button onclick="event.preventDefault(); event.stopPropagation();addToRecipeBook(
                                                <?php if (isset($user['Id'])) {
                                                    echo htmlspecialchars($user['Id']);
                                                } else {
                                                    echo 0;
                                                } ?>,
                                                <?php echo htmlspecialchars($recipe['Id']) ?>)">
                                                <div class="addtobook" id="addtobook<?php echo htmlspecialchars($recipe['Id']) ?>">
                                                    <img src="./assets/images/best2.png" alt="флаг сохранения" />
                                                    <p>
                                                        Добавить в книгу рецептов
                                                    </p>
                                                </div>
                                                <div class="removefrombook" id="removefrombook<?php echo htmlspecialchars($recipe['Id']) ?>">
                                                    <img src="./assets/images/best.png" alt="флаг сохранения" />
                                                    <p>
                                                        Удалить из книги рецептов
                                                    </p>
                                                </div>
                                            </button>
                                        </div>
                                        <div class="about">
                                            <div class="other">
                                                <div class="otherimg">
                                                    <img src="./assets/images/graybest.png" alt="избранное" />
                                                </div>
                                                <div class="count">
                                                    <p><?= htmlspecialchars($recipe['Saves']) ?></p>
                                                </div>
                                            </div>
                                            <div class="other">
                                                <div class="otherimg">
                                                    <img src="./assets/images/like.png" alt="" />
                                                </div>
                                                <div class="count">
                                                    <p><?= htmlspecialchars($recipe['Likes']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="modalBackdrop1" id="modalbackDrop1">
                <div class="modal1">
                    <h2>
                        Для добавления в книгу рецептов зарегистрируйтесь на сайте
                    </h2>
                    <button onclick="handleCloseModal1()">OK</button>
                </div>
            </div>
        </div>
    </main>
    <?PHP include 'assets/includes/footer.php' ?>
</body>
<script src="assets/js/mainpage.js"></script>

</html>
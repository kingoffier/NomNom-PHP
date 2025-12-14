<?PHP
session_start();
require_once "assets/php/connect.php";
$idrecipes = [];
$user = null;
$id = null;
if (isset($_SESSION["user"])) {
    $login = $_SESSION["user"];
    $stmtUser = $pdo->prepare("SELECT * FROM `User` WHERE `Login` = ?");
    $stmtUser->execute([$login]);
    $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
    if ($user) {
        $id = $user["Id"];
        $stmtRecipeBook = $pdo->prepare("SELECT `IdRecipe` FROM `RecipeBook` WHERE `IdUser` = ?");
        $stmtRecipeBook->execute([$id]);
        $recipesid = $stmtRecipeBook->fetchAll(PDO::FETCH_ASSOC);
        foreach ($recipesid as $recipes) {
            array_push($idrecipes, $recipes["IdRecipe"]);
        }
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
    <link rel="stylesheet" href="assets/css/recipebook.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <link rel="stylesheet" href="assets/css/selection.css">
    <title>RecipeBook</title>
</head>

<body>
    <?PHP include 'assets/includes/header.php' ?>
    <?PHP include 'assets/includes/selection.php' ?>
    <main>
        <div>
            <div class="page">
                <div class="centerpage">
                    <div class="title">
                        <h1 class="firsth1">Моя книга рецептов</h1>
                        <p class="titlep">То, что я люблю</p>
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
                    <div class="allrecipes">
                        <a>
                            <?php
                            $recipes = $pdo->query("SELECT * FROM `Recipe`");
                            while ($recipe = $recipes->fetch(PDO::FETCH_ASSOC)) {
                                if (in_array($recipe['Id'], $idrecipes)) {
                                    ?>
                                    <div class="recipe" id="recipe<?php echo htmlspecialchars($recipe['Id']) ?>"
                                        data-saves="<?php echo htmlspecialchars($recipe['Saves']) ?>"
                                        data-date="<?php echo htmlspecialchars($recipe['CreatedAt']) ?>" data-time="<?php $time = explode(":", $recipe['Time']);
                                        $totalMinutes = 0;
                                        if (count($time) >= 2) {
                                            $hours = (int)$time[0];
                                            $minutes = (int)$time[1];
                                            $totalMinutes = $hours * 60 + $minutes;
                                        }
                                        echo htmlspecialchars($totalMinutes); ?>">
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
                                                $stmtAuthor = $pdo->prepare("SELECT FirstName, SecondName FROM `User` WHERE `Id` = ?");
                                                $stmtAuthor->execute([$recipe['IdUser']]);
                                                $res = $stmtAuthor->fetch(PDO::FETCH_ASSOC);
                                                
                                                if ($res) {
                                                    echo htmlspecialchars($res["FirstName"] . " " . $res["SecondName"]);
                                                } else {
                                                    echo "Неизвестный автор";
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
                                                                    <p><?php
                                                                        if ($recipe['NumberServings'] > 4) {
                                                                            echo htmlspecialchars($recipe['NumberServings']) . " порций";
                                                                        } else {
                                                                            echo htmlspecialchars($recipe['NumberServings']) . " порции";
                                                                        } ?></p>
                                                                </div>
                                                            </div>
                                                            <ul class="ulingredientList">
                                                                <?php
                                                                $stmtIngredients = $pdo->prepare("SELECT Ingridients FROM `Recipe` WHERE `Id` = ?");
                                                                $stmtIngredients->execute([$recipe["Id"]]);
                                                                $allingredients = $stmtIngredients->fetch(PDO::FETCH_ASSOC);
                                                                $resingredients = $allingredients ? explode(',', $allingredients["Ingridients"]) : [];
                                                                foreach ($resingredients as $ingredient) {
                                                                    $ingredientname = explode(':', $ingredient);
                                                                    ?>
                                                                    <div class="ingridient">
                                                                        <p class="ingridientname">
                                                                            <?php echo htmlspecialchars($ingredientname[0] ?? '') ?>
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
                                                            <img src="assets/images/pot.png" class="pot" alt="кастрюля" />
                                                        </div>
                                                        <div class="righinfo">
                                                            <p><?php
                                                                if ($recipe['NumberServings'] > 4) {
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
                                                                $hours = (int)($time[0] ?? 0);
                                                                $minutes = (int)($time[1] ?? 0);

                                                                $time_str = '';
                                                                if ($hours > 0) {
                                                                    if ($hours == 1) {
                                                                        $time_str .= $hours . " час";
                                                                    } else {
                                                                        $time_str .= $hours . " часа";
                                                                    }
                                                                }
                                                                if ($minutes > 0) {
                                                                    if ($hours > 0) {
                                                                        $time_str .= " ";
                                                                    }
                                                                    $time_str .= $minutes . " минут";
                                                                }
                                                                echo htmlspecialchars(trim($time_str));
                                                                ?>
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="bottom">
                                                <div class="bot">
                                                    <button onclick="addToRecipeBook(
                                                    <?php echo (isset($user['Id'])) ? htmlspecialchars($id) : 0; ?>,
                                                    <?php echo htmlspecialchars($recipe['Id']) ?>)">
                                                        <div class="addtobook" id="addtobook<?php echo htmlspecialchars($recipe['Id']) ?>">
                                                            <img src="assets/images/best2.png" alt="флаг сохранения" />
                                                            <p>
                                                                Добавить в книгу рецептов
                                                            </p>
                                                        </div>
                                                        <div class="removefrombook"
                                                            id="removefrombook<?php echo htmlspecialchars($recipe['Id']) ?>">
                                                            <img src="assets/images/best.png" alt="флаг сохранения" />
                                                            <p>
                                                                Удалить из книги рецептов
                                                            </p>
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
        </div>
    </main>
    <?PHP include 'assets/includes/footer.php' ?>
</body>
<script src="assets/js/recipebook.js"></script>
</html>
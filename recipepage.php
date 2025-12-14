<?php
session_start();
require_once "assets/php/connect.php";

$user = null;
if (isset($_SESSION["user"])) {
    $login = $_SESSION["user"];
    $stmt = $pdo->prepare("SELECT * FROM `User` WHERE `Login`=?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
}

$idrecipe = (int) $_GET['id'];

$stmt_recipe = $pdo->prepare("SELECT * FROM `Recipe` WHERE `Id`=?");
$stmt_recipe->execute([$idrecipe]);
$resrecipe = $stmt_recipe->fetch(PDO::FETCH_ASSOC);

if (!$resrecipe) {
    die("Recipe not found.");
}

$stmt_steps = $pdo->prepare("SELECT * FROM `Images` WHERE `IdRecipe`=? ORDER BY `NumberStep`");
$stmt_steps->execute([$idrecipe]);
$resstepsinfo = $stmt_steps->fetchAll(PDO::FETCH_ASSOC);

$resingredients = explode(",", $resrecipe["Ingridients"]);

$stmt_name = $pdo->prepare("SELECT * FROM `User` WHERE `Id`=?");
$stmt_name->execute([$resrecipe['IdUser']]);
$res = $stmt_name->fetchAll(PDO::FETCH_ASSOC);

$stmt_count = $pdo->prepare("SELECT COUNT(*) FROM `Recipe` WHERE `IdUser`=?");
$stmt_count->execute([$resrecipe['IdUser']]);
$rescount = $stmt_count->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/recipepage.css">
    <link rel="stylesheet" href="assets/css/header.css">
    <link rel="stylesheet" href="assets/css/selection.css">
    <link rel="stylesheet" href="assets/css/footer.css">
    <title>Recipe</title>
</head>

<body>
    <?php include 'assets/includes/header.php' ?>
    <?php include 'assets/includes/selection.php' ?>
    <main>
        <div class="page">
            <div class="center">
                <div class="title">
                    <h1><?php echo htmlspecialchars($resrecipe['Name']) ?></h1>
                    <div class="options">
                        <div class="portions">
                            <img src="./assets/images/pot.png" class="pot" alt="кастрюля" />
                            <p class="p1"><?php echo htmlspecialchars($resrecipe['NumberServings']) ?></p>
                        </div>
                        <div class="portions">
                            <img src="./assets/images/stopwatch.png" class="stopwatch" alt="часы" />
                            <p class="p2"><?php
                                            $time = explode(":", $resrecipe['Time']);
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
                                            } ?></p>
                        </div>
                        <div class="strip"></div>
                        <button class="saves" onclick="addToRecipeBook(
                                                        <?php if (isset($user['Id'])) {
                                                            echo (int) $user['Id'];
                                                        } else {
                                                            echo 0;
                                                        } ?>,
                                                        <?php echo (int) $resrecipe['Id'] ?>)">
                            <div class="addtobook" id="addtobook<?php echo (int) $resrecipe['Id'] ?>">
                                <img class="best" src="./assets/images/best2.png" alt="сохранить" />
                                <p>Добавить в книгу рецептов</p>
                            </div>
                            <div class="removefrombook" id="removefrombook<?php echo (int) $resrecipe['Id'] ?>">
                                <img class="best" src="./assets/images/best.png" alt="сохранить" />
                                <p>Удалить из книги рецептов</p>
                            </div>
                        </button>
                        <div class="likes">
                            <img class="like" src="./assets/images/like.png" alt="" />
                            <p class="countlikes"><?php echo htmlspecialchars($resrecipe['Likes']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="dishnameblock">
                    <div class="dishname">
                        <img src="recipe.resultImage" alt="" />
                    </div>
                </div>
                <div class="description">
                    <div class="alldescription">
                        <fieldset class="author">
                            <legend>Автор рецепта</legend>
                            <div class="centerauthor">
                                <div class="leftAvatar">
                                    <img src="<?php echo htmlspecialchars($res[0]['AvatarUrl']) ?>" alt="" />
                                    <div class="userinfo">
                                        <p class="name">
                                            Автор: <?php
                                                    echo htmlspecialchars($res[0]["FirstName"] . " " . $res[0]["SecondName"]) ?>
                                        </p>
                                        <p class="countrecipe"><?php
                                                                echo htmlspecialchars($rescount) ?> рецепта</p>
                                    </div>
                                </div>
                                <div class="rightAvatar">
                                    <button>Подписаться</button>
                                </div>
                            </div>
                        </fieldset>
                    </div>
                    <div class="recipehistory">
                        <?php $history = explode("/", $resrecipe['RecipeHistory']); ?>
                        <p class="titlehistory"><?php if (isset($history[0]) && $history[0]) echo htmlspecialchars($history[0]) ?></p>
                        <p><?php if (isset($history[1]) && $history[1]) echo htmlspecialchars($history[1]) ?></p>
                    </div>
                    <div class="calories">
                        <p class="caloriestitle">
                            Энергетическая ценность на порцию
                        </p>
                        <div class="countcalories">
                            <div class="option">
                                <p class="optionname">Калорийность</p>
                                <p class="numbercalories"><?php echo htmlspecialchars($resrecipe['Calories']) ?></p>
                                <p class="caloriesname">Ккал</p>
                            </div>
                            <div class="option">
                                <p class="optionname">Белки</p>
                                <p class="numbercalories"><?php echo htmlspecialchars($resrecipe['Proteins']) ?></p>
                                <p class="caloriesname">Грамм</p>
                            </div>
                            <div class="option">
                                <p class="optionname">Жиры</p>
                                <p class="numbercalories"><?php echo htmlspecialchars($resrecipe['Fats']) ?></p>
                                <p class="caloriesname">Грамм</p>
                            </div>
                            <div class="option">
                                <p class="optionname">Углеводы</p>
                                <p class="numbercalories"><?php echo htmlspecialchars($resrecipe['Carbs']) ?></p>
                                <p class="caloriesname">Грамм</p>
                            </div>
                        </div>
                    </div>
                    <div class="ingridients">
                        <p class="ingridientstitle">Ингредиенты</p>
                        <?php foreach ($resingredients as $ingredient) {
                            $name = explode(":", $ingredient);
                        ?>
                            <div class="allingridients">
                                <div class="ingridient">
                                    <p class="ingridientname"><?php echo htmlspecialchars($name[0]) ?></p>
                                    <p class="ingridientstrip"></p>
                                    <p class="ingridientgram"><?php echo htmlspecialchars($name[1]) ?></p>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="instruction">
                        <p class="ingridientstitle">
                            Инструкция приготовления
                        </p>
                        <?php foreach ($resstepsinfo as $step) {
                        ?>
                            <div class="step">
                                <img src="<?php echo htmlspecialchars($step['ImageUrl']) ?>" alt="фотография рецепта" />
                                <div class="stepformula">
                                    <p class="numberstep"><?php echo htmlspecialchars($step['NumberStep']) ?></p>
                                    <p class="stepdescription">
                                        <?php echo htmlspecialchars($step['StepFormula']) ?>
                                    </p>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <?php if ($resrecipe['RecipeTip']) { ?>
                        <div class="recipetip">
                            <fieldset class="author">
                                <legend>Совет к рецепту</legend>
                                <div class="centerrecipetip">
                                    <?php echo htmlspecialchars($resrecipe['RecipeTip']) ?>
                                </div>
                            </fieldset>
                        </div>
                    <?php } ?>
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
    <?php include 'assets/includes/footer.php' ?>
</body>
<script>
    var element = document.getElementById("modalbackDrop1");
    element.style.display = "none";
    fetch("assets/php/getRecipeBook.php", {
            method: "GET",
            headers: {
                "Content-Type": "application/json",
            },
        })
        .then((response) => response.json())
        .then((data) => {
            const buttons = document.querySelectorAll('[id^="addtobook"]');
            buttons.forEach((btn) => {
                $id = btn.id.slice(-1);
                for (let index = 0; index < data.length; index++) {
                    const element = data[index].IdRecipe;
                    if ($id == element) {
                        var buttonadd = document.getElementById("addtobook" + $id);
                        var buttonremove = document.getElementById("removefrombook" + $id);
                        buttonadd.style.display = "none";
                        buttonremove.style.display = "flex";
                    }
                }
            });
        })
        .catch((error) => console.error("Ошибка:", error));

    function addToRecipeBook(idUser, idRecipe) {
        if (idRecipe && idUser != 0) {
            var buttonadd = document.getElementById("addtobook" + idRecipe);
            var buttonremove = document.getElementById("removefrombook" + idRecipe);
            if (
                buttonremove.style.display === "none" ||
                buttonremove.style.display === ""
            ) {
                fetch("assets/php/addToRecipeBook.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: "recipe_id=" +
                            encodeURIComponent(idRecipe) +
                            "&user_id=" +
                            encodeURIComponent(idUser),
                    })
                    .then((response) => response.text())
                    .then((data) => {
                        if (data == "OK") {
                            buttonadd.style.display = "none";
                            buttonremove.style.display = "flex";
                        }
                    })
                    .catch((error) => console.error("Ошибка:", error));
            } else {
                fetch("assets/php/deleteFromRecipeBook.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                        },
                        body: "recipe_id=" +
                            encodeURIComponent(idRecipe) +
                            "&user_id=" +
                            encodeURIComponent(idUser),
                    })
                    .then((response) => response.text())
                    .then((data) => {
                        if (data == "OK") {
                            buttonremove.style.display = "none";
                            buttonadd.style.display = "flex";
                        }
                    })
                    .catch((error) => console.error("Ошибка:", error));
            }
        } else {
            var element = document.getElementById("modalbackDrop1");
            element.style.display = "flex";
        }
    }

    function handleCloseModal1() {
        var element = document.getElementById("modalbackDrop1");
        element.style.display = "none";
    }
</script>

</html>
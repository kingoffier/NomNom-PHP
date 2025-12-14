<?PHP
session_start();
require_once "assets/php/connect.php";
$user = null;
$id = null;
if (isset($_SESSION["user"])) {
  $login = $_SESSION["user"];
  $stmt = $pdo->prepare("SELECT * FROM `User` WHERE `Login` = ?");
  $stmt->execute([$login]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  $id = $user["Id"] ?? null;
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
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="assets/css/recipeadd.css">
  <link rel="stylesheet" href="assets/css/header.css">
  <link rel="stylesheet" href="assets/css/footer.css">
  <link rel="stylesheet" href="assets/css/selection.css">
  <title>RecipeAdd</title>
</head>

<body>
  <?PHP include 'assets/includes/header.php' ?>
  <?PHP include 'assets/includes/selection.php' ?>
  <main>
    <form method="POST">
      <div class="page">
        <div class="center">
          <textarea placeholder="Название рецепта" autoComplete="on" class="namedish"></textarea>
          <div class="allparameters">
            <div class="parameters">
              <div>
                <span class="title">Кол-во порций</span>
                <div class="count">
                  <button type="button" onclick="decreasePortions()">
                    -
                  </button>
                  <div class="numbers">
                    <input type="number" autoComplete="on" inputMode="decimal" step="1" id="portions"
                      class="countPortion" value="1" onchange="alwaysmorezero()" />
                  </div>
                  <button type="button" onclick="increasePortions()">
                    +
                  </button>
                </div>
              </div>
              <div>
                <span class="title">Время приготовления</span>
                <div class="alltime">
                  <div class="tim">
                    <div class="hours">
                      <div class="counthours">
                        <input placeholder="0" type="number" name="input" class="inputhours"></input>
                      </div>
                      <span>Час(ов)</span>
                      <div class="countminutes">
                        <input placeholder="0" type="number" name="input" class="inputminutes"></input>
                        <span>Минут</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="allcalories">
            <div class="centercalories">
              <div class="caloriesoptions">
                <span class="title">Всего калорий</span>
                <div class="alltime">
                  <div class="calories2">
                    <div class="countcalories">
                      <input placeholder="0" type="number" name="input"></input>
                      <span>Калорий</span>
                    </div>
                    <div class="countcalories1">
                      <input placeholder="0" type="number" name="input" class="proteins"></input>
                      <span>Белки</span>
                    </div>
                    <div class="countcalories1">
                      <input placeholder="0" type="number" name="input" class="fats"></input>
                      <span>Жиры</span>
                    </div>
                    <div class="countcalories1">
                      <input placeholder="0" type="number" name="input" class="carbs"></input>
                      <span>Углеводы</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="photo">
            <span class="spanphoto">Фото готового блюда</span>
            <div class="photoupload">
              <label class="labelphoto">
                <input type="file" id="file" accept="image/*" onchange="handlePhotoChange()" />
                <div class="all">
                  <img src="" alt="Предпросмотр" class="resultimg" id="resultimage" />
                  <div class="description" id="desc">
                    <img src="assets/images/uploadimage.png" alt="" />
                    <span class="addphoto">
                      Добавить фото <br />
                      (Загрузить)
                    </span>
                    <span class="howdo">
                      Перетащите фотографии сюда <br />
                      или нажмите на иконку
                    </span>
                  </div>
                </div>
              </label>
            </div>
          </div>
          <div class="allparameters">
            <div class="centercategories">
              <div class="left">
                <span class="title">Категория блюда</span>
                <div>
                  <select class="choice">
                    <option value="value1">Выберите категорию</option>
                    <option value="Завтрак">Завтрак</option>
                    <option value="Обед">Обед</option>
                    <option value="Ужин">Ужин</option>
                    <option value="Другое">Другое</option>
                  </select>
                </div>
              </div>
              <div class="right">
                <span class="title">Национальная кухня</span>
                <div class="kitchen">
                  <select class="choice">
                    <option value="value1">Выберите кухню</option>
                    <option value="Русская кухня">Русская кухня</option>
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
                    <option value="Другая кухня">Другая кухня</option>
                  </select>
                </div>
              </div>
            </div>
          </div>
          <div class="strip1"></div>
          <div class="allparameters">
            <div class="centerhistory">
              <div class="history">
                <span>История к рецепту</span>
                <p>
                  Расскажите о вашем рецепте больше, добавив к нему историю
                </p>
              </div>
              <div class="historyItem" id="historyItem">
                <div class="historytitle">
                  <span>Название истории</span>
                  <div class="titleinput">
                    <input class="titlehistory" type="text" placeholder="История к рецепту «…»" onChange="" />
                  </div>
                </div>
                <div class="historytitle">
                  <span>Описание истории</span>
                  <div class="titleinput">
                    <textarea type="text" class="historydesc"
                      placeholder="Например, историю о том, как вам удалось узнать секрет настоящего узбекского плова, или о том, как вы лично изобрели новый способ приготовления яиц-пашот. "></textarea>
                  </div>
                </div>
              </div>
              <button class="historybutton" type="button" onclick="toggleHistory()">
                <div class="addhistory">
                  <div id="deletehistory">
                    <img src="assets/images/minus.png" alt="минус" />
                    <span class="deletehistory">
                      Удалить историю
                    </span>
                  </div>
                  <div id="addhistory">
                    <img src="assets/images/plus.png" alt="плюс" />
                    <span class="addhistory">
                      Добавить историю
                    </span>
                  </div>
                </div>
              </button>
            </div>
          </div>
          <div class="strip1"></div>
          <div class="allhistory">
            <div class="centerhistory">
              <div class="history">
                <span>Ингредиенты</span>
                <p>
                  Укажите все ингредиенты, которые необходимы для
                  приготовления <br />и подачи данного блюда
                </p>
              </div>
              <div class="ingridients" id="ingredientsContainer">
              </div>
              <button type="button" class="historybutton" id="addIngredientBtn">
                <div class="addhistory">
                  <img src="assets/images/plus.png" alt="" />
                  <span>Добавить ингредиент</span>
                </div>
              </button>
            </div>
          </div>
          <div class="strip1"></div>
          <div class="instruction">
            <div class="centerinstruction">
              <div class="history">
                <span>Пошаговая инструкция</span>
                <p>
                  Пошаговая иструкция поможет начинающим приготовить ваш
                  рецепт.
                  <br />
                  Мы рекомендуем разбивать рецепт минимум на 5 шагов
                </p>
              </div>
              <div class="steps" id="stepsContainer">
              </div>
              <button class="stepsbutton" type="button" id="addSteptBtn">
                <div class="addsteps">
                  <img src="assets/images/plus.png" alt="" />
                  <span>Добавить шаг</span>
                </div>
              </button>
            </div>
          </div>
          <div class="strip1"></div>
          <div class="advice">
            <div class="centeradvice">
              <div class="history">
                <span>Совет к рецепту</span>
              </div>
              <div class="title">
                <span class="lefttitle">Примечание</span>
                <span class="righttitle">0 / 5000</span>
              </div>
              <div class="descarea">
                <textarea class="tipdesc"
                  placeholder="Используйте поле примечание для описания альтернативного способа приготовления блюда или вариантов замены ингредиентов"></textarea>
              </div>
              <div>
                <p class="error" id="error1">● Неправильный формат времени приготовления</p>
                <p class="error" id="error2">● Выберите итоговое изображение</p>
                <p class="error" id="error3">● Выберите категорию</p>
                <p class="error" id="error4">● Выберите кухню</p>
                <p class="error" id="error5">● Не все обязательные поля заполнены</p>
                <p class="error" id="error6">● Не вся инструкция к рецепту заполнена</p>
                <p class="error" id="error7">● Перед добавлением рецепта зарегистрируйтесь на сайте</p>
              </div>
            </div>
            <input type="button" value="Добавить рецепт" class="addrecipe" name="addBtn" onclick="addRecipe()" />
          </div>
        </div>
      </div>
    </form>
    <div id="modalBackdrop12">
      <div class="modalBackdrop">
        <div class="modal">
          <h2>Вы добавили рецепт</h2>
          <button onclick="handleCloseModal12()">OK</button>
        </div>
      </div>
    </div>
  </main>
  <?PHP include 'assets/includes/footer.php' ?>
</body>
<script>
  let ingredients = <?php echo json_encode($ingredients, JSON_HEX_TAG); ?>;
  let steps = <?php echo json_encode($steps, JSON_HEX_TAG); ?>;
</script>
<script src="assets/js/recipeadd.js"></script>

</html>
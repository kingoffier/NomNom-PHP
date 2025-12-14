<?PHP
session_start();
require_once "assets/php/connect.php";
if (isset($_SESSION["user"])) {
    $loginuser = $_SESSION["user"];
} else {
    $loginuser = "";
}
?>
<header>
    <div class="center1">
        <div class="left1">
            <ul class="leftmenu">
                <a href="../../index.php">
                    <li>
                        <picture>
                            <source srcset="assets/images/phonemenu.png" media="(max-width: 1192px)">
                            <img class="navlogo" src="assets/images/whitelogo1.png" alt="Логотип" />
                        </picture>
                    </li>
                </a>
                <li>
                    <a href="#">
                        Рецепты
                    </a>
                </li>
                <li>
                    <a href="">ЖУРНАЛ «ЕДА» №117 (179)</a>
                </li>
                <li>
                    <a href="">Школа «еды»</a>
                </li>
                <li>
                    <a href="">Идеи</a>
                </li>
                <li>
                    <a href="">Авторы</a>
                </li>
                <li>
                    <a href="">База</a>
                </li>
            </ul>
        </div>
        <div class="right1">
            <ul class="righmenu">
                <li class="rightli">
                    <div class="border">
                        <div class="container" onclick="openSearchModal()">
                            <div class="search">
                                <img src="assets/images/search.png" alt="Поиск" />
                            </div>
                            <div class="phonehidden">
                                <button>Поиск по сайту</button>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="rightli">
                    <button class="container">
                        <?php if (isset($_SESSION["user"])): ?>
                            <div class="enter" id="dropdown" onclick="myFunction1()">
                                <a href="#" class="dropbtn">
                                    <img src="<?= htmlspecialchars($user['AvatarUrl']) ?>" alt="Повар" />
                                    <p><?= htmlspecialchars($user['Login']) ?></p>
                                </a>
                                <div id="myDropdown" class="dropdown-content">
                                    <p class="getrecipes" onclick="getmyRecipes()">Посмотреть свои рецепты</p>
                                    <p class="logout" onclick="logoutAccount()">Выйти</p>
                                </div>
                            </div>
                        <?php endif; ?>
                        <?php if (!isset($_SESSION["user"])): ?>
                            <div class="enter">
                                <a href="../../authorisation.php">
                                    <img src="assets/images/cooker.png" alt="Повар" />
                                    <p>Войти</p>
                                </a>
                            </div>
                        <?php endif; ?>
                    </button>
                </li>
                <li class="rightli">
                    <button class="container" onclick="gotoRecipeBook(<?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>)">
                        <div class="save">
                            <img src="assets/images/best.png" alt="Закладка" />
                        </div>
                        <a>
                            <div class="phonehidden">
                                <p>Моя книга рецептов</p>
                            </div>
                        </a>
                    </button>
                </li>
                <li>
                    <a onclick="addRecipe(<?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>)">
                        <button class="add">Добавить рецепт</button>
                    </a>
                </li>
            </ul>
        </div>
        <div class="modalBackdrop5" id="modalbackDrop5">
            <div class="modal5">
                <h2>
                    Для добавления рецептов зарегистрируйтесь на сайте
                </h2>
                <button onclick="handleCloseModal5()">OK</button>
            </div>
        </div>
        <div class="modalBackdrop5" id="modalbackDrop8">
            <div class="modal5">
                <h2>
                    Для просмотра книги рецептов зарегистрируйтесь на сайте
                </h2>
                <button onclick="handleCloseModal5()">OK</button>
            </div>
        </div>
        <div class="headermodalBackdrop" id="headermodalBackdrop">
            <div class="headermodal">
                <div class="search">
                    <img src="assets/images/whitelogo2.png" alt="Логотип" class="searchlogo" />
                    <div class="stringsearch">
                        <img src="assets/images/search.png" alt="" />
                        <input type="text" placeholder="Поиск по рецептам,ингридиентам,статьям в журнале"
                             />
                    </div>
                    <button class="closemodal" onclick="handleCloseModal()">
                        <img src="assets/images/krestik.png" alt="" />
                    </button>
                </div>
                <div class="recipes">
                    <div class="leftrecipes"></div>
                    <div class="recipescenter">
                        <p>Рецепты</p>
                        <div class="result">
                            <p class="noResults">
                                Ничего не нашли по вашему запросу
                            </p>
                            <img src="item.photourl" alt="" />
                            <div class="searchright">
                                <p></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<script src="assets/js/header.js">
</script>
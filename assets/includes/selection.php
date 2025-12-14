<fieldset>
    <legend>Подбор рецептов</legend>
    <div class="center2">
        <div class="left2">
            <select class="first">
                <option value="value1">
                    Любая кухня
                </option>
                <option value="Русская кухня">Русская кухня</option>
                <option value="Итальянская кухня">Итальянская кухня</option>
                <option value="Грузинская кухня">Грузинская кухня</option>
                <option value="Американская кухня">Американская кухня</option>
                <option value="Французская кухня">Французская кухня</option>
            </select>
            <select class="second">
                <option value="value1">
                    Время приготовления
                </option>
                <option value="30">&lt; 30 минут</option>
                <option value="меньше 1">&lt; 1 часа</option>
                <option value="больше 1">&gt; 1 часа</option>
            </select>
            <select class="third">
                <option value="value1">
                    Сложность готовки
                </option>
                <option value="Новичок">Новичок</option>
                <option value="Обычная">Обычная</option>
                <option value="Профи">Профи</option>
            </select>
            <select class="forth">
                <option value="value1">
                    Прием пищи
                </option>
                <option value="Завтрак">Завтрак</option>
                <option value="Обед">Обед</option>
                <option value="Ужин">Ужин</option>
            </select>
        </div>
        <div class="right2">
            <button class="pickup" onclick="getRecipes()">Подобрать рецепты</button>
        </div>
    </div>
</fieldset>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const selects = document.querySelectorAll("select");
        selects.forEach((select, index) => {
            const savedValue = localStorage.getItem(`select${index}`);
            if (savedValue) {
                select.value = savedValue;
            }
            select.addEventListener("change", () => {
                localStorage.setItem(`select${index}`, select.value);
            });
        });
    });

    function getRecipes() {
        let difficulty = document.querySelector(".third").value;
        let time = document.querySelector(".second").value;
        let kitchen = document.querySelector(".first").value;
        let category = document.querySelector(".forth").value;
        window.location.href = `optionrecipes.php?difficulty=${difficulty}&time=${time}&kitchen=${kitchen}&category=${category}`;
    }
</script>
document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("headermodalBackdrop");
  const input = modal.querySelector(".stringsearch input");
  const resultContainer = modal.querySelector(".result");
  window.openSearchModal = function () {
    const dropdown = document.getElementById("myDropdown");
    const modal = document.getElementById("headermodalBackdrop");
    if (dropdown && dropdown.classList.contains("show")) {
      dropdown.classList.remove("show");
    }
    if (modal) {
      modal.style.display = "flex";
      document.body.classList.add("modal-open");
    }
  };
  window.handleCloseModal = function () {
    const modal = document.getElementById("headermodalBackdrop");
    if (modal) {
      modal.style.display = "none";
      document.body.classList.remove("modal-open");
    }
  };
  async function searchRecipes(query) {
    if (!query.trim()) {
      resultContainer.innerHTML = '<p class="noResults">Введите запрос...</p>';
      return;
    }
    try {
      const response = await fetch(
        `assets/php/search.php?query=${encodeURIComponent(query)}`
      );
      const data = await response.json();
      if (data.length === 0) {
        resultContainer.innerHTML =
          '<p class="noResults">Ничего не найдено</p>';
        return;
      }
      resultContainer.innerHTML = data
        .map(
          (item) => `
                <a class="recipe-item" onclick="gotoRecipePage(${item.Id})">
                        <img src="${item.ResultImage}" alt="${item.Name}" class="recipe-thumb" />
                    <div class="searchright">
                        <p class="recipecat">${item.Category} • ${item.Kitchen}</p>
                        <p class="recipename">${item.Name}</p>
                    </div>
                </a>`
        )
        .join("");
    } catch (err) {
      console.error("Ошибка запроса:", err);
      resultContainer.innerHTML = '<p class="noResults">Ошибка поиска</p>';
    }
  }
  let timeout;
  input.addEventListener("input", () => {
    clearTimeout(timeout);
    timeout = setTimeout(() => searchRecipes(input.value), 400);
  });
  window.myFunction1 = function () {
    document.getElementById("myDropdown").classList.toggle("show");
  };
  window.logoutAccount = function () {
    try {
      fetch("assets/php/logout.php", {
        method: "POST",
      })
        .then((response) => response.text())
        .then((data) => {
          console.log("Удалили");
          if (data === "OK") {
            window.location.href = "index.php";
          } else {
            console.error("Ошибка выхода:", result);
            alert("Не удалось выйти. Попробуйте снова.");
          }
        });
    } catch (err) {
      console.error("Ошибка при запросе:", err);
    }
  };
  window.getmyRecipes = function () {
    window.location.href = "myrecipes.php";
  };
  window.gotoRecipePage = function (idRecipe) {
    if (!idRecipe) {
      alert("ID рецепта не передан!");
      return;
    }
    window.location.href = `recipepage.php?id=${idRecipe}`;
  };
});
var element = document.getElementById("modalbackDrop5");
element.style.display = "none";
var element2 = document.getElementById("modalbackDrop8");
element2.style.display = "none";

function addRecipe(isLoggin) {
  if (isLoggin) {
    window.location.href = `recipeadd.php`;
  } else {
    var element = document.getElementById("modalbackDrop5");
    element.style.display = "flex";
  }
}

function handleCloseModal5() {
  var element = document.getElementById("modalbackDrop5");
  element.style.display = "none";
  var element2 = document.getElementById("modalbackDrop8");
  element2.style.display = "none";
}
function gotoRecipeBook(isLoggin) {
  if (isLoggin) {
    window.location.href = "recipebook.php";
  } else {
    var element = document.getElementById("modalbackDrop8");
    element.style.display = "flex";
  }
}

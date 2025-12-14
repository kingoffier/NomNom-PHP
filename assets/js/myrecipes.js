let isPopular = true;
let isDate = true;
let isTime = true;
document.addEventListener("DOMContentLoaded", () => {
  const filterList = document.querySelector(".rightfilter");
  filterList.addEventListener("click", (event) => {
    const button = event.target.closest(".namefilter");
    if (!button) return;
    const sortType = button.dataset.sort;
    console.log("Фильтруем по:", sortType);
    sortRecipes(sortType);
  });
});
function sortRecipes(sortType) {
  const recipes = Array.from(document.querySelectorAll(".recipe"));
  const arrowDown = document.querySelectorAll("#arrowDown");
  const arrowUp = document.querySelectorAll("#arrowUp");
  let direction = 1;
  if (sortType === "popular") {
    if (isPopular) {
      direction = -1;
      isPopular = false;
      arrowUp[0].style.display = "none";
      arrowDown[0].style.display = "block";
    } else {
      direction = 1;
      isPopular = true;
      arrowUp[0].style.display = "block";
      arrowDown[0].style.display = "none";
    }
  }

  if (sortType === "date") {
    if (isDate) {
      direction = -1;
      isDate = false;
      arrowUp[1].style.display = "none";
      arrowDown[1].style.display = "block";
    } else {
      direction = 1;
      isDate = true;
      arrowUp[1].style.display = "block";
      arrowDown[1].style.display = "none";
    }
  }

  if (sortType === "time") {
    if (isTime) {
      direction = -1;
      isTime = false;
      arrowUp[2].style.display = "none";
      arrowDown[2].style.display = "block";
    } else {
      direction = 1;
      isTime = true;
      arrowUp[2].style.display = "block";
      arrowDown[2].style.display = "none";
    }
  }

  recipes.sort((a, b) => {
    if (sortType === "popular") {
      return direction * (a.dataset.saves - b.dataset.saves);
    }
    if (sortType === "date") {
      return direction * (new Date(a.dataset.date) - new Date(b.dataset.date));
    }
    if (sortType === "time") {
      return direction * (Number(a.dataset.time) - Number(b.dataset.time));
    }
  });

  const container = document.querySelector(".mainpage");
  container.innerHTML = "";
  recipes.forEach((r) => container.appendChild(r));
}
function gotoEditPage(idRecipe) {
  if (!idRecipe) {
    alert("ID рецепта не передан!");
    return;
  }
  window.location.href = `editrecipe.php?id=${idRecipe}`;
}
let idrec = 0;
function deleteRecipe(idRecipe) {
  let modal = document.getElementById("modalbackDrop1");
  modal.style.display = "flex";
  idrec = idRecipe;
}
function handleCloseModal1() {
  let modal = document.getElementById("modalbackDrop1");
  modal.style.display = "none";
}
function deleteRecipeModal() {
  if (!idrec) {
    alert("ID рецепта не передан!");
    return;
  } else {
    const formData = new FormData();
    formData.append("idrecipe", idrec);
    fetch("assets/php/deleteRecipe.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((data) => {
        if (data === "OK") {
          let modal = document.getElementById("modalbackDrop1");
          modal.style.display = "none";
          const recipeEl = document.getElementById(`recipe${idrec}`);
          if (recipeEl) recipeEl.remove();
        }
      })
      .catch((error) => console.error("Ошибка:", error));
  }
}
function showIngredientsList(id) {
  if (document.getElementById(id)) {
    var element = document.getElementById(id);
    if (element.style.display === "none") {
      element.style.display = "block";
    } else element.style.display = "none";
  } else console.log("Ошибка показа ингридиентов");
}
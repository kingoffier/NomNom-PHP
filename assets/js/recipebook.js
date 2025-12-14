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

  const container = document.querySelector(".allrecipes");
  container.innerHTML = "";
  recipes.forEach((r) => container.appendChild(r));
}
function addToRecipeBook(idUser, idRecipe) {
  if (document.getElementById(idRecipe) && idUser != 0) {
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
        body:
          "recipe_id=" +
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
        body:
          "recipe_id=" +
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

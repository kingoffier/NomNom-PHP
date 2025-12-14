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
function showIngredientsList(id) {
  if (document.getElementById(id)) {
    var element = document.getElementById(id);
    if (element.style.display === "none") {
      element.style.display = "block";
    } else element.style.display = "none";
  } else console.log("Ошибка показа ингридиентов");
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
function handleCloseModal1() {
  var element = document.getElementById("modalbackDrop1");
  element.style.display = "none";
}
function gotoRecipePage(idRecipe) {
  if (!idRecipe) {
    alert("ID рецепта не передан!");
    return;
  }
  window.location.href = `recipepage.php?id=${idRecipe}`;
}


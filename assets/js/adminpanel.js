let idrec = 0;
let idAuthor;
let resfile;
let file;
const resfileData = {};
const ingredientsData = {};
const stepsData = {};
let hasError = false;
let error = document.querySelectorAll('[id^="error"]');
error.forEach((row) => {
  row.style.display = "none";
});
let rows = document.querySelectorAll('[id^="editrecipe"]');
rows.forEach((row) => {
  row.style.display = "none";
});
let avatar;

function addRecipe() {
  let modal = document.getElementById("modalbackDrop2");
  modal.style.display = "flex";
}

function changeRecipeImage() {
  avatar = document.querySelector(".avatar").files[0];
}

function getAuthor(idRecipe) {
  const sel = document.getElementById(`authors${idRecipe}`);
  if (!sel) return;
  idAuthor = sel.value;
}
function handlePhotoChange(idRecipe) {
  resfileData[idRecipe] = document.querySelector(".resimg" + idRecipe).files[0];
}

function deleteRecipe(idRecipe) {
  let modal = document.getElementById("modalbackDrop1");
  modal.style.display = "flex";
  idrec = idRecipe;
}

function handleCloseModal2() {
  let modal = document.getElementById("modalbackDrop1");
  modal.style.display = "none";
  let modal2 = document.getElementById("modalbackDrop2");
  modal2.style.display = "none";
}

function deleteRecipeModal() {
  if (idrec == 0) {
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

function editRecipe(idRecipe) {
  rows = document.querySelectorAll(`#editrecipe${idRecipe}`);
  let date = document.querySelectorAll(".recipedate");
  rows.forEach((row) => {
    row.style.display =
      row.style.display === "table-row" ? "none" : "table-row";
    if (row.style.display === "table-row") {
      date.forEach((row) => {
        row.style.display = "none";
      });
    } else {
      date.forEach((row) => {
        row.style.display = "block";
      });
    }
  });
  const container = document.getElementById(`ingredientsoption${idRecipe}`);
  const container2 = document.getElementById(`stepsoption${idRecipe}`);
  let formData = new FormData();
  formData.append("idRecipe", idRecipe);
  fetch("assets/php/getAllParameters.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.json())
    .then((data) => {
      ingredientsData[idRecipe] = data.ingredients;
      stepsData[idRecipe] = data.steps;
      renderIngredients(container, idRecipe);
      renderSteps(container2, idRecipe);
      updateStepNumbers(idRecipe);
      const addBtn = document.getElementById(`addIngredientBtn${idRecipe}`);
      const newBtn = addBtn.cloneNode(true);
      addBtn.parentNode.replaceChild(newBtn, addBtn);
      newBtn.addEventListener("click", () => {
        const arr = ingredientsData[idRecipe];
        const last = arr[arr.length - 1];
        const newUid = last ? last.uid + 1 : 1;
        ingredientsData[idRecipe].push({
          uid: newUid,
          text: "",
          count: 0,
          unit: "",
        });
        renderIngredients(container, idRecipe);
      });
      const addBtn2 = document.getElementById(`addStepBtn${idRecipe}`);
      const newBtn2 = addBtn2.cloneNode(true);
      addBtn2.parentNode.replaceChild(newBtn2, addBtn2);
      newBtn2.addEventListener("click", () => {
        const arr = stepsData[idRecipe];
        const last = arr[arr.length - 1];
        const newUid = last ? last.uid + 1 : 1;
        stepsData[idRecipe].push({
          uid: newUid,
          text: "",
          photopreview: "",
          photourl: null,
        });
        renderSteps(container2, idRecipe);
        updateStepNumbers(idRecipe);
      });
    })
    .catch((error) => console.error("Ошибка:", error));
}

function renderSteps(container, idRecipe) {
  const steps = stepsData[idRecipe];
  container.innerHTML = "";
  steps.forEach((step, index) => {
    const row = document.createElement("div");
    row.classList.add("steps-row");
    row.dataset.uid = step.uid;
    row.innerHTML = `
        <div class="allstep">
            <div class="step">
                <div class="numeration">
                    <span class="numberstep" id="numberstep${idRecipe}">Шаг</span>
                </div>
                <div class="stepinfo">
                    <div class="leftstep">
                        <div class="upload">
                            <label class="photostep">
                                <input type="file" accept="image/*" onchange="handleStepPhotoChange(${idRecipe},${step.uid})" id='photostep${step.uid}' />
                                <div class="stepdescription">
                                    <img src="${step.photourl}" alt="Предпросмотр" class="resultimgstep" id="resphotostep${step.uid}" />
                                    <div class="description" id="descstep${step.uid}">
                                        <img src="assets/images/uploadimage.png" alt="" />
                                        <span class="addphoto">Добавить<br />фото</span>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>
                    <div class="rightstep">
                        <textarea placeholder="Инструкция к шагу приготовления"
                            onchange="changeStep(this.value, ${idRecipe},${step.uid})">${step.text}</textarea>
                    </div>
                </div>
            </div>
            <button type="button" class="removeHistoryBtn">✖</button>
        </div>
        `;
    row.querySelector(".removeHistoryBtn").addEventListener("click", () => {
      stepsData[idRecipe] = steps.filter((i) => i.uid !== step.uid);
      stepsData[idRecipe].forEach((s, idx) => {
        s.uid = idx + 1;
      });
      let formDelete = new FormData();
      formDelete.append("idRecipe", idRecipe);
      formDelete.append("step", step.uid);
      fetch("assets/php/deleteStep.php", {
        method: "POST",
        body: formDelete,
      })
        .then((response) => response.text())
        .then((data) => {
          console.log("Удален шаг из рецепта");
        });
      renderSteps(container, idRecipe);
      setTimeout(() => {
        updateStepNumbers(idRecipe);
      }, 0);
    });
    container.appendChild(row);
    let descstep = document.getElementById("descstep" + step.uid);
    let stepimg = document.getElementById("resphotostep" + step.uid);
    if (!step.photourl || step.photourl === "") {
      if (descstep) descstep.style.display = "flex";
      if (stepimg) stepimg.style.display = "none";
    } else {
      if (descstep) descstep.style.display = "none";
      if (stepimg) stepimg.style.display = "block";
    }
  });
}

function changeStep(val, idRecipe, uid) {
  const stepIndex = stepsData[idRecipe].findIndex((s) => s.uid === uid);
  if (stepIndex !== -1) {
    stepsData[idRecipe][stepIndex].text = val;
  }
}

function updateStepNumbers(idRecipe) {
  document.querySelectorAll(`.numberstep`).forEach((el, index) => {
    el.textContent = `Шаг ${index + 1}`;
  });
}

function renderIngredients(container, idRecipe) {
  const ingredients = ingredientsData[idRecipe];
  container.innerHTML = "";
  ingredients.forEach((ingredient, index) => {
    const row = document.createElement("div");
    row.classList.add("ingredient-row");
    row.dataset.uid = ingredient.uid;
    row.innerHTML = `
                <div class="resingredient" key="${index}" id="resingredient${index}">
                    <input type="text" class="ingredientname" value="${
                      ingredient.text || ""
                    }" onchange="changeIngredient(this.value,${index},${idRecipe})" id="ingredient${index}">
                    <p>Ингредиент #${index + 1}</p>
                    <input type="number" class="count" value="${
                      ingredient.count || ""
                    }" onchange="changeCountIngredient(this.value,${index},${idRecipe})">
                    <p>Кол-во</p>
                    <select onchange="changeUnitIngredient(this.value,${index},${idRecipe})" value="${
      ingredient.unit || ""
    }" id="selectingredients">
                        <option value="" ${
                          ingredient.unit === "" ? "selected" : ""
                        }>Ед.изм.</option>
                        <option value="г" ${
                          ingredient.unit === "г" ? "selected" : ""
                        }>г</option>
                        <option value="штука" ${
                          ingredient.unit === "штука" ? "selected" : ""
                        }>штука</option>
                        <option value="кусок" ${
                          ingredient.unit === "кусок" ? "selected" : ""
                        }>кусок</option>
                        <option value="литр" ${
                          ingredient.unit === "литр" ? "selected" : ""
                        }>литр</option>
                        <option value="мл" ${
                          ingredient.unit === "мл" ? "selected" : ""
                        }>мл</option>
                        <option value="стакан" ${
                          ingredient.unit === "стакан" ? "selected" : ""
                        }>стакан</option>
                        <option value="столовая ложка" ${
                          ingredient.unit === "столовая ложка" ? "selected" : ""
                        }>столовая ложка</option>              
                        <option value="чайная ложка" ${
                          ingredient.unit === "чайная ложка" ? "selected" : ""
                        }>чайная ложка</option>
                        <option value="по вкусу" ${
                          ingredient.unit === "по вкусу" ? "selected" : ""
                        }>по вкусу</option>
                        </select>
                    <button type="button" class="removeBtn">✖</button>
                </div>
                `;
    row.querySelector(".removeBtn").addEventListener("click", () => {
      if (ingredients.length > 2) {
        ingredientsData[idRecipe] = ingredients.filter(
          (i) => i.uid !== ingredient.uid
        );
        renderIngredients(container, idRecipe);
      }
    });
    container.appendChild(row);
  });
}

function changeIngredient(val, index, idRecipe) {
  ingredientsData[idRecipe][index]["text"] = val;
}

function changeCountIngredient(val, index, idRecipe) {
  ingredientsData[idRecipe][index]["count"] = val;
}

function changeUnitIngredient(val, index, idRecipe) {
  ingredientsData[idRecipe][index]["unit"] = val;
}

function handleStepPhotoChange(idRecipe, uid) {
  file = document.getElementById("photostep" + uid).files[0];
  if (file) {
    const resimg = document.getElementById("resphotostep" + uid);
    const desc = document.getElementById("descstep" + uid);
    desc.style.display = "none";
    resimg.style.display = "block";
    resimg.src = URL.createObjectURL(file);
    const stepIndex = stepsData[idRecipe].findIndex((s) => s.uid === uid);
    if (stepIndex !== -1) {
      stepsData[idRecipe][stepIndex].photourl = file;
    }
  }
}

function updateRecipe(idRecipe) {
  getAuthor(idRecipe);
  let formData1 = new FormData();
  let name = document.querySelector(".namedish" + idRecipe).value;
  let portions = document.querySelector(".countPortion" + idRecipe).value;
  let hours = document.querySelector(".inputhours" + idRecipe).value;
  let minutes = document.querySelector(".inputminutes" + idRecipe).value;
  let calories = document.querySelector(".calories" + idRecipe).value;
  let proteins = document.querySelector(".proteins" + idRecipe).value;
  let fats = document.querySelector(".fats" + idRecipe).value;
  let carbs = document.querySelector(".carbs" + idRecipe).value;
  let category = document.querySelectorAll(".choice" + idRecipe)[0].value;
  let kitchen = document.querySelectorAll(".choice" + idRecipe)[1].value;
  let likes = document.querySelector(".likes" + idRecipe).value;
  let saves = document.querySelector(".saves" + idRecipe).value;
  let date = document.querySelector(".date" + idRecipe).value;
  let author = idAuthor;
  let historyTitle = document.querySelector(".titlehistory" + idRecipe).value;
  let historyDesc = document.querySelector(".history" + idRecipe).value;
  let history = historyTitle + "/" + historyDesc;
  let resingredients = "";
  ingredientsData[idRecipe].forEach((ingredient) => {
    resingredients +=
      ingredient["text"] +
      ":" +
      ingredient["count"] +
      " " +
      ingredient["unit"] +
      ",";
  });
  let allingredients = resingredients.slice(0, -1);
  let tip = document.querySelector(".recipetip" + idRecipe).value;
  let restime = hours + ":" + minutes;
  if (resfileData[idRecipe]) {
    formData1.append("resimage", resfileData[idRecipe]);
  } else {
    formData1.append("resimage", "");
  }
  formData1.append("idrecipe", idRecipe);
  formData1.append("namedish", name);
  formData1.append("countportion", portions);
  formData1.append("time", restime);
  formData1.append("calories", calories);
  formData1.append("proteins", proteins);
  formData1.append("fats", fats);
  formData1.append("carbs", carbs);
  formData1.append("category", category);
  formData1.append("kitchen", kitchen);
  formData1.append("history", history);
  formData1.append("ingredients", allingredients);
  formData1.append("tip", tip);
  formData1.append("likes", likes);
  formData1.append("saves", saves);
  formData1.append("date", date);
  formData1.append("author", author);
  let error1 = document.getElementById("error" + idRecipe);
  error1.style.display = "none";
  fetch("assets/php/editAdminRecipe.php", {
    method: "POST",
    body: formData1,
  })
    .then((response) => response.text())
    .then((data) => {
      if (data.includes("OK")) {
        let resid = data;
        stepsData[idRecipe].forEach((step) => {
          const formDataStep = new FormData();
          formDataStep.append("numberstep", step["uid"]);
          formDataStep.append("text", step["text"]);
          formDataStep.append("photo", step["photourl"]);
          let recipeid = resid.split(" ");
          formDataStep.append("recipeid", recipeid[1]);
          fetch("assets/php/editStep.php", {
            method: "POST",
            body: formDataStep,
          })
            .then((response) => response.text())
            .then((data) => {
              if (data != "OK") {
                error1.style.display = "block";
              }
            });
        });
        alert("Рецепт обновлен");
      } else {
        error1.style.display = "block";
      }
    })
    .catch((error) => console.error("Ошибка:", error));
}

const container = document.getElementById("ingredientsContainer");
const addBtn = document.getElementById("addIngredientModal");

function renderIngredientsModal() {
  container.innerHTML = "";
  ingredients.forEach((ingredient, index) => {
    const row = document.createElement("div");
    row.classList.add("ingredient-row");
    row.dataset.uid = ingredient.uid;
    row.innerHTML = `
            <div class="resingredientmodal">
                <input type="text" class="ingredientname" id="ingredient${index}"  onchange="changeIngredientModal(this.value,${index})">
                <p>Ингредиент #${index + 1}</p>
                <input type="number" class="count"  onchange="changeCountIngredientModal(this.value,${index})">
                <p>Кол-во</p>
                <select onchange="changeUnitIngredientModal(this.value,${index})">
                    <option value="">Ед.изм.</option>
                    <option value="г">г</option>
                    <option value="штука">штука</option>
                    <option value="кусок">кусок</option>
                    <option value="литр">литр</option>
                    <option value="мл">мл</option>
                    <option value="стакан">стакан</option>
                    <option value="столовая ложка">столовая ложка</option>
                    <option value="чайная ложка">чайная ложка</option>
                    <option value="по вкусу">по вкусу</option>
                </select>
                <button type="button" class="removeBtnModal">✖</button>
            </div>
            `;
    row.querySelector(".removeBtnModal").addEventListener("click", () => {
      if (ingredients.length > 2) {
        ingredients = ingredients.filter((i) => i.uid !== ingredient.uid);
        renderIngredientsModal();
      }
    });
    container.appendChild(row);
  });
}
addBtn.addEventListener("click", () => {
  const last = ingredients[ingredients.length - 1];
  const newUid = last ? last.uid + 1 : 1;
  const newIngredient = {
    uid: newUid,
    text: "",
    count: 0,
    unit: "",
  };

  ingredients.push(newIngredient);
  renderIngredientsModal();
});
renderIngredientsModal();
const container2 = document.getElementById("stepsContainer");
const addBtn2 = document.getElementById("addSteptBtnModal");

function addStep() {
  const last = steps[steps.length - 1];
  const newUid = last ? last.uid + 1 : 1;
  const newStep = {
    uid: newUid,
    text: "",
    photopreview: "",
    photourl: null,
  };
  steps.push(newStep);
  createStepElement(newStep);
  updateStepNumbersModal();
}

function createStepElement(step) {
  const row = document.createElement("div");
  row.classList.add("steps-row");
  row.dataset.uid = step.uid;
  row.innerHTML = `
            <div class="allstep">
            <div class="step">
                <div class="numeration">
                <span class="numberstep">Шаг</span>
                <span class="symbols">0 / 5000</span>
                </div>
                <div class="stepinfo">
                <div class="leftstep">
                    <div class="upload">
                    <label class="photostep">
                        <input type="file" accept="image/*" onchange="handleStepPhotoChangeModal(${
                          step.uid
                        })" id='photostep${step.uid}'/>
                        <div class="stepdescription">
                        <img src="" alt="Предпросмотр" class="resultimgstepmodal"  id="resphotostep${
                          step.uid
                        }" />
                        <div class="descriptionmodal" id="descstep${step.uid}">
                            <img src="assets/images/uploadimage.png" alt=""/>
                            <span class="addphoto">Добавить<br />фото</span>
                        </div>
                        </div>
                    </label>
                    </div>
                </div>
                <div class="rightstep">
                    <textarea placeholder="Инструкция к шагу приготовления"
                    onchange="changeStepModal(this.value, ${steps.indexOf(
                      step
                    )})">${step.text}</textarea>
                            </div>
                            </div>
                        </div>
                        <button type="button" class="removeHistoryBtnModal">✖</button>
                        </div>
                    `;

  const removeBtn = row.querySelector(".removeHistoryBtnModal");
  removeBtn.addEventListener("click", () => {
    steps = steps.filter((i) => i.uid !== step.uid);
    row.remove();
    steps.forEach((s, idx) => {
      s.uid = idx + 1;
    });
    updateStepNumbersModal();
  });
  container2.appendChild(row);
}

function updateStepNumbersModal() {
  document.querySelectorAll(".numberstep").forEach((el, index) => {
    el.textContent = `Шаг ${index + 1}`;
  });
}
addBtn2.addEventListener("click", addStep);
steps.forEach(createStepElement);
updateStepNumbersModal();

function handleStepPhotoChangeModal(uid) {
  file = document.getElementById("photostep" + uid).files[0];
  if (file) {
    const resimg = document.getElementById("resphotostep" + uid);
    const desc = document.getElementById("descstep" + uid);
    desc.style.display = "none";
    resimg.style.display = "block";
    resimg.src = URL.createObjectURL(file);
    steps[uid - 1]["photourl"] = file;
  }
}

function changeStepModal(val, index) {
  if (steps[index]) {
    steps[index].text = val;
  }
}
function addRecipeModal() {
  let name = document.querySelector(".disname").value;
  let portions = document.querySelector(".countportions").value;
  let hours = document.querySelector(".hours").value;
  if(hours==''){
    hours=0;
  }
  let minutes = document.querySelector(".minutes").value;
  let calories = document.querySelector(".calories").value;
  let proteins = document.querySelector(".proteins").value;
  let fats = document.querySelector(".fats").value;
  let carbs = document.querySelector(".carbs").value;
  let category = document.querySelector(".category").value;
  let kitchen = document.querySelector(".kitchen").value;
  let likes = document.querySelector(".likes").value;
  let saves = document.querySelector(".saves").value;
  let date = document.querySelector(".date").value;
  let author = document.querySelector("#authorsmodal").value;
  let historyTitle = document.querySelector(".titlehistorymodal").value;
  let historyDesc = document.querySelector(".historymodal").value;
  let history = historyTitle + "/" + historyDesc;
  let resingredients = "";
  ingredients.forEach((ingredient) => {
    resingredients +=
      ingredient["text"] +
      ":" +
      ingredient["count"] +
      " " +
      ingredient["unit"] +
      ",";
  });
  let allingredients = resingredients.slice(0, -1);
  let tip = document.querySelector(".recipetipmodal").value;
  let restime = hours + ":" + minutes;
  let errormodal = document.getElementById("errormodal");
  errormodal.style.display = "none";
  const formDataModal = new FormData();
  formDataModal.append("namedish", name);
  formDataModal.append("countportion", portions);
  formDataModal.append("time", restime);
  if (avatar) {
    formDataModal.append("resimage", avatar);
  }
  formDataModal.append("calories", calories);
  formDataModal.append("proteins", proteins);
  formDataModal.append("fats", fats);
  formDataModal.append("carbs", carbs);
  formDataModal.append("category", category);
  formDataModal.append("kitchen", kitchen);
  formDataModal.append("history", history);
  formDataModal.append("ingredients", allingredients);
  formDataModal.append("tip", tip);
  formDataModal.append("author", author);
  formDataModal.append("likes", likes);
  formDataModal.append("saves", saves);
  formDataModal.append("date", date);
  steps.forEach((element) => {
    if (element["text"] == null || element["photourl"] == null) {
      hasError = true;
    }
  });
  if (!hasError) {
    fetch("assets/php/addRecipeModal.php", {
      method: "POST",
      body: formDataModal,
    })
      .then((response) => response.text())
      .then((data) => {
        console.log(data);
        if (!data.includes("OK")) {
          errormodal.style.display = "block";
        } else {
          errormodal.style.display = "none";
          resid = data;
          steps.forEach((element) => {
            const formDataStep = new FormData();
            formDataStep.append("text", element["text"]);
            formDataStep.append("numberstep", element["uid"]);
            formDataStep.append("photo", element["photourl"]);
            let recipeid = resid.split(" ");
            formDataStep.append("recipeid", recipeid[1]);
            fetch("assets/php/addStep.php", {
              method: "POST",
              body: formDataStep,
            })
              .then((response) => response.text())
              .then((data) => {
                console.log(data);
                if (data == "OK") {
                  let modal2 = document.getElementById("modalbackDrop2");
                  modal2.style.display = "none";
                }
              });
          });
          alert("Рецепт добавлен");
        }
      })
      .catch((error) => console.error("Ошибка:", error));
  } else {
    errormodal.style.display = "block";
  }
}

function changeIngredientModal(val, index) {
  ingredients[index]["text"] = val;
}

function changeCountIngredientModal(val, index) {
  ingredients[index]["count"] = val;
}

function changeUnitIngredientModal(val, index) {
  ingredients[index]["unit"] = val;
}
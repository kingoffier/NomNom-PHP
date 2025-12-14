let steps = window.serverSteps || [];
const stepsContainer = document.getElementById("stepsContainer");
const addStepBtn = document.getElementById("addSteptBtn");
const resimg = document.getElementById("resultimage");
resimg.style.display = "block";
let historyDesc;
let descstep;
let titlehistory;
let stepimg;
let resfile;
let error1 = document.getElementById("error1");
let error2 = document.getElementById("error2");
let error3 = document.getElementById("error3");
let error4 = document.getElementById("error4");
let error5 = document.getElementById("error5");
let error6 = document.getElementById("error6");
let error7 = document.getElementById("error7");
error1.style.display = "none";
error2.style.display = "none";
error3.style.display = "none";
error4.style.display = "none";
error5.style.display = "none";
error6.style.display = "none";
error7.style.display = "none";
let history = document.getElementById("historyItem");
let deletehistory = document.getElementById("deletehistory");
let addhistory = document.getElementById("addhistory");
let ishistory = true;
let hasError = false;
let resid;
const countsteps=0;
function increasePortions() {
  document.getElementById("portions").value++;
}
function decreasePortions() {
  let count = document.getElementById("portions").value;
  if (count > 1) {
    document.getElementById("portions").value--;
  }
}
function alwaysmorezero() {
  let count = document.getElementById("portions").value;
  if (count < 0) {
    document.getElementById("portions").value = 1;
  }
}
function handlePhotoChange() {
  resfile = document.getElementById("file").files[0];
  if (resfile) {
    const resimg = document.getElementById("resultimage");
    const desc = document.getElementById("desc");
    desc.style.display = "none";
    resimg.style.display = "block";
    resimg.src = URL.createObjectURL(resfile);
  }
}
function toggleHistory() {
  if (ishistory == true) {
    history.style.display = "none";
    deletehistory.style.display = "none";
    addhistory.style.display = "block";
    ishistory = false;
    historyDesc = document.querySelector(".historydesc");
    titlehistory = document.querySelector(".titlehistory");
    historyDesc.value = "";
    titlehistory.value = "";
  } else {
    history.style.display = "block";
    deletehistory.style.display = "block";
    addhistory.style.display = "none";
    ishistory = true;
  }
}

const container = document.getElementById("ingredientsContainer");
const addBtn = document.getElementById("addIngredientBtn");
function renderIngredients() {
  container.innerHTML = "";
  ingredients.forEach((ingredient, index) => {
    const row = document.createElement("div");
    row.classList.add("ingredient-row");
    row.dataset.uid = ingredient.uid;
    row.innerHTML = `
      <div class="ingridient" key="${index}">
        <div class="leftinput">
          <input type="text" placeholder="Ингредиент #${
            index + 1
          }" class="nameingredient" value="${
      ingredient.text || ""
    }" onchange="changeIngredient(this.value,${index})" id="ingredient${index}">
          <input type="number" class="countingredient" placeholder="Кол-во" value="${
            ingredient.count || ""
          }" onchange="changeCountIngredient(this.value,${index})">
          <div class="rightselect">
            <select onchange="changeUnitIngredient(this.value,${index})" value="${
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
          </div>
        </div>
        <button type="button" class="removeBtn">✖</button>
      </div>
      `;

    row.querySelector(".removeBtn").addEventListener("click", () => {
      if (ingredients.length > 2) {
        ingredients = ingredients.filter((i) => i.uid !== ingredient.uid);
        renderIngredients();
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
  renderIngredients();
});
renderIngredients();
function changeIngredient(val, index) {
  ingredients[index]["text"] = val;
}
function changeCountIngredient(val, index) {
  ingredients[index]["count"] = val;
}
function changeUnitIngredient(val, index) {
  ingredients[index]["unit"] = val;
}
const container2 = document.getElementById("stepsContainer");
const addBtn2 = document.getElementById("addSteptBtn");
let file;
function handleStepPhotoChange(uid) {
  file = document.getElementById("photostep" + uid).files[0];
  if (file) {
    const resimg = document.getElementById("resphotostep" + uid);
    const desc = document.getElementById("descstep" + uid);
    desc.style.display = "none";
    resimg.style.display = "block";
    resimg.src = URL.createObjectURL(file);
    const stepIndex = steps.findIndex((s) => s.uid === uid);
    if (stepIndex !== -1) {
      steps[stepIndex].photourl = file;
    }
  }
}
function editRecipe() {
  hasError = false;
  let name = document.querySelector(".namedish").value;
  let portions = document.querySelector(".countPortion").value;
  let hours = document.querySelector(".inputhours").value;
  if (hours == "") {
    hours = 0;
  }
  let minutes = document.querySelector(".inputminutes").value;
  let calories = document.querySelector(".countcalories>input").value;
  let proteins = document.querySelector(".proteins").value;
  let fats = document.querySelector(".fats").value;
  let carbs = document.querySelector(".carbs").value;
  let category = document.querySelectorAll(".choice")[0].value;
  let kitchen = document.querySelectorAll(".choice")[1].value;
  let history = "";
  if (ishistory) {
    let historyTitle = document.querySelector(".titlehistory").value;
    historyDesc = document.querySelector(".historydesc").value;
    history = historyTitle + "/" + historyDesc;
  }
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
  let tip = document.querySelector(".tipdesc").value;
  let restime = hours + ":" + minutes;
  const formData = new FormData();
  formData.append("idrecipe", idrecipe);
  formData.append("namedish", name);
  formData.append("countportion", portions);
  formData.append("time", restime);
  if (resfile) {
    formData.append("resimage", resfile);
  } else {
    formData.append("resimage", "");
  }
  formData.append("calories", calories);
  formData.append("proteins", proteins);
  formData.append("fats", fats);
  formData.append("carbs", carbs);
  formData.append("category", category);
  formData.append("kitchen", kitchen);
  formData.append("history", history);
  formData.append("ingredients", allingredients);
  formData.append("tip", tip);
  error1.style.display = "none";
  error2.style.display = "none";
  error3.style.display = "none";
  error4.style.display = "none";
  error5.style.display = "none";
  error6.style.display = "none";
  error7.style.display = "none";
  if (!hasError) {
    fetch("assets/php/editRecipe.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((data) => {
        if (!data.includes("OK")) {
          let resdata = data.split(",");
          resdata.forEach((element) => {
            if (element == "errorTimeMax") {
              error1.style.display = "block";
            }
            if (element == "errorEmptyCategory") {
              error3.style.display = "block";
            }
            if (element == "errorEmptyKitchen") {
              error4.style.display = "block";
            }
            if (element == "errorEmpty") {
              error5.style.display = "block";
            }
            if (element == "No user") {
              error7.style.display = "block";
            }
          });
        } else {
          error1.style.display = "none";
          error2.style.display = "none";
          error3.style.display = "none";
          error4.style.display = "none";
          error5.style.display = "none";
          error7.style.display = "none";
          resid = data;
          steps.forEach((step, i) => {
            const formDataStep = new FormData();
            formDataStep.append("numberstep", i + 1);
            formDataStep.append("text", step.text);
            formDataStep.append("recipeid", idrecipe);
            if (step.file) {
              formDataStep.append("photo", step.file);
            } else {
              formDataStep.append("photoUrl", step.photourl || "");
            }
            fetch("assets/php/editStep.php", {
              method: "POST",
              body: formDataStep,
            })
              .then((response) => response.text())
              .then((data) => {
                console.log(data);
                if (data == "OK") {
                  countsteps++;
                }
              });
          });
          console.log(countsteps);
          var modal = document.getElementById("modalBackdrop");
          modal.style.display = "flex";
        }
      })
      .catch((error) => console.error("Ошибка:", error));
  }
}
function handleCloseModal5() {
  var modal = document.getElementById("modalBackdrop");
  modal.style.display = "none";
}

function renderSteps() {
  stepsContainer.innerHTML = "";

  steps.forEach((step, index) => {
    const stepNumber = index + 1;
    const row = document.createElement("div");
    row.classList.add("steps-row");
    row.dataset.index = index;

    let imgDisplayStyle = "none";
    let descDisplayStyle = "flex";
    let imgSrc = "";

    if (step.photopreview) {
      imgSrc = step.photopreview;
      imgDisplayStyle = "block";
      descDisplayStyle = "none";
    } else if (step.photourl) {
      imgSrc = step.photourl;
      imgDisplayStyle = "block";
      descDisplayStyle = "none";
    }
    row.innerHTML = `
            <div class="allstep">
              <div class="step">
                <div class="numeration">
                  <span class="numberstep">Шаг ${stepNumber}</span>
                  <span class="symbols">${step.text.length} / 5000</span>
                </div>
                <div class="stepinfo">
                  <div class="leftstep">
                    <div class="upload">
                      <label class="photostep">
                        <input type="file" accept="image/*" class="step-file-input" data-index="${index}" />
                        <div class="stepdescription">
                          <img src="${imgSrc}" alt="Предпросмотр" class="resultimgstep" style="display: ${imgDisplayStyle};" />
                          <div class="description" style="display: ${descDisplayStyle};">
                            <img src="assets/images/uploadimage.png" alt=""/>
                            <span class="addphoto">Добавить<br />фото</span>
                          </div>
                        </div>
                      </label>
                    </div>
                  </div>
                  <div class="rightstep">
                    <textarea maxlength="100" placeholder="Инструкция к шагу приготовления" 
                        class="step-textarea" id="textareastep${index}" data-index="${index}">${step.text}</textarea>
                  </div>
                </div>
              </div>
              <button type="button" class="removeHistoryBtn" onclick="deleteStep(${index})">✖</button>
            </div>
        `;

    stepsContainer.appendChild(row);
  });

  attachEventListeners();
}

function attachEventListeners() {
  document.querySelectorAll(".step-textarea").forEach((textarea) => {
    textarea.addEventListener("input", (e) => {
      const index = e.target.dataset.index;
      steps[index].text = e.target.value;
      const symbolSpan = e.target.closest(".step").querySelector(".symbols");
      symbolSpan.textContent = `${e.target.value.length} / 10000`;
    });
  });

  document.querySelectorAll(".step-file-input").forEach((input) => {
    input.addEventListener("change", (e) => {
      const index = e.target.dataset.index;
      const file = e.target.files[0];
      if (file) {
        steps[index].file = file;
        steps[index].photopreview = URL.createObjectURL(file);
        renderSteps();
      }
    });
  });
}

addStepBtn.addEventListener("click", () => {
  const newUid = Date.now();

  steps.push({
    uid: newUid,
    text: "",
    photourl: null,
    photopreview: null,
    file: null,
  });

  renderSteps();
});

window.deleteStep = function (index) {
  const stepToDelete = steps[index];
  if (stepToDelete.photourl) {
    if (!confirm("Удалить этот шаг?")) return;

    let formData = new FormData();
    formData.append("idRecipe", idrecipe);
    formData.append("step", index + 1);

    fetch("assets/php/deleteStep.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((data) => {
        console.log("Ответ сервера:", data);
        if (data.trim() === "OK") {
          steps.splice(index, 1);
          renderSteps();
        } else {
          alert("Ошибка удаления: " + data);
        }
      })
      .catch((err) => console.error(err));
  } else {
    steps.splice(index, 1);
    renderSteps();
  }
};
renderSteps();

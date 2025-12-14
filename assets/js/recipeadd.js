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
let ishistory = false;
let hasError = false;
let resfile;
let resid;
const resdata = "";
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
  if (ishistory == false) {
    history.style.display = "block";
    deletehistory.style.display = "block";
    addhistory.style.display = "none";
    ishistory = true;
    let historyDesc = document.querySelector(".historydesc");
    let titlehistory = document.querySelector(".titlehistory");
    historyDesc.value = "";
    titlehistory.value = "";
  } else {
    history.style.display = "none";
    deletehistory.style.display = "none";
    addhistory.style.display = "block";
    ishistory = false;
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
function addStep() {
  const last = steps[steps.length - 1];
  const newUid = last ? last.uid + 1 : 1;
  const newStep = { uid: newUid, text: "", photopreview: "", photourl: null };
  steps.push(newStep);
  createStepElement(newStep);
  updateStepNumbers();
  console.log(steps);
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
                <input type="file" accept="image/*" onchange="handleStepPhotoChange(${step.uid})" id='photostep${step.uid}'/>
                <div class="stepdescription">
                  <img src="" alt="Предпросмотр" class="resultimgstep"  id="resphotostep${step.uid}" />
                  <div class="description" id="descstep${step.uid}">
                    <img src="assets/images/uploadimage.png" alt=""/>
                    <span class="addphoto">Добавить<br />фото</span>
                  </div>
                </div>
              </label>
            </div>
          </div>
          <div class="rightstep">
            <textarea placeholder="Инструкция к шагу приготовления"
              onchange="changeStepByUid(this.value, ${step.uid})">${step.text}</textarea>
          </div>
        </div>
      </div>
      <button type="button" class="removeHistoryBtn">✖</button>
    </div>
  `;
  const resimg = row.querySelector(`#resphotostep${step.uid}`);
  const desc = row.querySelector(`#descstep${step.uid}`);
  if (step.photourl) {
    desc.style.display = "none";
    resimg.style.display = "block";
    resimg.src = URL.createObjectURL(step.photourl);
  }
  const removeBtn = row.querySelector(".removeHistoryBtn");
  removeBtn.addEventListener("click", () => {
    steps = steps.filter((i) => i.uid !== step.uid);
    steps.forEach((s, idx) => (s.uid = idx + 1));
    container2.innerHTML = "";
    steps.forEach(createStepElement);
    updateStepNumbers();
  });
  container2.appendChild(row);
}

function updateStepNumbers() {
  document.querySelectorAll(".numberstep").forEach((el, index) => {
    el.textContent = `Шаг ${index + 1}`;
  });
}
addBtn2.addEventListener("click", addStep);
steps.forEach(createStepElement);
updateStepNumbers();

function changeStepByUid(val, uid) {
  const step = steps.find((s) => s.uid === uid);
  if (step) {
    step.text = val;
  }
}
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
function addRecipe() {
  hasError = false;
  let name = document.querySelector(".namedish").value;
  let portions = document.querySelector(".countPortion").value;
  let hours = document.querySelector(".inputhours").value;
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
    let historyDesc = document.querySelector(".historydesc").value;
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
  formData.append("namedish", name);
  formData.append("countportion", portions);
  formData.append("time", restime);
  if (resfile) {
    formData.append("resimage", resfile);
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
  steps.forEach((element) => {
    if (element["text"] == "" || element["photourl"] == null) {
      error6.style.display = "block";
      hasError = true;
    }
  });
  if (!hasError) {
    fetch("assets/php/addRecipe.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((data) => {
        console.log(data);
        if (!data.includes("OK")) {
          let resdata = data.split(",");
          resdata.forEach((element) => {
            if (element == "errorTimeMax") {
              error1.style.display = "block";
            }
            if (element == "errorResPhoto") {
              error2.style.display = "block";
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
              .then((data) => {});
            error6.style.display = "none";
          });
          var modal = document.getElementById("modalBackdrop12");
          modal.style.display = "block";
        }
      })
      .catch((error) => console.error("Ошибка:", error));
  }
}
function handleCloseModal12() {
  var modal = document.getElementById("modalBackdrop12");
  modal.style.display = "none";
}

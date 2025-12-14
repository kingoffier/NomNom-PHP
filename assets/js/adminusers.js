let resfileData = {};
let error = document.querySelectorAll('[id^="error"]');
error.forEach((row) => {
  row.style.display = "none";
});
let rows = document.querySelectorAll('[id^="edituser"]');
rows.forEach((row) => {
  row.style.display = "none";
});
let useravatarmodal;
document.addEventListener("DOMContentLoaded", () => {
  const avatarCells = document.querySelectorAll(".table td:nth-child(6)");
  avatarCells.forEach((cell) => {
    const fullUrl = cell.textContent.trim();
    cell.title = fullUrl;
    cell.addEventListener("click", () => {
      if (!fullUrl) return;
      const modal = document.createElement("div");
      modal.style.position = "fixed";
      modal.style.top = "0";
      modal.style.left = "0";
      modal.style.width = "100%";
      modal.style.height = "100%";
      modal.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
      modal.style.display = "flex";
      modal.style.alignItems = "center";
      modal.style.justifyContent = "center";
      modal.style.zIndex = "1000";
      const content = document.createElement("div");
      content.style.background = "#fff";
      content.style.padding = "20px";
      content.style.borderRadius = "10px";
      content.style.maxWidth = "90%";
      content.style.wordBreak = "break-all";
      content.innerHTML = `
        <p><b>Полный URL:</b></p>
        <p style="user-select: all; color: #007bff;">${fullUrl}</p>
        <button style="margin-top: 10px;">Закрыть</button>
      `;
      modal.appendChild(content);
      document.body.appendChild(modal);
      content.querySelector("button").addEventListener("click", () => {
        modal.remove();
      });
    });
  });
});
document.addEventListener("DOMContentLoaded", () => {
  const avatarCells = document.querySelectorAll(".table td:nth-child(5)");
  avatarCells.forEach((cell) => {
    const fullUrl = cell.textContent.trim();
    cell.title = fullUrl;
    cell.addEventListener("click", () => {
      if (!fullUrl) return;
      const modal = document.createElement("div");
      modal.style.position = "fixed";
      modal.style.top = "0";
      modal.style.left = "0";
      modal.style.width = "100%";
      modal.style.height = "100%";
      modal.style.backgroundColor = "rgba(0, 0, 0, 0.5)";
      modal.style.display = "flex";
      modal.style.alignItems = "center";
      modal.style.justifyContent = "center";
      modal.style.zIndex = "1000";
      const content = document.createElement("div");
      content.style.background = "#fff";
      content.style.padding = "20px";
      content.style.borderRadius = "10px";
      content.style.maxWidth = "90%";
      content.style.wordBreak = "break-all";
      content.innerHTML = `
        <p><b>Полный Пароль:</b></p>
        <p style="user-select: all; color: #007bff;">${fullUrl}</p>
        <button style="margin-top: 10px;">Закрыть</button>
      `;
      modal.appendChild(content);
      document.body.appendChild(modal);
      content.querySelector("button").addEventListener("click", () => {
        modal.remove();
      });
    });
  });
});
function addUser() {
  let modal = document.getElementById("modalbackDrop2");
  modal.style.display = "flex";
}
function addUserModal() {
  let name = document.querySelector(`.username`).value;
  let secondname = document.querySelector(`.secondname`).value;
  let email = document.querySelector(`.email`).value;
  let login = document.querySelector(`.login`).value;
  let password = document.querySelector(`.password`).value;
  let role = document.querySelector(`.role`).value;
  let formUser = new FormData();
  formUser.append("firstname", name);
  formUser.append("secondname", secondname);
  formUser.append("email", email);
  formUser.append("login", login);
  formUser.append("password", password);
  formUser.append("role", role);
  formUser.append("avatar", useravatarmodal);
  fetch("assets/php/addUser.php", {
    method: "POST",
    body: formUser,
  })
    .then((response) => response.text())
    .then((data) => {
      console.log(data);
      if (data === "OK") {
        alert("Пользователь добавлен");
        let errormodal = document.getElementById("errormodal");
        errormodal.style.display = "none";
      } else {
        let errormodal = document.getElementById("errormodal");
        errormodal.style.display = "block";
      }
    })
    .catch((error) => console.error("Ошибка:", error));
}
function editUser(idUser) {
  let name = document.querySelector(`.firstname${idUser}`).value;
  let secondname = document.querySelector(`.secondname${idUser}`).value;
  let email = document.querySelector(`.email${idUser}`).value;
  let login = document.querySelector(`.login${idUser}`).value;
  let password = document.querySelector(`.password${idUser}`).value;
  let role = document.querySelector(`.role${idUser}`).value;
  let date = document.querySelector(`.createdAt${idUser}`).value;
  let formData = new FormData();
  formData.append("id", idUser);
  formData.append("firstname", name);
  formData.append("secondname", secondname);
  formData.append("email", email);
  formData.append("login", login);
  formData.append("password", password);
  formData.append("role", role);
  formData.append("date", date);
  if (resfileData[idUser]) {
    formData.append("avatar", resfileData[idUser]);
  } else {
    formData.append("avatar", "");
  }
  let error1 = document.getElementById("error" + idUser);
  error1.style.display = "none";
  fetch("assets/php/editUser.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => response.text())
    .then((data) => {
      if (data === "OK") {
        alert("Пользователь обновлен");
      } else {
        console.log(data);
        error1.style.display = "block";
      }
    })
    .catch((error) => console.error("Ошибка:", error));
}
function changeUserAvatarModal() {
  useravatarmodal = document.querySelector(".avatar").files[0];
}
let iduser = 0;

function deleteUser(idUser) {
  let modal = document.getElementById("modalbackDrop1");
  modal.style.display = "flex";
  iduser = idUser;
}

function deleteRecipeModal() {
  if (iduser == 0) {
    alert("ID пользователя не передан!");
    return;
  } else {
    const formData = new FormData();
    formData.append("idUser", iduser);
    fetch("assets/php/deleteUser.php", {
      method: "POST",
      body: formData,
    })
      .then((response) => response.text())
      .then((data) => {
        if (data === "OK") {
          let modal = document.getElementById("modalbackDrop1");
          modal.style.display = "none";
          const userEl = document.getElementById(`user${iduser}`);
          if (userEl) userEl.remove();
        }
      })
      .catch((error) => console.error("Ошибка:", error));
  }
}

function handleCloseModal3() {
  let modal = document.getElementById("modalbackDrop1");
  modal.style.display = "none";
  let modal2 = document.getElementById("modalbackDrop2");
  modal2.style.display = "none";
}

function openEditUser(idUser) {
  rows = document.querySelectorAll(`#edituser${idUser}`);
  rows.forEach((row) => {
    row.style.display =
      row.style.display === "table-row" ? "none" : "table-row";
  });
}

function handlePhotoChange(idUser) {
  const input = document.querySelector(".avatar" + idUser);
  resfileData[idUser] = input.files[0];
}

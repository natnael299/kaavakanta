const nav_bar = document.querySelector(".nav_bar");
const loginBtns = document.querySelectorAll(".login");
const regBtns = document.querySelectorAll(".reg");
const plnBtns = document.querySelectorAll(".pln");

//toggles visiblity of nav bar for mobile
function showOptions() {
  nav_bar.classList.toggle("visible");
}

//redirects to login page for all login buttons
loginBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    window.location.href = "./auth/login.php";
  })
})

//redirects to registration page for all register buttons
regBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    window.location.href = "./auth/reg.php";
  })
})

//redirects to plans.php page
plnBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    window.location.href = "./plans.php";
  })
})
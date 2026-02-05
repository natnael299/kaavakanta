<?php
session_start();
require_once("./config.php");
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="./style/general.css">
  <style>
    Header {
      display: flex;
      justify-content: space-between;
      padding: 13px 10px;
      align-items: center;
      background-color: #2b2d42;
      color: white;
      perspective: 800px;
      position: relative;
    }

    .nav_bar {
      display: none;
    }

    .nav_bar.visible {
      position: absolute;
      background-color: #A80521;
      color: white;
      width: 100%;
      z-index: 100;
      display: flex;
      flex-direction: column;
      bottom: -85px;
      gap: 10px;
    }

    Header input {
      padding: 3px 5px;
      background-color: #A80521;
      border: none;
      color: white;
    }

    Header input:hover {
      transform: translateZ(20px);
    }

    Section {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 70px auto 20px auto;
      overflow-y: auto;
      padding: 20px 20px 10px 20px;
      gap: 15px;
    }

    Footer {
      display: flex;
      justify-content: space-between;
      padding: 10px;
      background-color: #2b2d42;
      color: white;
      position: fixed;
      bottom: 0;
      width: 100%;
    }

    Footer a {
      color: white;
    }

    @media (max-width: 700px) {
      .desktop {
        display: none;
      }
    }

    @media (min-width: 701px) {
      .mobile {
        display: none;
      }
    }
  </style>
</head>

<body>
  <Header>
    <h3>Kaavakanta</h3>
    <nav>
      <!-- button got toggling the nav bar for mobile -->
      <button class="mobile" onclick="showOptions()">
        <i class="fas fa-bars"></i>
      </button>
      <!-- nav bars for mobile -->
      <input class="desktop main" type="submit" name="suggestion" value="Etusivu">
      <input class="desktop reg" type="submit" name="reg" value="Rekisteröidy">
      <input class="desktop login" type="submit" name="login" value="Kirjaudu">
    </nav>

    <!-- nav bar container for mobile -->
    <nav class="nav_bar mobile">
      <input class="main" type="submit" value="Etusivu">
      <input class="reg" type="submit" name="reg" value="Rekisteröidy">
      <input type="submit" class="login" name="login" value="Kirjaudu">
    </nav>
  </Header>
  <Section></Section>
  <Footer>
    <p>Tekijä: <strong>Natnael Beyene</strong></p>
    <a href="https://github.com/natnael299">Github link</a>
  </Footer>

  <script>
    const nav_bar = document.querySelector(".nav_bar");
    const loginBtns = document.querySelectorAll(".login");
    const regBtns = document.querySelectorAll(".reg");
    const mainBtns = document.querySelectorAll(".main");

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

    //redirects to plans the landing page
    mainBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        window.location.href = "./index.php";
      })
    })
  </script>
</body>

</html>
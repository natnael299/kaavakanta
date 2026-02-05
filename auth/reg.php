<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="../style/general.css">
  <link rel="stylesheet" href="./style/index.css">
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

    form {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: fit-content;
      margin: 40px auto 20px auto;
      overflow-y: auto;
      border: 1px solid black;
      border-top: 4px solid red;
      border-radius: 15px;
      padding: 20px 20px 10px 20px;
      gap: 15px;
    }

    .links {
      display: flex;
      justify-content: space-between;
      width: 100%;
      padding: 10px;
    }

    form input[type="text"],
    form input[type="password"] {
      border: 1px solid black;
      width: 300px;
      padding-left: 10px;
      height: 35px;
      border-radius: 10px;
    }

    form input[type="submit"] {
      padding: 8px 40px;
      border-radius: 10px;
      background-color: #252525;
      color: #fff;
      margin-top: 10px;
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

      Section .upper,
      Section .lower {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 25px;
        padding: 0 20px;
      }

      Section .upper input {
        padding: 6px 8px;
        width: 200px;
        background-color: #A80521;
        border: none;
        color: white;
        white-space: normal;
      }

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
      <input class="desktop main" type="submit" name="reg" value="Etusivu">
      <input class="desktop pln" type="submit" name="suggestion" value="Kaavaehdotukset">
      <input class="desktop login" type="submit" name="login" value="Kirjaudu">
    </nav>

    <!-- nav bar container for mobile -->
    <nav class="nav_bar mobile">
      <input class="main" type="submit" value="Etusivu">
      <input class="pln" type="submit" value="Kaavaehdotukset">
      <input type="submit" class="login" name="login" value="Kirjaudu">
    </nav>
  </Header>
  <form class="body" method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
    <div class="links">
      <a href="reg.php">Register</a>
      <a href="login.php">Login</a>
    </div>
    <input type="text" name="username" placeholder="username">
    <input type="text" name="email" placeholder="email">
    <input type="text" name="address" placeholder="address">
    <input type="text" name="num" placeholder="phone number">
    <input type="password" name="password" placeholder="password">
    <input type="password" name="password2" placeholder="conform password">
    <input type="submit" name="submit" value="Register">
    <?php if (!empty($error)): ?>
      <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
  </form>
  <Footer>
    <p>Tekijä: <strong>Natnael Beyene</strong></p>
    <a href="https://github.com/natnael299">Github link</a>
  </Footer>

  <script>
    const nav_bar = document.querySelector(".nav_bar");
    const mainpBtns = document.querySelectorAll(".main");
    const plnBtns = document.querySelectorAll(".pln");
    const loginBtns = document.querySelectorAll(".login");
    //toggles visiblity of nav bar for mobile
    function showOptions() {
      nav_bar.classList.toggle("visible");
    }

    //redirects to plans page
    plnBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        window.location.href = "../plans.php";
      })
    })

    //redirects to plans landing page
    mainpBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        window.location.href = "./plans.php";
      })
    })

    //redirects to plans login page
    loginBtns.forEach((btn) => {
      btn.addEventListener("click", () => {
        window.location.href = "./login.php";
      })
    })
  </script>
</body>

</html>
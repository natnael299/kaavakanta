<?php
require_once("./config.php");
$id = (int) $_GET["id"] ?? "";
$plan = [];
$stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$plan = $result->fetch_assoc();

//fetchs the status of plans from by id
function fetch_status($conn, $id)
{
  $stmt = $conn->prepare("SELECT name FROM status WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $name = $result->fetch_assoc();
  echo ($name['name']);
}

//register is the user wants to comment
if (isset($_POST["reg"])) {
  header("Location: ./auth/reg.php?id=" . $id);
  exit();
}

//login is the user wants to comment
if (isset($_POST["login"])) {
  header("Location: ./auth/login.php?id=" . $id);
  exit();
}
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
      margin-top: 40px;
    }


    Section .detailsContainer {
      display: flex;
      justify-content: center;
      gap: 15px;
      align-items: center;
      margin-top: 40px;
      padding: 0 20px;
    }

    .detailsContainer .details {
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 20px;
    }

    .des {
      max-width: 550px;
      display: flex;
      text-align: center;
      line-height: 1.4rem;
    }

    img {
      max-width: 400px;
      height: 200px;
      border: 2px solid #2b2d42;
    }

    strong {
      margin-right: 10px;
    }

    .verify {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      padding: 10px 0;
      border: 1px solid black;
    }

    .verify input {
      padding: 12px 0;
      width: 200px;
    }

    .comment {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
    }

    .comment textarea {
      width: 250px;
      height: 200px;
    }

    .comment input {
      padding: 5px 15px;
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

      Section .detailsContainer {
        display: flex;
        width: 100%;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: 15px;
        margin-top: 40px;
        padding: 0 0 100px 0;
        overflow-y: scroll;
      }

      .detailsContainer p {
        display: flex;
        width: 100%;
        justify-content: start;
        align-items: center;
        margin-left: 30px;
        white-space: normal;
      }

      .des {
        max-width: 330px;
        text-wrap: normal;
        font-size: 0.91rem;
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
  <?php if (count($plan) > 0) : ?>
    <Section>
      <h2>Kaavaehdotuksen tiedot</h2>
      <div class="detailsContainer">
        <img src="<?= htmlspecialchars($plan['picture_url'])  ?>" alt="ehdotuksen kuva">
        <div class="details">
          <p>
            <strong>Kaavan nimi: </strong>
            <?= htmlspecialchars($plan["name"]) ?>
          </p>
          <p>
            <strong>Sijainti:</strong>
            <?= htmlspecialchars($plan["location"]) ?>
          </p>
          <p class="description">
            <strong>Kaavaehdotuksen kuvaus:</strong>
          <p class="des">
            <?= htmlspecialchars($plan["long_description"]) ?>
          </p>
          </p>
          <p>
            <strong>Kaavaprosessin nykyinen vaihe:</strong>
            <?= fetch_status($conn, $plan["id"]) ?>
          </p>
          <p><strong>Kaavaprosessin tilahistoria:</strong></p>
          <p> <strong>Aloitus</strong>(<?= htmlspecialchars($plan["created"]) ?>)</p>
          <p> <strong>Valmistelu</strong>(<?= htmlspecialchars($plan["updated"]) ?>)</p>

        </div>
        <div class="comment">
          <?php if ($id == 3 || $id == 5): ?>
            <?php if (isset($_SESSION["user_id"])) : ?>
              <form class="comment" action="#" method="post">
                <p>Koomentoi tätä kaavaehdotusta</p>
                <textarea name="message"></textarea>
                <input type="submit" name="send" value="Lähetä">
              </form>
            <?php else: ?>
              <form class="verify" method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"]) ?>">
                <p>Tätä kaavaa voi kommentoida kirjautuneet käyttäjät</p>
                <p>Etkö ole vielä rekisteröitynyt?</p>
                <input type="submit" name="reg" value="Tästä luodaan tunnus">
                <p>Oletko jo rekisteröitynyt?</p>
                <input type="submit" name="login" value="Tästä Kirjautumaan">
              </form>
            <?php endif; ?>
          <?php else: ?>
            <p>Tätä kaava ei voi tällä hetkella kommentoida</p>
          <?php endif; ?>
        </div>
      </div>
    </Section>
  <?php endif; ?>
  <Footer>
    <p><strong>Tekijä:</strong> Natnael Beyene</p>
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
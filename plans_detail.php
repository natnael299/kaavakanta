<?php
require_once("./config.php");
require_once("./logout.php");
$id = (int) $_GET["id"] ?? "";

$plan = [];
$stmt = $conn->prepare("SELECT * FROM plans WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$plan = $result->fetch_assoc();
$commentSent = "";

//fetchs the status of plans from by id
function fetch_status($conn, $id)
{
  $stmt = $conn->prepare("SELECT name, id FROM status WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $row = $result->fetch_assoc();
  return $row['name'];
}

if (isset($_POST["send"])) {
  $comment = isset($_POST["message"]) ? $_POST["message"] : "";
  if (!empty($comment)) {
    $stmt = $conn->prepare("INSERT INTO status_history (kaavaehdotus_id, status_id, change_description) VALUES(?, ?, ?)");
    $status_id = $plan["status_id"];
    $stmt->bind_param("iis", $id, $status_id, $comment);
    if ($stmt->execute()) {
      $commentSent = "Viestisi on lähetety!!";
    } else {
      $commentSent = "Joku virhee on tapahtunut kokeilee uudestaan!!";
    };
  } else {
    $commentSent = "Et ole kirjoitanut mitään!!";
  }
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
  <link rel="stylesheet" href="./style/plans_detail.css">
  <style>
    img {
      max-width: 300px;
      height: 200px;
      border: 2px solid #2b2d42;
    }

    .openImg {
      width: 200px;
      display: flex;
      text-align: center;
      padding: 5px;
    }

    .closeImg {
      position: absolute;
      right: 0.34rem;
      top: 0.34rem;
    }

    Section {
      display: flex;
      flex-direction: column;
      align-items: center;
      overflow-y: auto;
      margin-top: 20px;
      padding-bottom: 40px;
    }

    Section .detailsContainer {
      display: flex;
      width: 100%;
      justify-content: space-between;
      gap: 25px;
      align-items: center;
      margin-top: 20px;
      padding: 0 20px;
    }

    .detailsContainer .details {
      display: flex;
      flex-direction: column;
      justify-content: center;
      gap: 20px;
    }

    #fullImg:popover-open {
      display: flex;
      margin: auto;
      width: 400px;
      height: 400px;
      background-position: center;
      background-size: cover;
    }

    .exitLink {
      display: flex;
      align-items: center;
      text-decoration: none;
      border: 1px solid black;
      background-color: #2b2d42;
      color: #fff;
      padding: 8px;
      width: fit-content;
      margin: 5px auto 0 auto;
    }

    @media (max-width: 450px) {
      Section .detailsContainer {
        display: flex;
        width: 100%;
        flex-direction: column;
        gap: 15px;
        margin-top: 10px;
        padding: 0 0 100px 0;
        overflow-y: scroll;
      }

      .detailsContainer .imgContainer {
        display: flex;
        flex-direction: column;
        gap: 15px;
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

      #fullImg:popover-open {
        width: 300px;
        height: 300px;
      }

    }
  </style>
</head>

<body>
  <Header>
    <h3>Kaavakanta</h3>
    <nav>
      <!-- button for toggling the mobile nav bar -->
      <button class="mobile" onclick="showOptions()">
        <i class="fas fa-bars"></i>
      </button>
      <!-- nav bars for desktop -->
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
        <div class="imgContainer">
          <!-- small sized image -->
          <img src="<?= htmlspecialchars($plan['thumbnail_url'])  ?>" alt="ehdotuksen kuva">
          <!-- opens the full sized img -->
          <button class="openImg" popovertarget="fullImg">Klikka avataksesi täysikokoinen kuva</button>
        </div>

        <!-- full sized image -->
        <div id='fullImg' popover style="background-image: url(<?= htmlspecialchars($plan['picture_url'])  ?>);">
          <button class="closeImg" popovertarget="fullImg" popovertargetaction="hide">
            <!-- closes the full sized image -->
            <i class="fas fa-x"></i>
          </button>
        </div>

        <div class="details">
          <p>
            <strong>Kaavan nimi: </strong>
            <?= htmlspecialchars($plan["name"]) ?>
          </p>
          <p>
            <strong>Sijainti:</strong>
            <?= htmlspecialchars($plan["location"]) ?>
          </p>

          <div class="description">
            <strong>Kaavaehdotuksen kuvaus:</strong>
            <p class="des">
              <?= htmlspecialchars($plan["long_description"]) ?>
            </p>
          </div>
          <p>
            <strong>Kaavaprosessin nykyinen vaihe:</strong>
            <?= fetch_status($conn, $plan["status_id"]) ?>
          </p>
          <div>
            <strong>Kaavaprosessin tilahistoria:</strong>
            <p> <strong>Aloitus</strong>(<?= htmlspecialchars($plan["created"]) ?>)</p>
            <p> <strong>Valmistelu</strong>(<?= htmlspecialchars($plan["updated"]) ?>)</p>
          </div>

        </div>
        <div class="comment">
          <?php if ($plan["status_id"] == 3 || $plan["status_id"] == 5): ?>
            <?php if (isset($_SESSION["user_id"])) : ?>
              <form class="comment" action="#" method="post">
                <p>Kommentoi tätä kaavaehdotusta</p>
                <textarea name="message"></textarea>
                <input type="submit" name="send" value="Lähetä">
                <?php if (!empty($commentSent)) : ?>
                  <p><?= htmlspecialchars($commentSent) ?></p>
                <?php endif; ?>
              </form>
            <?php else: ?>
              <div class="verify">
                <p>Tätä kaavaa voi kommentoida kirjautuneet käyttäjät</p>
                <p>Etkö ole vielä rekisteröitynyt?</p>
                <a href="./auth/reg.php?id=<?= $id ?>">Tästä luodaan tunnus</a>
                <p>Oletko jo rekisteröitynyt?</p>
                <a href="./auth/login.php?id=<?= $id ?>">Tästä Kirjautumaan</a>
              </div>

            <?php endif; ?>
          <?php else: ?>
            <p>Tätä kaava ei voi tällä hetkella kommentoida</p>
          <?php endif; ?>
          <a class="exitLink" href="./plans.php">
            <i class="fas fa-arrow-left"></i>
            Takaisin kaavaehdotuksiin
          </a>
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
<?php
require_once("./config.php");
require_once("./table_info.php");
$suggestions = [];
$currentP = isset($_GET["page"]) ? (int) $_GET["page"] : 1;
$currentS = isset($_GET["status_id"]) ? (int) $_GET["status_id"] : 0;
$rpg  = 5; //max rows per page
$offset_v = ($currentP - 1) * $row_per_page;
if ($currentS == 0) {
  $total_pages = get_table_infos($conn, $rpg, "SELECT * FROM plans"); //get the total pages
  $stmt = $conn->prepare("SELECT * FROM plans LIMIT ? OFFSET ?"); //fetch plans form db 
  $stmt->bind_param("ii", $rpg, $offset_v);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($r = $result->fetch_assoc()) {
    $suggestions[] = $r; // store the plans in a db
  }
} else {
  //handle filtering
  $total_pages = get_table_infos($conn, $rpg, "SELECT * FROM plans WHERE status_id='$currentS'"); //get the total pages
  $stmt = $conn->prepare("SELECT * FROM plans WHERE status_id=? LIMIT ? OFFSET ?"); //fetch plans form db 
  $stmt->bind_param("iii", $currentS, $rpg, $offset_v);
  $stmt->execute();
  $result = $stmt->get_result();
  while ($r = $result->fetch_assoc()) {
    $suggestions[] = $r; // store the plans in a db
  }
}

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

if (isset($_POST["submit"])) {
  $id = $_POST["submit"];
  header("Location: plans_detail.php?id=" . $id);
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
  <link rel="stylesheet" href="./style/plans.css">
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
  <Section>
    <h2>Kaavaehdotukset</h2>
    <!-- table for desktop-->
    <table class="desktop">
      <thead>
        <tr>
          <th>Thumbnail</th>
          <th>Nimi</th>
          <th>Kuvaus/sijainti</th>
          <th>
            prosessin tila
            <select name="tila" class="tila">
              <option value="">
                <i class="fas fa-arrow-right"></i>
              </option>
              <option value="0">Kaikki</option>
              <?php
              $stmt = $conn->prepare("SELECT * FROM status");
              $stmt->execute();
              $result = $stmt->get_result();
              while ($r = $result->fetch_assoc()) {
                $id = $r["id"];
                $tila = $r["name"];
                echo "<option value='$id'>$tila</option>";
              };
              ?>
            </select>
          </th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suggestions as $s): ?>
          <tr>
            <td>
              <img style="height: 50px;" src=" <?= htmlspecialchars($s["thumbnail_url"]) ?>" alt="Picture couldn't load">
            </td>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars($s["location"]) ?></td>
            <td><?php echo fetch_status($conn, $s["status_id"]) ?></td>
            <td>
              <form action="#" method="post">
                <button class="submitB" type="submit" name="submit" value="<?= htmlspecialchars($s["id"]) ?>">
                  <i class="fas fa-arrow-right"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- table for mobile-->
    <table class="mobile">
      <thead>
        <tr>
          <th>Nimi</th>
          <th>Kuvaus/sijainti</th>
          <th>
            tila
            <select name="tila" class="tila">
              <option value=""></option>
              <option value="0">Kaikki</option>
              <?php
              $stmt = $conn->prepare("SELECT * FROM status");
              $stmt->execute();
              $result = $stmt->get_result();
              while ($r = $result->fetch_assoc()) {
                $id = $r["id"];
                $tila = $r["name"];
                echo "<option value='$id'>$tila</option>";
              };
              ?>
            </select>
          </th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suggestions as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars($s["location"]) ?></td>
            <td><?php echo fetch_status($conn, $s["status_id"]) ?></td>
            <td>
              <form action="#" name="submit" method="post">
                <button class="submitB" type="submit" name="submit" value="<?= htmlspecialchars($s["id"]) ?>">
                  <i class="fas fa-arrow-right"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- pages for table contents -->
    <div class="links">
      <?php if ($total_pages > 1): ?>
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <a href="plans.php?page=<?= htmlspecialchars($i);  ?>&status_id=<?= $_GET['status_id'] ?? '' ?>">
            <?= htmlspecialchars($i);  ?>
          </a>
        <?php endfor; ?>
      <?php endif; ?>
    </div>
  </Section>
  <Footer>
    <p>Tekijä: <strong>Natnael Beyene</strong></p>
    <a href="https://github.com/natnael299">Github link</a>
  </Footer>

  <script>
    const nav_bar = document.querySelector(".nav_bar");
    const loginBtns = document.querySelectorAll(".login");
    const regBtns = document.querySelectorAll(".reg");
    const mainBtns = document.querySelectorAll(".main");
    const statusBar = document.querySelectorAll(".tila");

    //used for filtering based on status
    statusBar.forEach((selectEle) => {
      selectEle.addEventListener("change", () => {
        const value = selectEle.value;
        if (value != "") {
          window.location.href = `plans.php?page=1&status_id=${value}`;
        };
      });
    })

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
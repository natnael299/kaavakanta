<?php
require_once("./config.php");
require_once("./table_info.php");
$suggestions = [];
$currentP = $_GET["page"] ?? 1;
$offset_v = ($currentP - 1) * $row_per_page;
$stmt = $conn->prepare("SELECT * FROM plans LIMIT ? OFFSET ?"); //fetch plans form db 
$stmt->bind_param("ii", $row_per_page,  $offset_v);
$stmt->execute();
$result = $stmt->get_result();
while ($r = $result->fetch_assoc()) {
  $suggestions[] = $r; // store the plans in a db
}

//fetchs the staus of plans from by id
function fetch_status($conn, $id)
{
  $stmt = $conn->prepare("SELECT name FROM status WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $name = $result->fetch_assoc();
  echo ($name['name']);
}
//echo (fetch_status($conn, 1));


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
      padding: 20px 10px 10px 10px;
      gap: 15px;
    }

    table {
      border-collapse: collapse;
      margin: none;
      padding: none;
    }

    table td,
    table th {
      border: 1px solid black;
      padding: 10px;
    }

    .links {
      display: flex;
      align-self: center;
      gap: 5px;
    }

    .links a {
      text-decoration: none;
      border: 1px solid black;
      padding: 7px 11px;
      background-color: #2b2d42;
      color: #fff;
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

      Section {
        overflow-x: hidden;
      }

      table {
        margin: 0 10px;
        font-size: 0.87rem;
      }

      table td,
      table th {
        padding: 2px 5px;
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
  <Section>

    <h2>Kaavaehdotukset</h2>

    <!-- table for desktop-->
    <table class="desktop">
      <thead>
        <tr>
          <th>Thumbnail</th>
          <th>Nimi</th>
          <th>Kuvaus/sijainti</th>
          <th>Kaavaprosessin tila</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suggestions as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s["picture_url"]) ?></td>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars($s["location"]) ?></td>
            <td><?php echo fetch_status($conn, $s["status_id"]) ?></td>
            <td>
              <form action="#" method="post">
                <button type="submit" value="<?= htmlspecialchars($s["id"]) ?>">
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
          <th>Kaavaprosessin tila</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suggestions as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s["name"]) ?></td>
            <td><?= htmlspecialchars($s["location"]) ?></td>
            <td><?php echo fetch_status($conn, $s["status_id"]) ?></td>
            <td>
              <form action="#" method="post">
                <button type="submit" value="<?= htmlspecialchars($s["id"]) ?>">
                  <i class="fas fa-arrow-right"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div class="links">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="plans.php?page=<?= htmlspecialchars($i);  ?>">
          <?= htmlspecialchars($i);  ?>
        </a>
      <?php endfor; ?>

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
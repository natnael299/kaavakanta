<?php
require_once("./config.php"); //stores the conn and starts a session
require_once("./table_info.php");

if (!isset($_SESSION["user_id"])) {
  header("Location: ./index.php");
  exit();
}

//fetch all the plans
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

//fetch all the staus types
$status = [];
$fetchstatus = $conn->prepare("SELECT * FROM status");
$fetchstatus->execute();
$status_r = $fetchstatus->get_result();
while ($r = $status_r->fetch_assoc()) {
  $status[] = $r; // store the plans in a db
}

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

//add new plan to database
$message = "";
if (isset($_POST["save"])) {
  if (!empty($_POST["name"]) && !empty($_POST["address"]) && !empty($_POST["shortDesc"]) && !empty($_POST["status"]) && !empty($_POST["longDesc"]) && !empty($_POST["thumbnail"]) && !empty($_POST["fullP"])) {
    $name = $_POST["name"];
    $address = $_POST["address"];
    $shortDesc = $_POST["shortDesc"];
    $status = $_POST["status"];
    $longDesc = $_POST["longDesc"];
    $thumbnail = $_POST["thumbnail"];
    $fullP = $_POST["fullP"];
    $stmt = $conn->prepare("INSERT INTO plans (name, short_description, long_description, location, status_id, thumbnail_url, picture_url ) VALUES(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiss", $name, $shortDesc, $longDesc, $address, $status, $thumbnail, $fullP);
    if ($stmt->execute()) {
      $message = "Uusi suunittelma on tallenettu!!";
    };
  } else {
    $message = "täytä lomake kokonaan!!";
  }
}

//fetch comments based on id
function fetch_comments($conn, $id)
{
  $comments = [];
  $stmt = $conn->prepare("SELECT * FROM status_history WHERE kaavaehdotus_id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $count = $result->num_rows;
  if ($count > 0) {
    while ($r = $result->fetch_assoc()) {
      $comments[] = $r;
    }
  };
  $final = [$comments, $count];
  return $final;
}

//delte plans
if (isset($_POST["delete_p"])) {
  $id = $_POST["delete_p"];
  $stmt = $conn->prepare("DELETE FROM plans WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
}

//delte inappropriate comment
if (isset($_POST["delete_c"])) {
  $id = $_POST["delete_c"];
  $stmt = $conn->prepare("DELETE FROM status_history WHERE id=?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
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
      justify-content: center;
      padding: 13px 10px;
      align-items: center;
      background-color: #2b2d42;
      color: white;
      perspective: 800px;
      position: fixed;
      width: 100%;
      top: 0;
      z-index: 1000;
    }

    Header h2 {
      display: flex;
      margin: 0 auto;
    }

    Header h3 {
      position: absolute;
      left: 9px;
    }

    Section {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin: 70px auto 0 auto;
      overflow-y: auto;
      padding: 20px 10px;
      gap: 15px;
      height: calc(100vh - 120px);
      box-sizing: border-box;
    }

    table {
      border-collapse: collapse;
      background-color: #fff;
    }

    table td {
      padding: 10px;
      text-align: center;
      vertical-align: middle;
      border-bottom: 1px solid #80808081;
    }

    table th {
      padding: 15px;
      background-color: orange;
      color: #fff;
      text-align: center;
      vertical-align: middle;
    }

    .delete {
      background-color: red;
      color: #fff;
      border: none;
      padding: 5px;
      border-radius: 50%;
      font-size: 0.7rem;
    }

    .open_c {
      background-color: green;
      color: #fff;
      border: none;
      padding: 5px;
      border-radius: 50%;
      font-size: 0.7rem;
      margin-left: 5px;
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

    #newPlan:popover-open,
    .comments:popover-open {
      display: flex;
      flex-direction: column;
      margin: auto;
      padding: 10px;
      overflow-x: hidden;
    }

    .comments .commentNo {
      width: 100%;
      display: flex;
      margin-left: 15px;
    }

    .comments .commentInfo {
      display: flex;
      justify-content: space-between;
      padding: 15px;
    }

    .commentInfo button {
      padding: 5px 10px;
    }

    #newPlan div {
      width: 100%;
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
    }

    #newPlan div input {
      height: 30px;
      width: 250px;
    }

    #newPlan div select {
      width: 200px;
      height: 30px;
    }

    #newPlan button,
    .comments .close {
      position: absolute;
      right: 0.34rem;
      top: 0.34rem;
    }

    #newPlan input[type="submit"] {
      display: flex;
      padding: 5px 19px;
      margin: 20px auto;
    }

    .openPopup {
      padding: 5px 10px;
    }

    #change_status {
      width: 20px;
      height: 20px;
      background-color: #252525;
      color: #fff;
      border-radius: 50%;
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
      z-index: 1000;
    }

    Footer a {
      color: white;
    }
  </style>
</head>

<body>
  <Header>
    <h3>Kaavakanta</h3>
    <h2>Hallintapaneeli</h2>
  </Header>

  <Section>
    <table>
      <thead>
        <tr>
          <th>
            Kaavaehdotuksen nimi
          </th>
          <th>
            Kaavaprosessin tila
          </th>
          <th>
            Muuta tilaa
          </th>
          <th>
            Tarkastelee Kommentteja
          </th>
          <th>
            Poista ehdotusta
          </th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($suggestions as $s) : ?>
          <tr>
            <td>
              <?= htmlspecialchars($s["name"])  ?>
            </td>
            <td>
              <?=
              htmlspecialchars(fetch_status($conn, $s["status_id"]))
              ?>
            </td>
            <td>
              <select class="change_status" name="change_status" id="change_status">
                <option value=""></option>
                <?php foreach ($status  as $stat) : ?>
                  <option value="<?= htmlspecialchars($s["id"]) . '|' . htmlspecialchars($stat["id"]) ?>">
                    <?= htmlspecialchars($stat["name"]) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td>
              <?= htmlspecialchars(fetch_comments($conn, $s["id"])[1]) ?>

              <!-- opens up the table below -->
              <button class="open_c" popovertarget="comments . <?= $s["id"] ?>">
                <i class="fas fa-arrow-right"></i>
              </button>

              <!-- form that displays the comments per plan-->
              <form class="comments" id='comments . <?= $s["id"] ?>' action="#" method="post" popover>
                <h2>Kaavan kommentit</h2>
                <!-- closes the comments form -->
                <button popovertarget="comments . <?= $s["id"] ?>" popovertargetaction="hide" class="close">
                  <i class="fas fa-x"></i>
                </button>

                <!-- the comments are fetched here -->
                <?php for ($i = 0; $i < fetch_comments($conn, $s["id"])[1]; $i++): ?>
                  <p class="commentNo"><strong>Kommenti <?= $i + 1 ?>:</strong> </p>
                  <div class="commentInfo">
                    <p><?= htmlspecialchars(fetch_comments($conn, $s["id"])[0][$i]["change_description"]) ?></p>

                    <!-- mark a comment as inappropriate -->
                    <button type="submit" name="delete_c" value="<?= htmlspecialchars(fetch_comments($conn, $s["id"])[0][$i]["id"]) ?>"> asiaton Kommentti</button>
                  </div>
                <?php endfor; ?>
              </form>
            </td>
            <td>
              <form action="#" method="post">
                <button class="delete" name="delete_p" value="<?= htmlspecialchars($s["id"]) ?>">
                  <i class="fas fa-x"></i>
                </button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <!-- a form for adding a new plan  -->
    <form method="post" action="#" id='newPlan' popover>
      <h3>Lisää uusi kaavaehdotusta</h3>
      <!-- hides the form  -->
      <button popovertarget="newPlan" popovertargetaction="hide">
        <i class="fas fa-x"></i>
      </button>
      <div>
        <label for="name">Nimi: </label>
        <input type="text" name="name" id="name">
      </div>
      <div>
        <label for="address">Sijainti: </label>
        <input type="text" name="address" id="address">
      </div>
      <div>
        <label for="shortDesc">Lyhyt kuvaus: </label>
        <input type="text" name="shortDesc" id="shortDesc">
      </div>
      <div>
        <label for="status">kuvaus: </label>
        <input type="text" name="longDesc" id="longDesc">
      </div>
      <div>
        <label for="longDesc">Ehdotuksen tila nyt: </label>
        <select type="text" name="status" id="status">
          <option value=""></option>
          <?php foreach ($status  as $s) : ?>
            <option value="<?= htmlspecialchars($s["id"]) ?>">
              <?= htmlspecialchars($s["name"]) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label for="thumbnail">Thumbnail-kuva(url): </label>
        <input type="text" name="thumbnail" id="thumbnail">
      </div>
      <div>
        <label for="fullP">Täysikokoinen kuva(url): </label>
        <input type="text" name="fullP" id="fullP">
      </div>

      <input type="submit" name="save" value="Tallenna">
      <?php if (!empty($message)): ?>
        <p><?= htmlspecialchars($message) ?></p>
      <?php endif; ?>
    </form>

    <!-- Pagination links -->
    <div class="links">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="admin.php?page=<?= htmlspecialchars($i)  ?>">
          <?= htmlspecialchars($i)  ?>
        </a>
      <?php endfor; ?>
    </div>

    <!-- opens the form for adding a new plan  -->
    <button class="openPopup" popovertarget="newPlan">
      Lisää uusi kaava ehdotusta
    </button>

  </Section>

  <Footer>
    <p>
      <strong>Tekijä:</strong>
      Natnael Beyene
    </p>
    <a href="https://github.com/natnael299">
      Github link
    </a>
  </Footer>

  <script>
    const statusBar = document.querySelectorAll(".change_status");
    // track status changes and makes a fetch request to status.php which then updates the status
    statusBar.forEach((bar) => {
      bar.addEventListener("change", () => {
        const [planId, statusId] = bar.value.split("|");
        if (planId != "" && statusId != "") {
          console.log("make a request");
          fetch(`status.php?id=${planId}&statusId=${statusId}`).then(() => window.location.reload())
        }
      });
    })
  </script>
</body>

</html>
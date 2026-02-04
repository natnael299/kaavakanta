<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="./style/general.css">
  <link rel="stylesheet" href="./style/index.css">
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
      <input class="desktop pln" type="submit" name="suggestion" value="Kaavaehdotukset">
      <input class="desktop reg" type="submit" name="reg" value="Rekisteröidy">
      <input class="desktop login" type="submit" name="login" value="Kirjaudu">
    </nav>

    <!-- nav bar container for mobile -->
    <nav class="nav_bar mobile">
      <input class="pln" type="submit" value="Kaavaehdotukset">
      <input class="reg" type="submit" name="reg" value="Rekisteröidy">
      <input type="submit" class="login" name="login" value="Kirjaudu">
    </nav>
  </Header>
  <Section>
    <div class="upper">
      <img class="desktop" src="./Semifinaali/Assets/images/frontpage_hero.png" alt="">
      <div class="detail">
        <h2>Tervetuloa Kaavakantaan</h2>
        <p>
          Kaavakanta on kunnan verkkopalvelu, jonka kautta kuntalaiset voivat tutustua ajankohtaisiin maankäytön kaavaehdotuksiin ja seurata kaavaprosessin etenemistä.
        </p>
        <p>
          Palvelussa voit tarkastella eri alueita koskevia kaavaehdotuksia, lukea niiden taustatietoja sekä nähdä, missä vaiheessa kaavaprosessi on parhaillaan. Kaavoitus vaikuttaa kunnan ympäristöön, asumiseen ja arjen toimivuuteen. Kaavakannan tavoitteena on tehdä suunnittelusta mahdollisimman avointa ja helposti lähestyttävää.
        </p>
        <p>
          Osa kaavaehdotuksista on avoinna kommentointia varten. Kommenttien jättäminen edellyttää kirjautumista palveluun.
        </p>

        <!-- login link for mobile -->
        <input class="mobile pln" type="submit" value="Tutustuu kaavaendotuksin">
      </div>
    </div>
    <div class="lower">
      <div class="detail">
        <h2>Kaavaprosessi</h2>
        <p>
          Kaavaprosessi etenee vaiheittain suunnittelusta päätöksentekoon.
        </p>

        <p>
          Prosessi alkaa aloitusvaiheesta, jossa kaavamuutoksen tarve arvioidaan ja laaditaan osallistumis- ja arviointisuunnitelma. Tämän jälkeen kaavaa selvitetään selvitysten pohjalta ja laaditaan kaavaluonnos.
        </p>

        <p>
          Valmisteluvaiheessa kaavaluonnos asetetaan nähtäville kuulemista varten, jolloin osalliset voivat esittää mielipiteitä. Saatujen palautteiden perusteella kaavaa muokataan ja laaditaan varsinainen kaavaehdotus, joka asetetaan virallisesti nähtäville. Nähtävilläolon aikana osalliset voivat tehdä muistutuksia ja viranomaiset antaa lausuntoja.
        </p>

        <p>
          Lopuksi kaava etenee hyväksymiskäsittelyyn. Hyväksymisen jälkeen kaava kuulutetaan ja se saa lainvoiman, mikäli siitä ei valiteta.
        </p>

      </div>
      <nav>
        <!-- links -->
        <input class="desktop pln" type="submit" value="Tutustuu kaavaendotuksin">
        <input class="reg" type="submit" value="Rekisteröidy ja kommentoi kaavaehdotuksia">
        <!-- login link for desktop -->
        <input class="login" type="submit" value="Kirjaudu sisään">
      </nav>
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
        window.location.href = "./plan.php";
      })
    })
  </script>
</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="./style/general.css">
</head>
<style>
  @import url(https://fonts.googleapis.com/css?family=Raleway:100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic);

  @import url(https://fonts.googleapis.com/css?family=Roboto:100,200,300,regular,500,600,700,800,900,100italic,200italic,300italic,italic,500italic,600italic,700italic,800italic,900italic);

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    display: flex;
    flex-direction: column;
    height: 100vh;
    font-family: "Roboto";
    background-color: #F6f9f8;
  }



  h1,
  h2,
  h3 {
    font-family: "Raleway";
  }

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
    margin-top: 40px;
    gap: 80px;
    padding-bottom: 100px;
    overflow-y: auto;
  }

  Section .lower {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 25px;
    padding: 0 20px;
  }

  Section .upper {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    padding: 0 10px;
  }

  Section .upper img {
    max-width: 100%;
    height: auto;
    border: 2px solid #2b2d42;
    border-radius: 10px;
  }

  Section .upper img:hover {
    transform: translateX(-5px);
  }

  .upper .detail,
  .lower .detail {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
  }

  .upper .detail p,
  .lower .detail p {
    display: flex;
    text-align: center;
    line-height: 1.5rem;
  }

  .lower nav {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
  }

  .lower nav input {
    padding: 6px 8px;
    width: 200px;
    background-color: #A80521;
    border: none;
    color: white;
    white-space: normal;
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

<body>
  <Header>
    <h3>Kaavakanta</h3>
    <nav>
      <button class="mobile" onclick="showOptions()">
        <i class="fas fa-bars"></i>
      </button>
      <input class="desktop" type="submit" name="suggestion" value="Kaavaehdotukset">
      <input class="desktop" type="submit" name="reg" value="Rekisteröidy">
      <input class="desktop" type="submit" name="login" value="Kirjaudu">
    </nav>
    <form class="nav_bar mobile" action="#" method="post">
      <input type="submit" name="suggestion" value="Kaavaehdotukset">
      <input type="submit" name="reg" value="Rekisteröidy">
      <input type="submit" name="login" value="Kirjaudu">
    </form>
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

        <input class="mobile" type="submit" value="Tutustuu kaavaendotuksin">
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
        <input class="desktop" type="submit" value="Tutustuu kaavaendotuksin">
        <input type="submit" value="Rekisteröidy ja kommentoi kaavaehdotuksia">
        <input type="submit" value="Kirjaudu sisään">
      </nav>
    </div>
  </Section>
  <Footer>
    <p>Tekijä: <strong>Natnael Beyene</strong></p>
    <a href="https://github.com/natnael299">Github link</a>
  </Footer>
  <script>
    const nav_bar = document.querySelector(".nav_bar");

    function showOptions() {
      nav_bar.classList.toggle("visible");
    }
  </script>
</body>

</html>
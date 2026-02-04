<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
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
  }



  h1,
  h2,
  h3 {
    font-family: "Raleway";
  }

  img {
    height: 300p;
  }

  Header {
    display: flex;
    justify-content: space-between;
    padding: 13px 10px;
    align-items: center;
    background-color: black;
    color: white;
  }

  Header input {
    padding: 3px 5px;
  }

  Section {
    display: flex;
    flex-direction: column;
    margin-top: 70px;
    gap: 50px;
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
    white-space: normal;
  }
</style>

<body>
  <Header>
    <h3>Kaavakanta</h3>
    <nav>
      <input type="submit" name="suggestion" value="Kaavaehdotukset">
      <input type="submit" name="reg" value="Rekisteröidy">
      <input type="submit" name="login" value="Kirjaudu">
    </nav>
  </Header>
  <Section>
    <div class="upper">
      <img src="./Semifinaali/Assets/images/frontpage_hero.png" alt="">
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
        <p></p>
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
        <input type="submit" value="Tutustuu kaavaendotuksin">
        <input type="submit" value="Rekisteröidy ja kommentoi kaavaehdotuksia">
        <input type="submit" value="Kirjaudu sisään">
      </nav>
    </div>
  </Section>
  <Footer></Footer>
</body>

</html>
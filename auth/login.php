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
  <Section></Section>
  <Footer>
    <p>Tekijä: <strong>Natnael Beyene</strong></p>
    <a href="https://github.com/natnael299">Github link</a>
  </Footer>


</body>

</html>
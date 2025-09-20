<?php session_start() ?>
<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>
    Globes-ludiques-et-éducatifs-les-enfants-decouvrent-de-nouveaux-endroits-dans-le-monde
  </title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Open+Sans:wght@400;500&display=swap"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr"
    crossorigin="anonymous" />
  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
    defer
    ...></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/FontLoader.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/geometries/TextGeometry.js"></script>

  <link rel="stylesheet" href="css/style.css" />
</head>

<body>
  <!-- Header -->
  <header>
    <div class="container header-container">
      <div class="header-top">
        <a href="index.php" class="logo">
          <div
            style="
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%; /* ou largeur fixe comme 300px */
                height: 100px; /* ou 100%, ou selon le design */
                overflow: hidden; /* masque les débordements */
                position: relative;
                padding-left: 10px;
                margin-bottom: 20px;
                padding-top: 20px;
              ">
            <img src="img/logo_globoos.png" alt="Logo" />
            <span class="logo-text">Vente de globes terrestres écoresponsables et
              personnalisables</span>
          </div>
        </a>

        <div class="header-icons">


          <?php
          if (isset($_SESSION['mail']) && isset($_SESSION['nom'])) {
            $nom = htmlspecialchars($_SESSION['nom']);;
            echo '<a href="dashboard.php">
            <i style="color: var(--purple); padding: 15px; font-size: 20px" class="fa-solid fa-circle-user"></i> ' . $nom . ' 
          </a>';
          } else {
            echo '<a href="inscription.php">
            <i class="fas fa-user" style="color: var(--purple)"></i>
          </a>';
          }

          ?>

          <a href="panier.php">
            <i class="fas fa-shopping-cart" style="color: var(--sage)"></i>
            <!-- <span class="cart-count" style="color: var(--white)"></span> -->
          </a>
        </div>

        <button class="mobile-menu-btn">
          <i class="fas fa-bars" style="padding-top: 14px"></i>
        </button>
      </div>

      <nav>
        <ul>
          <li>
            <a href="./eco.php"><i
                class="fas fa-leaf"
                style="color: var(--sage); font-weight: bold"></i>
              Découverte Artisans écoresponsables </a>
          </li>
          <li>
            <a href="./conseils.php"><i
                class="fas fa-lightbulb"
                style="color: var(--purple); font-weight: bold"></i>
              Conseils pratiques </a>
          </li>

          <li>
            <a href="boutique.php#made-in-france"><i
                class="fas fa-flag"
                style="
                    display: inline-block;
                    font-weight: bold;
                    background: var(--gradient-france);
                    -webkit-background-clip: text;
                    -webkit-text-fill-color: transparent;
                    background-clip: text;
                    color: transparent;
                  "></i>

              Made in France</a>
          </li>
          <li>
            <a href="boutique.php#on-sale" class="highlight"><i class="fas fa-tag"></i> Soldes <span>-30%</span></a>
          </li>
          <li>
            <a href="personnaliser.php"><i
                class="fas fa-gift"
                style="color: var(--purple); font-weight: bold"></i>
              Personnaliser un Kdo</a>
            <!-- <ul class="dropdown-menu">
                <li>
                  <a href="#"><i class="fas fa-child"></i> à un enfant</a>
                </li>
                <li>
                  <a href="#"
                    ><i class="fas fa-paint-roller"></i> à un passionné de
                    décoration</a
                  >
                </li>
                <li>
                  <a href="#"
                    ><i class="fas fa-crown"></i> de collection spéciale</a
                  >
                </li>
                <li>
                  <a href="#"><i class="fas fa-gem"></i> d'édition premium</a>
                </li>
                <li>
                  <a href="#"
                    ><i class="fas fa-gift"></i> Tous nos conseils cadeaux</a
                  >
                </li>
              </ul> -->
          </li>
          <li>
            <a href="boutique.php"><i
                class="fas fa-store"
                style="color: var(--purple); font-weight: bold"></i>
              Boutique</a>
          </li>
        </ul>
      </nav>
    </div>
  </header>
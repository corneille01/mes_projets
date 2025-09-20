<?php session_start();
include("inc/menu.php");

?>

<section>
  <div id="carouselExampleCaptions" class="carousel slide">
    <div class="carousel-indicators">
      <button
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide-to="0"
        class="active"
        aria-current="true"
        aria-label="Slide 1"></button>
      <button
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide-to="1"
        aria-label="Slide 2"></button>
      <button
        type="button"
        data-bs-target="#carouselExampleCaptions"
        data-bs-slide-to="2"
        aria-label="Slide 3"></button>
    </div>

    <div id="car" class="carousel-inner">

    </div>

    <!-- Controls -->
    <button
      class="carousel-control-prev"
      type="button"
      data-bs-target="#carouselExampleCaptions"
      data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button
      class="carousel-control-next"
      type="button"
      data-bs-target="#carouselExampleCaptions"
      data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
</section>

<!--  Section actualités -->
<section class="section-actu">
  <div class="container">
    <div class="section-title">
      <h2>Actualités et Découvertes</h2>
    </div>

    <div id="actu" class="news-grid">




    </div>

    <div class="section-cta">
      <a href="conseils.php" class="btn">Accéder à toutes les actualités</a>
    </div>
  </div>
</section>

<!-- Popup pour les articles -->
<div class="popup-overlay" id="articlePopup">
  <div class="popup-content">
    <div class="popup-header">
      <button class="popup-close" id="closePopup">&times;</button>
    </div>
    <div class="popup-body" id="popupBody">
      <!-- Le contenu sera injecté ici par JavaScript -->
    </div>
    <div class="popup-footer">
      <a href="conseils.php" class="btn">Voir tous les articles</a>
    </div>
  </div>
</div>

<!-- section produits phares -->
<section class="section" style="background-color: var(--light-gray)">
  <div class="container-phare">
    <div class="section-title">
      <h2>Produits Phares</h2>
    </div>

    <!-- Onglets -->
    <div class="product-tabs">
      <button class="tab-btn active" data-tab="1">Globes Ludiques & Éducatifs</button>
      <button class="tab-btn" data-tab="2">Globes Design & Décoratifs</button>
      <button class="tab-btn" data-tab="3">Globes Rares & Artisanaux</button>
    </div>

    <!-- Conteneur produits -->
    <div class="products-container">
      <div class="product-group active" id="tab-1"></div>
      <div class="product-group" id="tab-2"></div>
      <div class="product-group" id="tab-3"></div>
    </div>
  </div>
  <div class="section-cta" style="padding-top: 50px">
    <a href="boutique.php" class="btn" style="background-color: var(--sage)">Aller à la boutique</a>
  </div>
</section>

<!-- Popup produit -->
<div class="product-popup-overlay" id="productPopup">
  <div class="product-popup-content">
    <button class="product-popup-close" id="closeProductPopup">&times;</button>
    <div class="product-popup-left">
      <img id="popupProductImage" src="" alt="" class="product-popup-image">
      <div class="product-popup-thumbnails"></div>
    </div>
    <div class="product-popup-right">
      <h2 id="popupProductTitle" class="product-popup-title"></h2>
      <div id="popupProductRating" class="product-popup-rating"></div>
      <div id="popupProductPrice" class="product-popup-price"></div>
      <p id="popupProductDescription" class="product-popup-description"></p>
      <p style="max-height: 200px; overflow-y:auto" id="popupProductDescriptionstory" class="product-popup-description"></p>
      <p id="caract" class="product-popup-description"></p>


      <!-- 🎨 Personnalisation -->
      <div class="customization-section">
        <h3 class="customization-title">Personnalisez votre globe</h3>

        <div class="customization-option">
          <label for="colorSelect">Couleur du socle:</label>
          <select id="colorSelect">
            <option value="0" data-price="0">Bois naturel (inclus)</option>
            <option value="1" data-price="25">Noir ébène (+25€)</option>
            <option value="2" data-price="30">Blanc nacré (+30€)</option>
            <option value="3" data-price="35">Bois teinté chêne (+35€)</option>
          </select>
        </div>

        <div class="customization-option">
          <label for="messageInput">Message gravé (max 30 caractères):</label>
          <input type="text" id="messageInput" maxlength="30" placeholder="Votre message spécial">
          <small>+15€ pour la gravure personnalisée</small>
        </div>

        <div class="customization-option">
          <label for="giftCheckbox">
            <input type="checkbox" id="giftCheckbox"> Emballage cadeau premium (+10€)
          </label>
        </div>
      </div>

      <!-- ✅ Résumé de la personnalisation -->
      <div class="personalization-summary" id="personalizationSummary">
        <h4>Résumé de votre personnalisation:</h4>
        <div class="personalization-item">
          <span>Produit de base:</span>
          <span id="basePrice">0€</span>
        </div>
        <div id="colorOptionSummary" class="personalization-item" style="display: none;">
          <span>Socle personnalisé:</span>
          <span id="colorPrice">+0€</span>
        </div>
        <div id="messageOptionSummary" class="personalization-item" style="display: none;">
          <span>Gravure personnalisée:</span>
          <span>+15€</span>
        </div>
        <div id="giftOptionSummary" class="personalization-item" style="display: none;">
          <span>Emballage cadeau:</span>
          <span>+10€</span>
        </div>
        <div class="personalization-item personalization-total">
          <span>Total:</span>
          <span id="totalPrice">0€</span>
        </div>
      </div>

      <!-- 🛒 Boutons d'action -->
      <div class="product-popup-actions">
        <button class="btn-add-to-cart">Ajouter au panier</button>
        <button class="btn-wishlist"><i class="far fa-heart"></i></button>
      </div>
    </div>
  </div>
</div>






<!-- Section Idées Cadeaux -->
<section class="section">
  <div class="section-title">
    <h2>Créez un souvenir unique à offrir ou à garder</h2>
    <p>Immortalisez vos plus beaux souvenirs sur votre globe.</p>
  </div>

  <div class="gift-card">
    <!-- Conteneur pour le globe 3D -->
    <div id="globe-canvas-container"></div>
    <div class="gift-content">
      <h3>Concevez votre globe unique</h3>
      <p>
        Utilisez notre outil de personnalisation 3D pour créer une pièce qui
        reflète votre style et vos passions. Chaque détail compte.
      </p>
      <a href="personnaliser.php" class="btn">Commencer la personnalisation</a>
    </div>
  </div>
</section>

<!--  Section engagement  -->
<section class="section-engagement">
  <div class="container">
    <div class="section-title">
      <h2>Engagement et Savoir-Faire</h2>
    </div>

    <div id="engagement" class="commitment-grid">

    </div>

    <!-- Bouton unique -->
    <div class="engagement-btn-container">
      <a href="eco.php" class="btn">Découvrir nos engagements</a>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
  <div id="avis" class="container">
    <div id="titre_avis" class="section-title">
      <h2>Témoignages Clients</h2>
    </div>

    <div id="conteneur_avis" class="testimonial-slider">






      <div id="nav_avis" class="testimonial-nav">

      </div>
    </div>

    <div id="bouton_avis" class="section-cta">
      <a href="boutique.php" class="btn">Découvrir la Boutique</a>
    </div>
  </div>
</section>

<!-- Footer -->
<?php include("inc/footer.php"); ?>

<script src="js/code.js"></script>
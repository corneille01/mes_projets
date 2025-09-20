<?php session_start();
include("inc/menu.php");

?>

<main>
  <!-- Hero Section -->
  <section class="ge-hero">
    <img style="top: 0; left:0;z-index:-1; object-fit:cover; height:100%; width:100%; position:absolute" src="img/découverte.jpg" alt="" />
    <div class="ge-hero-content">
      <h1 class="ge-hero-title">Conseils & Découvertes</h1>
      <p class="ge-hero-subtitle">
        Plongez dans l'univers des globes écoresponsables et
        personnalisables avec nos guides experts et récits inspirants.
      </p>
    </div>
  </section>

  <!-- Barre de recherche -->
  <div class="ge-search-container">
    <div id="check" class="ge-search-box">
      <input
        type="text"
        class="ge-search-input"
        placeholder="Rechercher un article..."
        id="searchInput" />
      <select class="ge-search-select" id="themeSelect">

      </select>
      <select class="ge-search-select" id="dateSelect">
        <option value="">Toutes les dates</option>
        <option value="2025-03">Mars 2025</option>
        <option value="2025-02">Février 2025</option>
        <option value="2025-01">Janvier 2025</option>
        <option value="2024">2024</option>
      </select>
      <button class="ge-search-button" id="searchButton">Rechercher</button>
    </div>
  </div>

  <!-- Boutons de filtrage par catégorie -->
  <div class="ge-navigation-buttons">
    <button class="ge-nav-btn active" data-category="all">
      <i class="fas fa-star"></i> Tous les articles
    </button>
    <button class="ge-nav-btn" data-category="conseils">
      <i class="fas fa-lightbulb"></i> Conseils d'Expert
    </button>
    <button class="ge-nav-btn" data-category="decouvertes">
      <i class="fas fa-compass"></i> Découvertes
    </button>
  </div>

  <section id="ge-all-articles" class="ge-section active">
    <h2 class="ge-section-title">Tous nos conseils et découvertes</h2>

    <div id="arti" class="ge-article-grid">
      <!-- Articles de conseils -->

    </div>
    <div class="ge-no-results" id="allNoResults">
      Aucun article ne correspond à votre recherche. Veuillez essayer avec
      d'autres critères.
    </div>
  </section>
</main>




<?php include("inc/footer.php"); ?>

<script src="js/code.js" defer>
</script>
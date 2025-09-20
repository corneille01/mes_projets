<?php session_start();
include("inc/menu.php");




?>
<div class="eh-boutique-header">
  <h1>Notre Collection Exclusive de Globes Terrestres</h1>
  <p>
    Découvrez des pièces uniques alliant artisanat, design et éducation,
    fabriquées avec passion en Europe
  </p>
</div>

<div class="eh-boutique-container">
  <!--Filtres verticaux -->
  <aside class="eh-filtres-vertical">
    <div class="eh-filtre-groupe">
      <div class="eh-filtre-titre"><span>Prix</span></div>
      <div class="eh-range-slider">
        <input type="range" min="0" max="1000" value="1000" class="eh-slider" id="eh-price-range" />
        <div class="eh-range-values">
          <span>0 €</span>
          <span id="eh-price-value">1000 €</span>
        </div>
      </div>
    </div>

    <div class="eh-filtre-groupe">
      <div class="eh-filtre-titre"><span>Provenance</span></div>
      <div class="eh-filtre-options">
        <div class="eh-filtre-option">
          <input type="checkbox" id="made-in-france" class="eh-filter" data-filter="origin" value="france" />
          <label for="made-in-france">Made in France</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="made-in-europe" class="eh-filter" data-filter="origin" value="europe" />
          <label for="made-in-europe">Europe</label>
        </div>
      </div>
    </div>

    <div class="eh-filtre-groupe">
      <div class="eh-filtre-titre"><span>Promotions</span></div>
      <div class="eh-filtre-options">
        <div class="eh-filtre-option">
          <input type="checkbox" id="on-sale" class="eh-filter" data-filter="sale" value="true" />
          <label for="on-sale">En solde</label>
        </div>
      </div>
    </div>

    <div class="eh-filtre-groupe">
      <div class="eh-filtre-titre"><span>Usage</span></div>
      <div class="eh-filtre-options">
        <div class="eh-filtre-option">
          <input type="checkbox" id="usage-educatif" class="eh-filter" data-filter="usage" value="educatif" />
          <label for="usage-educatif">Éducatif</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="usage-collection" class="eh-filter" data-filter="usage" value="collection" />
          <label for="usage-collection">Collection</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="usage-decoration" class="eh-filter" data-filter="usage" value="decoration" />
          <label for="usage-decoration">Décoration</label>
        </div>
      </div>
    </div>

    <div class="eh-filtre-groupe">
      <div class="eh-filtre-titre"><span>Destinataire</span></div>
      <div class="eh-filtre-options">
        <div class="eh-filtre-option">
          <input type="checkbox" id="target-children" class="eh-filter" data-filter="target" value="children" />
          <label for="target-children">Enfants</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="target-teachers" class="eh-filter" data-filter="target" value="teachers" />
          <label for="target-teachers">Enseignants</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="target-decorators" class="eh-filter" data-filter="target" value="decorators" />
          <label for="target-decorators">Décorateurs</label>
        </div>
      </div>
    </div>

    <div class="eh-filtre-groupe">
      <div class="eh-filtre-titre"><span>Occasion</span></div>
      <div class="eh-filtre-options">
        <div class="eh-filtre-option">
          <input type="checkbox" id="occasion-birth" class="eh-filter" data-filter="occasion" value="birth" />
          <label for="occasion-birth">Naissance/Baptême</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="occasion-birthday" class="eh-filter" data-filter="occasion" value="birthday" />
          <label for="occasion-birthday">Anniversaire</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="occasion-professional" class="eh-filter" data-filter="occasion" value="professional" />
          <label for="occasion-professional">Cadeau professionnel</label>
        </div>
        <div class="eh-filtre-option">
          <input type="checkbox" id="occasion-other" class="eh-filter" data-filter="occasion" value="other" />
          <label for="occasion-other">Autres occasions</label>
        </div>
      </div>
    </div>

    <button class="eh-bouton-filtres" id="eh-apply-filters">Appliquer les filtres</button>
    <button class="eh-effacer-filtres" id="eh-clear-filters" style="width:100%; margin-top:10px; text-align:center">
      Effacer tous les filtres
    </button>
  </aside>

  <!-- 🧩 Zone des produits -->
  <main class="eh-produits-zone">
    <div class="eh-resultats-filtres" id="eh-active-filters">
      <div class="eh-filtres-actifs" id="eh-active-filters-list"></div>
      <div id="eh-products-count">12 produits</div>
    </div>

    <div class="eh-produits-controles">
      <div class="eh-tri-options">
        <span>Trier par : </span>
        <select id="eh-sort-options">
          <option value="default">Pertinence</option>
          <option value="price-asc">Prix croissant</option>
          <option value="price-desc">Prix décroissant</option>
          <option value="rating">Meilleures notes</option>
          <option value="newest">Nouveautés</option>
        </select>
      </div>
      <div class="eh-vue-options">
        <button class="eh-active" data-view="grid">Grille</button>
        <button data-view="list">Liste</button>
      </div>
    </div>

    <div class="eh-produits-grid" id="eh-products-container">
      <!-- produits injectés dynamiquement -->
    </div>

    <div class="eh-pagination" id="eh-pagination"></div>
  </main>
</div>

<!-- 🪄 POPUP PRODUIT -->
<div class="product-popup-overlay" id="productPopup" style="display:none;">
  <div class="product-popup-content">
    <button class="product-popup-close" id="closeProductPopup">&times;</button>

    <!-- colonne gauche -->
    <div class="product-popup-left">
      <img id="popupProductImage" src="" alt="" class="product-popup-image" />
      <div class="product-popup-thumbnails"></div>
    </div>

    <!-- colonne droite -->
    <div class="product-popup-right">
      <h2 id="popupProductTitle" class="product-popup-title"></h2>
      <div id="popupProductRating" class="product-popup-rating"></div>
      <div id="popupProductPrice" class="product-popup-price"></div>
      <p id="popupProductDescription" class="product-popup-description"></p>
      <p id="popupProductDescriptionstory" class="product-popup-description" style="max-height:200px; overflow-y:auto;"></p>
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
          <input type="text" id="messageInput" maxlength="30" placeholder="Votre message spécial" />
          <small>+15€ pour la gravure personnalisée</small>
        </div>
        <div class="customization-option">
          <label><input type="checkbox" id="giftCheckbox" /> Emballage cadeau premium (+10€)</label>
        </div>
      </div>

      <!-- Résumé personnalisation -->
      <div class="personalization-summary" id="personalizationSummary">
        <h4>Résumé de votre personnalisation:</h4>
        <div class="personalization-item">
          <span>Produit de base:</span>
          <span id="basePrice">0€</span>
        </div>
        <div id="colorOptionSummary" class="personalization-item" style="display:none;">
          <span>Socle personnalisé:</span>
          <span id="colorPrice">+0€</span>
        </div>
        <div id="messageOptionSummary" class="personalization-item" style="display:none;">
          <span>Gravure personnalisée:</span>
          <span>+15€</span>
        </div>
        <div id="giftOptionSummary" class="personalization-item" style="display:none;">
          <span>Emballage cadeau:</span>
          <span>+10€</span>
        </div>
        <div class="personalization-item personalization-total">
          <span>Total:</span>
          <span id="totalPrice">0€</span>
        </div>
      </div>

      <!-- 🛒 Actions -->
      <div class="product-popup-actions">
        <button class="btn-add-to-cart">Ajouter au panier</button>
        <button class="btn-wishlist"><i class="far fa-heart"></i></button>
      </div>
    </div>
  </div>
</div>



<script>
  document.addEventListener("DOMContentLoaded", function() {
    fetch('../api_globoos/index_api.php?tuveuxquoi=produits')
      .then(r => r.json())
      .then(data => {

        // Convertir certains champs JSON string et définir sale
        let productsData = data.map(product => ({
          ...product,
          usage: JSON.parse(product.usage),
          target: JSON.parse(product.cible),
          occasion: JSON.parse(product.occasion),
          sale: product.promotion === 1
        }));

        let currentView = "grid";
        let currentFilters = {
          price: 1000,
          origin: [],
          sale: false,
          usage: [],
          target: [],
          occasion: []
        };
        let activeFilters = {};
        let sortedProducts = [...productsData];
        let currentPage = 1;
        const productsPerPage = 6;

        // Éléments DOM
        const productsContainer = document.getElementById("eh-products-container");
        const priceSlider = document.getElementById("eh-price-range");
        const priceValue = document.getElementById("eh-price-value");
        const applyFiltersBtn = document.getElementById("eh-apply-filters");
        const clearFiltersBtn = document.getElementById("eh-clear-filters");
        const sortSelect = document.getElementById("eh-sort-options");
        const viewButtons = document.querySelectorAll(".eh-vue-options button");
        const filterCheckboxes = document.querySelectorAll(".eh-filter");
        const activeFiltersContainer = document.getElementById("eh-active-filters-list");
        const productsCountElement = document.getElementById("eh-products-count");
        const paginationContainer = document.getElementById("eh-pagination");

        renderProducts(sortedProducts);
        renderPagination(sortedProducts);
        updateProductsCount(sortedProducts.length);

        // Slider prix
        priceSlider.addEventListener("input", function() {
          priceValue.textContent = this.value + " €";
          currentFilters.price = parseInt(this.value);
        });

        // Boutons
        applyFiltersBtn.addEventListener("click", applyFilters);
        clearFiltersBtn.addEventListener("click", clearAllFilters);
        sortSelect.addEventListener("change", function() {
          sortProducts(this.value);
        });
        viewButtons.forEach(button => button.addEventListener("click", function() {
          changeView(this.getAttribute("data-view"));
        }));

        // Checkboxes
        filterCheckboxes.forEach(checkbox => {
          checkbox.addEventListener("change", function() {
            const type = this.getAttribute("data-filter");
            const value = this.value;
            if (type === "sale") currentFilters.sale = this.checked;
            else {
              if (this.checked && !currentFilters[type].includes(value)) currentFilters[type].push(value);
              else if (!this.checked) {
                const index = currentFilters[type].indexOf(value);
                if (index > -1) currentFilters[type].splice(index, 1);
              }
            }
            applyFilters(); // 🔥 applique automatiquement dès changement
          });
        });


        // ------------------
        // Fonctions
        // ------------------

        function applyFilters() {
          activeFilters = {
            ...currentFilters
          };
          updateActiveFiltersDisplay();
          const filtered = productsData.filter(p => {
            if (p.price > activeFilters.price) return false;
            if (activeFilters.origin.length && !activeFilters.origin.includes(p.origine)) return false;
            if (activeFilters.sale && !p.sale) return false;
            if (activeFilters.usage.length && !activeFilters.usage.some(u => p.usage.includes(u))) return false;
            if (activeFilters.target.length && !activeFilters.target.some(t => p.target.includes(t))) return false;
            if (activeFilters.occasion.length && !activeFilters.occasion.some(o => p.occasion.includes(o))) return false;
            return true;
          });
          sortedProducts = [...filtered];
          currentPage = 1;
          sortProducts(sortSelect.value);
          updateProductsCount(filtered.length);
        }

        function sortProducts(criteria) {
          switch (criteria) {
            case "price-asc":
              sortedProducts.sort((a, b) => a.price - b.price);
              break;
            case "price-desc":
              sortedProducts.sort((a, b) => b.price - a.price);
              break;
            case "rating":
              sortedProducts.sort((a, b) => b.etoile - a.etoile);
              break;
            case "newest":
              sortedProducts.sort((a, b) => b.id - a.id);
              break;
            default:
              sortedProducts = [...productsData].filter(p => sortedProducts.some(sp => sp.id === p.id));
          }
          renderProducts(sortedProducts);
          renderPagination(sortedProducts);
        }

        function changeView(view) {
          currentView = view;
          viewButtons.forEach(b => b.classList.remove("eh-active"));
          document.querySelector(`.eh-vue-options button[data-view="${view}"]`).classList.add("eh-active");
          if (view === "list") {
            productsContainer.classList.add("eh-produits-list");
            productsContainer.classList.remove("eh-produits-grid");
            document.querySelectorAll(".eh-carte-produit").forEach(p => p.classList.add("liste"));
          } else {
            productsContainer.classList.remove("eh-produits-list");
            productsContainer.classList.add("eh-produits-grid");
            document.querySelectorAll(".eh-carte-produit").forEach(p => p.classList.remove("liste"));
          }
        }

        function renderProducts(products) {
          productsContainer.innerHTML = "";

          if (!products.length) {
            productsContainer.innerHTML = `
            <div class="eh-aucun-resultat">
              <h3>Aucun produit ne correspond à vos critères</h3>
              <p>Essayez de modifier vos filtres ou de réinitialiser votre recherche.</p>
            </div>`;
            return;
          }

          const start = (currentPage - 1) * productsPerPage;
          const end = start + productsPerPage;
          const toShow = products.slice(start, end);

          toShow.forEach(p => {
            const productEl = document.createElement("div");
            productEl.className = "eh-carte-produit";
            productEl.setAttribute("data-id", p.id);

            // Badges
            let badgesHTML = "";
            if (p.sale) badgesHTML += `<span class="eh-badge eh-badge-solde">SOLDE</span>`;
            if (p.origine === "france") badgesHTML += `<span class="eh-badge eh-badge-madeinfrance">Made in France</span>`;
            if (p.origine === "europe") badgesHTML += `<span class="eh-badge eh-badge-exclusivite">Fabriqué en Europe</span>`;

            // Étoiles
            let starsHTML = "";
            for (let i = 1; i <= 5; i++) {
              starsHTML += i <= p.etoile ? `<i class="fas fa-star"></i>` : `<i class="far fa-star"></i>`;
            }

            productEl.innerHTML = `
              <div class="eh-produit-image">
                <img src="img/${p.image}" alt="${p.nom}">
                <div class="eh-badges">${badgesHTML}</div>
              </div>
              <div class="eh-produit-infos">
                <div class="eh-produit-categorie">${p.categorie}</div>
                <h3 class="eh-produit-titre">${p.nom}</h3>
                <div class="eh-produit-notes">
                  <div class="eh-etoiles">${starsHTML}</div>
                  <span class="eh-nb-avis">(${p.avis} avis)</span>
                </div>
                <div class="eh-produit-prix">
                  ${p.prix_initial ? `<span class="eh-prix-original">${p.prix_initial} €</span>` : ""}
                  <span class="eh-prix-actuel">${p.prix} €</span>
                  <span class="eh-paiement-3x">3x ${(p.prix/3).toFixed(2)} € sans frais</span>
                </div>
                <p class="eh-produit-description">${p.description}</p>
                <div class="eh-produit-actions">
                  <button id="ajouterpanier" class="eh-bouton-ajouter">Ajouter au panier</button>
                  <button  class="eh-bouton-details">Voir détails</button>
                </div>
              </div>`;

            productsContainer.appendChild(productEl);

            // Listener pour ouvrir le popup
            const detailsBtn = productEl.querySelector(".eh-bouton-details");
            detailsBtn.addEventListener("click", () => {
              const popup = document.getElementById("productPopup");
              popup.style.display = "flex";

              // Contenu
              document.getElementById("popupProductImage").src = "img/" + p.image;
              document.getElementById("popupProductTitle").textContent = p.nom;
              document.getElementById("popupProductPrice").textContent = p.prix + " €";
              document.getElementById("popupProductDescription").textContent = p.description;
              document.getElementById("popupProductDescriptionstory").textContent = p.description_detail || "";
              document.getElementById("caract").textContent = p.caracteristique || "";

              // Étoiles et avis
              const starsEl = document.getElementById("popupProductRating");
              starsEl.innerHTML = "";
              for (let i = 1; i <= 5; i++) {
                starsEl.innerHTML += i <= p.etoile ? `<i class="fas fa-star"></i>` : `<i class="far fa-star"></i>`;
              }
              starsEl.innerHTML += ` <span>(${p.avis} avis)</span>`;

              //  Résumé personnalisation
              initPersonalization(p);
            });
          });

          changeView(currentView);

          // Listener pour fermer le popup
          const closeBtn = document.getElementById("closeProductPopup");
          closeBtn.addEventListener("click", () => {
            document.getElementById("productPopup").style.display = "none";
          });
        }


        // ajouter au panier 

        productsContainer.addEventListener("click", (e) => {
          if (e.target.classList.contains("eh-bouton-ajouter")) {
            const productEl = e.target.closest(".eh-carte-produit");
            const idProduit = productEl.dataset.id;
            const nom = productEl.querySelector(".eh-produit-titre").textContent;
            const prix = parseFloat(productEl.querySelector(".eh-prix-actuel").textContent.replace(" €", ""));
            const quantite = 1;


            console.log("Clic sur Ajouter au panier !");
            console.log({
              idProduit,
              nom,
              prix,
              quantite,

            });

            fetch("../api_globoos/index_api.php", {
                method: "POST",
                headers: {
                  "Content-Type": "application/json"
                },
                credentials: "include",
                body: JSON.stringify({
                  action: "ajouter_panier",
                  produit_id: idProduit,
                  nom,
                  prix,
                  quantite
                })
              })
              .then(res => res.json())
              .then(data => {
                if (data.ok) {
                  alert(data.msg); // ✅ affiche le message
                } else {
                  alert("Erreur : " + data.msg);
                }
              })
              .catch(err => console.error(err));

          }
        });





        function renderPagination(products) {
          paginationContainer.innerHTML = "";
          const totalPages = Math.ceil(products.length / productsPerPage);
          if (totalPages <= 1) return;

          const prev = document.createElement("div");
          prev.className = "eh-page-btn";
          prev.innerHTML = "&lt;";
          if (currentPage > 1) prev.addEventListener("click", () => {
            currentPage--;
            renderProducts(sortedProducts);
            renderPagination(sortedProducts);
          });
          else prev.classList.add("disabled");
          paginationContainer.appendChild(prev);

          for (let i = 1; i <= totalPages; i++) {
            const page = document.createElement("div");
            page.className = "eh-page-btn";
            if (i === currentPage) page.classList.add("active");
            page.textContent = i;
            page.addEventListener("click", () => {
              currentPage = i;
              renderProducts(sortedProducts);
              renderPagination(sortedProducts);
            });
            paginationContainer.appendChild(page);
          }

          const next = document.createElement("div");
          next.className = "eh-page-btn";
          next.innerHTML = "&gt;";
          if (currentPage < totalPages) next.addEventListener("click", () => {
            currentPage++;
            renderProducts(sortedProducts);
            renderPagination(sortedProducts);
          });
          else next.classList.add("disabled");
          paginationContainer.appendChild(next);
        }

        function updateActiveFiltersDisplay() {
          activeFiltersContainer.innerHTML = "";
          if (activeFilters.price < 1000) activeFiltersContainer.appendChild(createActiveFilterElement("price", `Moins de ${activeFilters.price}€`));
          activeFilters.origin.forEach(o => {
            let t = o === "france" ? "Made in France" : o === "europe" ? "Fabriqué en Europe" : "Autre origine";
            activeFiltersContainer.appendChild(createActiveFilterElement("origin", t));
          });
          if (activeFilters.sale) activeFiltersContainer.appendChild(createActiveFilterElement("sale", "En solde"));
          activeFilters.usage.forEach(u => {
            let t = u === "educatif" ? "Éducatif" : u === "collection" ? "Collection" : "Décoration";
            activeFiltersContainer.appendChild(createActiveFilterElement("usage", t));
          });
          activeFilters.target.forEach(tg => {
            let t = tg === "children" ? "Enfants" : tg === "teachers" ? "Enseignants" : "Décorateurs";
            activeFiltersContainer.appendChild(createActiveFilterElement("target", t));
          });
          activeFilters.occasion.forEach(o => {
            let t = o === "birth" ? "Naissance/Baptême" : o === "birthday" ? "Anniversaire" : o === "professional" ? "Cadeau pro" : "Autre occasion";
            activeFiltersContainer.appendChild(createActiveFilterElement("occasion", t));
          });
        }

        function createActiveFilterElement(type, text) {
          const el = document.createElement("div");
          el.className = "eh-filtre-actif";
          el.innerHTML = `${text} <button type="button" data-type="${type}" data-value="${text}">×</button>`;
          el.querySelector("button").addEventListener("click", () => removeFilter(type, text));
          return el;
        }

        function removeFilter(type, text) {
          clearAllFilters();
        }

        function clearAllFilters() {
          currentFilters = {
            price: 1000,
            origin: [],
            sale: false,
            usage: [],
            target: [],
            occasion: []
          };
          activeFilters = {
            ...currentFilters
          };
          priceSlider.value = 1000;
          priceValue.textContent = "1000 €";
          filterCheckboxes.forEach(c => c.checked = false);
          updateActiveFiltersDisplay();
          sortedProducts = [...productsData];
          currentPage = 1;
          renderProducts(sortedProducts);
          renderPagination(sortedProducts);
          updateProductsCount(sortedProducts.length);
        }

        function updateProductsCount(count) {
          productsCountElement.textContent = `${count} produit${count!==1?"s":""}`;
        }

        // Gestion des liens du menu
        const hash = window.location.hash.substring(1);
        if (hash) {
          let checkbox = null;
          if (hash === "made-in-france") checkbox = document.getElementById("made-in-france");
          else if (hash === "on-sale") checkbox = document.getElementById("on-sale");
          else if (hash === "usage-educatif") checkbox = document.getElementById("usage-educatif");
          else if (hash === "usage-decoration") checkbox = document.getElementById("usage-decoration");
          else if (hash === "decoration") checkbox = document.getElementById("usage-decoration");
          else if (hash === "collection") checkbox = document.getElementById("usage-collection");
          if (checkbox) {
            checkbox.checked = true;
            const event = new Event("change", {
              bubbles: true
            });
            checkbox.dispatchEvent(event);
            applyFilters();
          }
        }

      }); // fin fetch



    // ------------------
    // Gestion du popup produit
    // ------------------
    const productPopup = document.getElementById("productPopup");
    const popupContent = productPopup.querySelector(".product-popup-content");
    const closeBtn = document.getElementById("closeProductPopup");

    // Fonction pour fermer le popup
    function closeProductPopup() {
      productPopup.style.display = "none";
    }

    // Fermer popup au clic sur la croix
    closeBtn.addEventListener("click", closeProductPopup);

    // Fermer popup au clic à l'extérieur du contenu
    productPopup.addEventListener("click", (e) => {
      if (!popupContent.contains(e.target)) {
        closeProductPopup();
      }
    });

    // ------------------
    // Résumé personnalisation
    // ------------------
    function initPersonalization(p) {
      const colorSelect = document.getElementById("colorSelect");
      const messageInput = document.getElementById("messageInput");
      const giftCheckbox = document.getElementById("giftCheckbox");

      const summary = document.getElementById("personalizationSummary");
      const colorOptionSummary = document.getElementById("colorOptionSummary");
      const messageOptionSummary = document.getElementById("messageOptionSummary");
      const giftOptionSummary = document.getElementById("giftOptionSummary");
      const basePriceEl = document.getElementById("basePrice");
      const colorPriceEl = document.getElementById("colorPrice");
      const totalPriceEl = document.getElementById("totalPrice");

      // Reset
      colorSelect.value = "0";
      messageInput.value = "";
      giftCheckbox.checked = false;

      basePriceEl.textContent = p.prix + "€";
      colorOptionSummary.style.display = "none";
      messageOptionSummary.style.display = "none";
      giftOptionSummary.style.display = "none";
      summary.style.display = "none"; // <- reste caché par défaut
      totalPriceEl.textContent = p.prix + "€";

      function updateTotal() {
        let total = p.prix;
        let showSummary = false; // on commence caché

        // Socle
        const colorOption = colorSelect.options[colorSelect.selectedIndex];
        const colorPrice = parseInt(colorOption.dataset.price);
        if (colorPrice > 0) {
          total += colorPrice;
          colorOptionSummary.style.display = "flex";
          colorPriceEl.textContent = "+" + colorPrice + "€";
          showSummary = true; // on affiche
        } else colorOptionSummary.style.display = "none";

        // Gravure
        if (messageInput.value.trim() !== "") {
          total += 15;
          messageOptionSummary.style.display = "flex";
          showSummary = true;
        } else messageOptionSummary.style.display = "none";

        // Emballage cadeau
        if (giftCheckbox.checked) {
          total += 10;
          giftOptionSummary.style.display = "flex";
          showSummary = true;
        } else giftOptionSummary.style.display = "none";

        totalPriceEl.textContent = total + "€";

        // Afficher le résumé uniquement si au moins une option est sélectionnée
        summary.style.display = showSummary ? "block" : "none";
      }

      colorSelect.addEventListener("change", updateTotal);
      messageInput.addEventListener("input", updateTotal);
      giftCheckbox.addEventListener("change", updateTotal);

      updateTotal();
    }




  });
</script>



<?php include("inc/footer.php"); ?>
 /* ================================
   carrousel page accueil
=================================*/
fetch('../api_globoos/index_api.php?tuveuxquoi=carrousel')
  .then(r => r.json())
  .then(data => {
    data = data.reverse(); // les derniers d'abord
    let carrousel = "";

    data.forEach((ligne, index) => {
      // la première slide reçoit "active", les autres non
      const activeClass = index === 0 ? "active" : "";

      carrousel += `
        <div class="carousel-item ${activeClass}">
          <img src="img/${ligne.image}" class="d-block w-100" alt="${ligne.titre}" />
          <div class="carousel-caption d-none d-md-block">
            <h5>${ligne.titre}</h5>
            <p>${ligne.texte}</p>
            <a href="${ligne.lien}" class="btn btn-primary">${ligne.texte_lien}</a>
          </div>
        </div>
      `;
    });

    document.querySelector("#car").innerHTML = carrousel;
  })
  .catch(err => console.error("Erreur fetch carrousel :", err));



/* ================================
   cards et popup section actualités page accueil
=================================*/
document.addEventListener('DOMContentLoaded', function() {
  fetch('../api_globoos/index_api.php?tuveuxquoi=actu')
    .then(response => response.json())
    .then(data => {
      data.reverse(); // Les derniers d'abord
      let card = "";

      // Fonction pour formater la date en français
      function formatDateFR(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('fr-FR', { day: 'numeric', month: 'long', year: 'numeric' });
      }

      data.slice(0, 3).forEach(ligne => {
        card += `<div class="news-card">
          <div class="news-img">
            <img src="img/${ligne.image}" alt="${ligne.titre}" />
          </div>
          <span class="news-date">${formatDateFR(ligne.date)}</span>
          <div class="news-content">
            <h3>${ligne.titre}</h3>
            <p>${ligne.contenu_court}</p>
            <a class="read-more">Lire la suite <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>`;
      });

      // Injecte toutes les cartes en une fois
      document.querySelector('#actu').innerHTML = card;

      // Maintenant que les cartes sont dans le DOM, ajoute les événements
      const links = document.querySelectorAll('.read-more');
      links.forEach((link, index) => {
        link.addEventListener('click', function() {
          let popupBody = document.getElementById('popupBody');
          if (popupBody && data[index]) {
            let article = data[index];
            let pop = `
              <img src="img/${article.image}" alt="${article.titre}" class="popup-img">
              <h3 class="popup-title">${article.titre}</h3>
              <span class="popup-date">${formatDateFR(article.date)}</span>
              <div class="popup-text">${article.contenu_long}</div>
            `;
            popupBody.innerHTML = pop;
            document.getElementById('articlePopup').style.display = 'flex';
          }
        });
      });
    })
    .catch(err => console.error("Erreur fetch :", err));

  // Fermer le popup
  const closeBtn = document.getElementById('closePopup');
  if (closeBtn) {
    closeBtn.addEventListener('click', function() {
      document.getElementById('articlePopup').style.display = 'none';
    });
  }

  // Fermer le popup en cliquant à l'extérieur
  const articlePopup = document.getElementById('articlePopup');
  if (articlePopup) {
    articlePopup.addEventListener('click', function(e) {
      if (e.target === this) {
        this.style.display = 'none';
      }
    });
  }
});







/* ================================
   produits phares
=================================*/

document.addEventListener('DOMContentLoaded', function () {
  let products = {};

  // --- Récupération des produits ---
  fetch('../api_globoos/index_api.php?tuveuxquoi=produits')
    .then(r => r.json())
    .then(data => {
      products = data.reduce((acc, p) => (acc[p.id] = p, acc), {});
      renderProducts(data);
      initTabs();
      bindPopupEvents();
      bindPersonalization();
    })
    .catch(console.error);

  // --- Rendu des produits (3 derniers par catégorie) ---
function renderProducts(data) {
  const groups = {
    educatif: document.getElementById("tab-1"),
    decoration: document.getElementById("tab-2"),
    collection: document.getElementById("tab-3"),
  };

  const cats = [
    { key: "educatif", match: "éducatif" },
    { key: "decoration", match: "décoration" },
    { key: "collection", match: "collection" },
  ];

  // Vider les onglets avant rendu
  Object.values(groups).forEach(g => g.innerHTML = "");

  cats.forEach(cat => {
    // Filtrer les produits de la catégorie
    let filtered = data.filter(p => (p.categorie || "").toLowerCase().includes(cat.match.toLowerCase()));

    // Prendre les 3 derniers produits (les plus récents)
    let lastThree = filtered.slice(-3);

    lastThree.forEach(product => {
      const card = document.createElement("div");
      card.className = "product-card";

      // Prix
      let priceHTML = '';
      if (product.promotion && product.prix_initial) {
        priceHTML = `<div class="product-price">
                       <span class="old-price" style="text-decoration: line-through;">${product.prix_initial}€</span> 
                       <span class="price">${product.prix}€</span> 
                       <small>ou 3x ${(product.prix / 3).toFixed(2)}€</small>
                     </div>`;
      } else {
        priceHTML = `<div class="product-price">
                       <span class="price">${product.prix}€</span> 
                       <small>ou 3x ${(product.prix / 3).toFixed(2)}€</small>
                     </div>`;
      }

      card.innerHTML = `
        <div class="product-img">
          <img src="img/${product.image || ''}" alt="${product.nom || ''}">
        </div>
        ${product.origine === "france" ? '<div class="product-badge">Made in France</div>' : ""}
        <div class="product-content">
          <div class="product-category">${product.categorie || ''}</div>
          <h3 class="product-title">${product.nom || ''}</h3>
          <div class="product-rating">${renderStars(product.etoile)}</div>
          ${priceHTML}
          <div class="eh-produit-description">${product.description || ''}</div>
          <div class="section-cta">
            <button class="btn product-details-btn" data-product="${product.id}">En savoir plus</button>
          </div>
        </div>
      `;

      groups[cat.key].appendChild(card);
    });
  });

  bindProductButtons();
}



  // --- Etoiles ---
  function renderStars(rating) {
    const r = Number(rating) || 0;
    let html = "";
    for (let i = 1; i <= 5; i++) {
      if (i <= Math.floor(r)) html += '<i class="fas fa-star"></i>';
      else if (i === Math.ceil(r) && !Number.isInteger(r)) html += '<i class="fas fa-star-half-alt"></i>';
      else html += '<i class="far fa-star"></i>';
    }
    return html;
  }

  // --- Boutons "En savoir plus" ---
  function bindProductButtons() {
  document.querySelectorAll('.product-details-btn').forEach(btn => {
    btn.addEventListener('click', function (e) {
       e.preventDefault();
      const id = this.getAttribute('data-product');
      const p = products[id];
      if (!p) return;

      const titleEl = document.getElementById('popupProductTitle');
      const priceEl = document.getElementById('popupProductPrice');
      const descEl = document.getElementById('popupProductDescription');
      const storyEl = document.getElementById('popupProductDescriptionstory');
      const caract = document.getElementById('caract');
      const ratingEl = document.getElementById('popupProductRating');
      const imageEl = document.getElementById('popupProductImage');

      if(titleEl) titleEl.textContent = p.nom || '';
      if(priceEl) priceEl.textContent = (p.prix || 0) + '€';
      if(descEl) descEl.textContent = p.description || '';
      if(storyEl) storyEl.textContent = p.description_detail || '';
      if(caract) caract.textContent = p.caracteristique || '';
      if(ratingEl) ratingEl.innerHTML = renderStars(p.etoile);
      if(imageEl) imageEl.src = `img/${p.image || ''}`;

      document.getElementById('colorSelect').selectedIndex = 0;
      document.getElementById('messageInput').value = '';
      document.getElementById('giftCheckbox').checked = false;
      updatePersonalizationSummary(p.prix);

      const popupOverlay = document.getElementById('productPopup');
      if(popupOverlay) popupOverlay.style.display = 'flex';
    });
  });
}


  // --- Popup ---
  const popupOverlay = document.getElementById('productPopup');
  const closeBtn = document.getElementById('closeProductPopup');

  function openPopup() {
    popupOverlay.style.display = 'flex';
  }
  function closePopup() {
    popupOverlay.style.display = 'none';
  }
  function bindPopupEvents() {
    closeBtn.addEventListener('click', closePopup);
    popupOverlay.addEventListener('click', function (e) {
      if (e.target === popupOverlay) closePopup();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closePopup();
    });
  }

  // --- Personnalisation ---
 function updatePersonalizationSummary(basePrice) {
  const colorSelect = document.getElementById('colorSelect');
  const messageInput = document.getElementById('messageInput');
  const giftCheckbox = document.getElementById('giftCheckbox');

  const colorPrice = parseInt(colorSelect.options[colorSelect.selectedIndex].getAttribute('data-price')) || 0;
  const messagePrice = messageInput.value.trim() !== '' ? 15 : 0;
  const giftPrice = giftCheckbox.checked ? 10 : 0;

  const total = (Number(basePrice) || 0) + colorPrice + messagePrice + giftPrice;

  // --- mise à jour des prix ---
  document.getElementById('basePrice').textContent = basePrice + '€';
  document.getElementById('totalPrice').textContent = total + '€';
  document.getElementById('colorPrice').textContent = (colorPrice > 0 ? '+' + colorPrice : '+0') + '€';

  // --- affichage des sections ---
  const colorSummary = document.getElementById('colorOptionSummary');
  const msgSummary = document.getElementById('messageOptionSummary');
  const giftSummary = document.getElementById('giftOptionSummary');
  const wrap = document.getElementById('personalizationSummary');

  colorSummary.style.display = colorPrice > 0 ? 'flex' : 'none';
  msgSummary.style.display = messagePrice > 0 ? 'flex' : 'none';
  giftSummary.style.display = giftPrice > 0 ? 'flex' : 'none';
  wrap.style.display = (colorPrice > 0 || messagePrice > 0 || giftPrice > 0) ? 'block' : 'none';
}


  function bindPersonalization() {
    const getBase = () => parseInt(document.getElementById('popupProductPrice').textContent) || 0;
    document.getElementById('colorSelect').addEventListener('change', () => updatePersonalizationSummary(getBase()));
    document.getElementById('messageInput').addEventListener('input', () => updatePersonalizationSummary(getBase()));
    document.getElementById('giftCheckbox').addEventListener('change', () => updatePersonalizationSummary(getBase()));
  }

  // --- Onglets ---
  function initTabs() {
    const tabs = document.querySelectorAll(".tab-btn");
    const groups = document.querySelectorAll(".product-group");
    tabs.forEach(tab => {
      tab.addEventListener("click", () => {
        tabs.forEach(t => t.classList.remove("active"));
        groups.forEach(g => g.classList.remove("active"));
        tab.classList.add("active");
        document.getElementById("tab-" + tab.dataset.tab).classList.add("active");
      });
    });
  }
});




/* ================================
   Initialisation Globe 3D
=================================*/
function initGlobe3D(containerId) {
  const container = document.getElementById(containerId);
  if (!container) return;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(
    75,
    container.clientWidth / container.clientHeight,
    0.1,
    1000
  );
  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });

  renderer.setSize(container.clientWidth, container.clientHeight);
  container.appendChild(renderer.domElement);

  // Texture Terre
  const textureLoader = new THREE.TextureLoader();
  const mapTexture = textureLoader.load(
    "https://unpkg.com/three-globe@2.27.0/example/img/earth-day.jpg"
  );

  const globeGeometry = new THREE.SphereGeometry(2, 64, 64);
  const globeMaterial = new THREE.MeshStandardMaterial({
    map: mapTexture,
    roughness: 0.7,
    metalness: 0.1,
  });
  const globeMesh = new THREE.Mesh(globeGeometry, globeMaterial);
  scene.add(globeMesh);

  // Lumières
  scene.add(new THREE.AmbientLight(0x404040));
  const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
  directionalLight.position.set(5, 3, 5).normalize();
  scene.add(directionalLight);

  // Caméra
  camera.position.z = 4;

  // Animation
  function animate() {
    requestAnimationFrame(animate);
    globeMesh.rotation.y += 0.005;
    renderer.render(scene, camera);
  }
  animate();

  // Resize
  window.addEventListener("resize", () => {
    camera.aspect = container.clientWidth / container.clientHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(container.clientWidth, container.clientHeight);
  });
}

/* ================================
   Menu Mobile
=================================*/
function initMobileMenu(buttonSelector, navSelector) {
  const mobileMenuBtn = document.querySelector(buttonSelector);
  const nav = document.querySelector(navSelector);
  if (!mobileMenuBtn || !nav) return;

  mobileMenuBtn.addEventListener("click", () => {
    nav.classList.toggle("active");
  });

  document.addEventListener("click", (e) => {
    if (
      !nav.contains(e.target) &&
      !mobileMenuBtn.contains(e.target) &&
      window.innerWidth <= 768
    ) {
      nav.classList.remove("active");
    }
  });
}

/* ================================
   Hero Slider
=================================*/
function initHeroSlider(slideSelector, dotSelector, interval = 5000) {
  const slides = document.querySelectorAll(slideSelector);
  const dots = document.querySelectorAll(dotSelector);
  if (!slides.length || !dots.length) return;

  let slideIndex = 0;

  function showSlide(n) {
    slides.forEach((slide) => slide.classList.remove("active"));
    dots.forEach((dot) => dot.classList.remove("active"));

    slideIndex = (n + slides.length) % slides.length;
    slides[slideIndex].classList.add("active");
    dots[slideIndex].classList.add("active");
  }

  setInterval(() => showSlide(slideIndex + 1), interval);

  dots.forEach((dot, index) =>
    dot.addEventListener("click", () => showSlide(index))
  );
}



/* ================================
   Onglets Produits
=================================*/
function initProductTabs(tabSelector, groupSelector) {
  const tabBtns = document.querySelectorAll(tabSelector);
  const productGroups = document.querySelectorAll(groupSelector);
  if (!tabBtns.length || !productGroups.length) return;

  tabBtns.forEach((btn) => {
    btn.addEventListener("click", () => {
      tabBtns.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      productGroups.forEach((g) => g.classList.remove("active"));
      const tabId = btn.getAttribute("data-tab");
      document.getElementById(`tab-${tabId}`).classList.add("active");
    });
  });
}



/* ================================
   Effet scroll Header
=================================*/
function initHeaderScroll(headerSelector) {
  const header = document.querySelector(headerSelector);
  if (!header) return;

  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) {
      header.style.padding = "10px 0";
      header.style.boxShadow = "0 2px 10px rgba(0, 0, 0, 0.1)";
    } else {
      header.style.padding = "10px 0";
      header.style.boxShadow = "0 2px 15px rgba(0, 0, 0, 0.1)";
    }
  });
}

/* ================================
   Initialisation Globale
=================================*/
window.addEventListener("DOMContentLoaded", () => {
  initGlobe3D("globe-canvas-container");
  initMobileMenu(".mobile-menu-btn", "nav");
  initHeroSlider(".slide", ".slider-dot");
  initTestimonials(".testimonial", ".testimonial-dot");
  initProductTabs(".tab-btn", ".product-group");
  initNewsletter(".newsletter-form");
  initHeaderScroll("header");
  initConseilsDecouvertes();
});






/* ================================
   section engagement 
=================================*/
fetch('../api_globoos/index_api.php?tuveuxquoi=engagement')
  .then(res => res.json()) // ✅ avec les parenthèses
  .then(data => {          // ✅ fonction fléchée correcte
    let eng = "";
    data.forEach(ligne => {
      eng += `
        <div class="commitment-card">
          <div class="commitment-img">
            <img src="img/${ligne.image}" alt="${ligne.titre}" />
          </div>
          <div class="commitment-content">
            <h3>${ligne.titre}</h3>
            <p>${ligne.description}</p>
          </div>
        </div>`;
    });
    document.querySelector('#engagement').innerHTML = eng;
  })
  .catch(err => console.error("Erreur fetch engagement :", err)); // ✅ bien placé





/* ================================
   Section Avis - Slide Témoignages
=================================*/
let conteneurAvis = document.querySelector('#conteneur_avis');

fetch('../api_globoos/index_api.php?tuveuxquoi=avis')
  .then(r => r.json())
  .then(data => {
    let texte_avis = "";
    let navDots = "";

    // Création des témoignages et des points de navigation
    data.forEach((ligne, index) => {
      texte_avis += `
        <div class="testimonial ${index === 0 ? "active" : ""}">
          <p class="testimonial-text">${ligne.avis}</p>
          <p class="testimonial-author">${ligne.auteur}</p>
        </div>
      `;

      navDots += `
        <div class="testimonial-dot ${index === 0 ? "active" : ""}" data-testimonial="${index}"></div>
      `;
    });

    // Injecte dans le conteneur
    conteneurAvis.innerHTML = texte_avis + `<div id="nav_avis" class="testimonial-nav">${navDots}</div>`;





    // ================================
    // Initialisation du slide
    // ================================
    function initTestimonials(testimonialSelector, dotSelector, interval = 7000) {
      const testimonials = document.querySelectorAll(testimonialSelector);
      const testimonialDots = document.querySelectorAll(dotSelector);
      if (!testimonials.length || !testimonialDots.length) return;

      let testimonialIndex = 0;

      function showTestimonial(n) {
        testimonials.forEach(t => t.classList.remove("active"));
        testimonialDots.forEach(dot => dot.classList.remove("active"));

        testimonialIndex = (n + testimonials.length) % testimonials.length;
        testimonials[testimonialIndex].classList.add("active");
        testimonialDots[testimonialIndex].classList.add("active");
      }

      // Changement automatique
      setInterval(() => showTestimonial(testimonialIndex + 1), interval);

      // Changement au clic sur les dots
      testimonialDots.forEach((dot, index) =>
        dot.addEventListener("click", () => showTestimonial(index))
      );
    }

    initTestimonials('.testimonial', '.testimonial-dot', 7000);
  })
  .catch(error => console.error("Erreur fetch avis :", error));










  // ================================
    // page article
    // ================================
let arti = document.querySelector('#arti');
let themeSelect = document.getElementById('themeSelect');

fetch('../api_globoos/index_api.php?tuveuxquoi=article')
  .then(r => r.json())
  .then(data => {
    let art = "";

    // Pour récupérer toutes les thématiques uniques
    let allThemes = new Set();

    data.forEach(ligne => {
      // Collecter toutes les thématiques
      ligne.thematique.split(" ").forEach(tag => allThemes.add(tag.toLowerCase()));

      // Générer dynamiquement les tags
      let tags = ligne.thematique.split(" ").map(tag => {
        return `<span class="ge-tag ge-tag-${tag.toLowerCase()}">${tag.charAt(0).toUpperCase() + tag.slice(1)}</span>`;
      }).join("");

      // Traduire la date en français
      let dateObj = new Date(ligne.date);
      let options = { year: 'numeric', month: 'long', day: 'numeric' };
      let dateFr = dateObj.toLocaleDateString('fr-FR', options);

      // Créer le bouton avec href et texte
      let href = ligne.ctaHref;
      let texteLien = ligne.ctaTexte;
      let link = `<a href="${href}" class="ge-cta-button">${texteLien}</a>`;

      art += `
      <article
        class="ge-article-card"
        data-themes="${ligne.thematique}"
        data-date="${ligne.date}"
        data-category="${ligne.categorie}">
        
        <div class="ge-article-tags">
          ${tags}
        </div>

        <div class="ge-article-image">
          <img src="img/${ligne.image}" alt="${ligne.titre}" />
          <div class="ge-article-date">${dateFr}</div>
        </div>

        <div class="ge-article-content">
          <h3 class="ge-article-title">${ligne.titre}</h3>
          <p class="ge-article-excerpt">${ligne.contenu_long}</p>
          <div class="ge-expert-note">${ligne.extrait}</div>
        </div>

        <div class="ge-cta-container">
          ${link}
        </div>
      </article>`;
    });

    arti.innerHTML = art;

    // Ajouter l'option "Toutes les thématiques"
    let firstOption = document.createElement("option");
    firstOption.value = "";
    firstOption.textContent = "Toutes les thématiques";
    themeSelect.appendChild(firstOption);

    // Ajouter dynamiquement les options thématiques
    allThemes.forEach(theme => {
      if (!Array.from(themeSelect.options).some(option => option.value === theme)) {
        let option = document.createElement("option");
        option.value = theme;
        option.textContent = theme.charAt(0).toUpperCase() + theme.slice(1);
        themeSelect.appendChild(option);
      }
    });

    // --- Fonction de filtrage ---
    function filterArticles() {
      const searchTerm = document.getElementById("searchInput").value.toLowerCase();
      const theme = themeSelect.value;
      const date = document.getElementById("dateSelect").value;
      const activeBtn = document.querySelector(".ge-nav-btn.active");
      const activeCategory = activeBtn ? activeBtn.getAttribute("data-category") : "all";

      const articles = document.querySelectorAll("#arti .ge-article-card");
      const noResultsMessage = document.getElementById("allNoResults");

      let visibleCount = 0;

      articles.forEach((article) => {
        const articleThemes = article.getAttribute("data-themes").split(" ");
        const articleDate = article.getAttribute("data-date");
        const articleCategory = article.getAttribute("data-category");
        const articleTitle = article.querySelector(".ge-article-title").textContent.toLowerCase();
        const articleExcerpt = article.querySelector(".ge-article-excerpt").textContent.toLowerCase();
        const expertNote = article.querySelector(".ge-expert-note")?.textContent.toLowerCase() || "";

        const matchesSearch =
          searchTerm === "" ||
          articleTitle.includes(searchTerm) ||
          articleExcerpt.includes(searchTerm) ||
          expertNote.includes(searchTerm);

        const matchesTheme = theme === "" || articleThemes.includes(theme);
        const matchesDate = date === "" || articleDate.startsWith(date);
        const matchesCategory = activeCategory === "all" || articleCategory === activeCategory;

        if (matchesSearch && matchesTheme && matchesDate && matchesCategory) {
          article.style.display = "flex";
          visibleCount++;
        } else {
          article.style.display = "none";
        }
      });

      noResultsMessage.style.display = visibleCount === 0 ? "block" : "none";
    }

    // Écouteurs pour le filtrage
    document.getElementById("searchButton").addEventListener("click", filterArticles);
    document.getElementById("searchInput").addEventListener("keyup", event => {
      if (event.key === "Enter") filterArticles();
    });
    themeSelect.addEventListener("change", filterArticles);
    document.getElementById("dateSelect").addEventListener("change", filterArticles);
    document.querySelectorAll(".ge-nav-btn").forEach(btn => {
      btn.addEventListener("click", function() {
        document.querySelectorAll(".ge-nav-btn").forEach(b => b.classList.remove("active"));
        this.classList.add("active");
        filterArticles();
      });
    });

    // Appliquer filtrage depuis l'URL si présent
    const urlParams = new URLSearchParams(window.location.search);
    const searchParam = urlParams.get("search");
    const themeParam = urlParams.get("theme");
    const dateParam = urlParams.get("date");
    const categoryParam = urlParams.get("category");

    if (searchParam) document.getElementById("searchInput").value = searchParam;
    if (themeParam) themeSelect.value = themeParam;
    if (dateParam) document.getElementById("dateSelect").value = dateParam;
    if (categoryParam) {
      const categoryBtn = document.querySelector(`.ge-nav-btn[data-category="${categoryParam}"]`);
      if (categoryBtn) {
        document.querySelectorAll(".ge-nav-btn").forEach(b => b.classList.remove("active"));
        categoryBtn.classList.add("active");
      }
    }

    filterArticles(); // Appliquer le filtre au chargement
  })
  .catch(error => console.error("Erreur fetch articles :", error));



 




// artisans

let artisans = document.querySelector('#artisans');

fetch('../api_globoos/index_api.php?tuveuxquoi=artisans')
  .then(r => r.json())
  .then(data => {
    let art = "";
    
data.forEach(ligne=>{

  art+=` <div class="artisan-card">
            <img
              src="img/${ligne.image}"
              alt="${ligne.nom}"
              class="artisan-img" />
            <div class="artisan-info">
              <h4><i class="fas fa-user-cog"></i>${ligne.nom}</h4>
              <p class="artisan-location">
                <i class="fas fa-map-marker-alt"></i> ${ligne.localisation}
              </p>
              <p>
                ${ligne.description}
              </p>
              <div style="margin-top: 15px; display: flex; justify-content: center; align-items: center; gap: 10px;">
                <span class="eco-badge">${ligne.annee_creation}</span>
                <span
                  class="eco-badge"
                  style="background-color: var(--violet)">${ligne.label}</span>
              </div>
            </div>
          </div>`;
        
})
 artisans.innerHTML=art
  })
  .catch(error => console.error("Erreur fetch artisans :", error));





/* ================================
   envoie d'info dans la base de données. 
=================================*/



// Quand on clique sur le bouton "Commander maintenant"
document.querySelector("#globe3d-order-button").addEventListener("click", (e) => {
  e.preventDefault(); // évite un refresh ou un comportement par défaut

  // Récupère toutes les infos
  const data = {
    action:"commande",
    totalPrice: document.querySelector("#globe3d-total-price").textContent,
    optionsPrice: document.querySelector("#globe3d-options-price").textContent,

    finish: document.querySelector(".globe3d-style-option[data-finish].globe3d-active")?.dataset.finish || "",
    color_continent: document.querySelector("#globe3d-land-color").value,
    color_ocean: document.querySelector("#globe3d-ocean-color").value,
    color_frontiere: document.querySelector("#globe3d-border-color").value,

    base: document.querySelector(".globe3d-style-option[data-base].globe3d-active")?.dataset.base || "",
    base_color: document.querySelector("#globe3d-base-color").value,

    message: document.querySelector("#globe3d-base-text").value,
    text_color: document.querySelector("#globe3d-text-color").value,
    text_style: document.querySelector(".globe3d-text-option.globe3d-active")?.dataset.font || "",
    text_size: document.querySelector("#globe3d-text-size").value,

    glossiness: document.querySelector("#globe3d-glossiness").value,
    depth_effect: document.querySelector("#globe3d-depth-effect").value,
    rotation: document.querySelector("#globe3d-rotation-toggle").classList.contains("globe3d-active"),
    lighting: document.querySelector("#globe3d-lighting-toggle").classList.contains("globe3d-active"),

    marker: document.querySelector(".globe3d-style-option[data-marker].globe3d-active")?.dataset.marker || "",
    marker_color: document.querySelector("#globe3d-marker-color").value,
    marker_count: document.querySelector("#globe3d-marker-count").textContent
  };
console.log(data);
  // Envoi des données au serveur
  fetch("../api_globoos/index_api.php", {
    method: "POST",
    headers: {
      "content-type": "application/json"
    },
    body: JSON.stringify(data)
  })
    .then(r => r.json())
    .then(res => {
      if (res.ok) {
        alert("✅ " + res.msg);
      } else {
        alert("❌ " + res.msg);
      }
    })
    .catch(err => {
      console.error("Erreur API:", err);
      alert("⚠️ Erreur de connexion au serveur");
    });
});













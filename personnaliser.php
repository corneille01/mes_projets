<?php session_start();
include("inc/menu.php");

?>


<section style="padding-bottom: 20px; background: rgba(15, 23, 42, 0.95);;">
  <div class="globe3d-container">
    <div class="globe3d-sidebar">
      <div class="globe3d-logo">
        <h1>Globe Terrestre 3D</h1>
        <p>Configurateur Premium</p>
      </div>

      <div class="globe3d-price-display" id="globe3d-price-display">
        <div id="globe3d-total-price">189€</div>
        <div class="globe3d-price-breakdown">
          Prix de base: 149€ + Options: <span id="globe3d-options-price">40€</span>
        </div>
      </div>

      <div class="globe3d-section">
        <div class="globe3d-section-title">
          🌎 Style du Globe
          <div class="globe3d-progress-bar">
            <div
              class="globe3d-progress-fill"
              id="globe3d-customization-progress"
              style="width: 0%"></div>
          </div>
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Finition du globe</label>
          <div class="globe3d-style-grid">
            <div
              class="globe3d-style-option globe3d-active"
              data-finish="standard"
              data-price="0">
              Standard
              <span class="globe3d-price">Gratuit</span>
            </div>
            <div class="globe3d-style-option" data-finish="premium" data-price="25">
              Premium
              <span class="globe3d-price">+25€</span>
            </div>
            <div class="globe3d-style-option" data-finish="luxury" data-price="45">
              Luxe
              <span class="globe3d-price">+45€</span>
            </div>
            <div class="globe3d-style-option" data-finish="diamond" data-price="75">
              Diamant
              <span class="globe3d-price">+75€</span>
            </div>
          </div>
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Couleur des continents</label>
          <input
            type="color"
            class="globe3d-color-picker"
            id="globe3d-land-color"
            value="#4CAF50"
            data-price="15" />
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Couleur des océans</label>
          <input
            type="color"
            class="globe3d-color-picker"
            id="globe3d-ocean-color"
            value="#2196F3"
            data-price="10" />
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Couleur des frontières</label>
          <input
            type="color"
            class="globe3d-color-picker"
            id="globe3d-border-color"
            value="#CCCCCC"
            data-price="5" />
        </div>
      </div>

      <div class="globe3d-section">
        <div class="globe3d-section-title">🔶 Style du Socle</div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Type de socle</label>
          <div class="globe3d-style-grid">
            <div
              class="globe3d-style-option globe3d-active"
              data-base="classic"
              data-price="0">
              Classique
              <span class="globe3d-price">Inclus</span>
            </div>
            <div class="globe3d-style-option" data-base="modern" data-price="25">
              Moderne
              <span class="globe3d-price">+25€</span>
            </div>
            <div class="globe3d-style-option" data-base="wood" data-price="35">
              Bois noble
              <span class="globe3d-price">+35€</span>
            </div>
            <div class="globe3d-style-option" data-base="metal" data-price="40">
              Métal chromé
              <span class="globe3d-price">+40€</span>
            </div>
            <div class="globe3d-style-option" data-base="crystal" data-price="75">
              Cristal
              <span class="globe3d-price">+75€</span>
            </div>
            <div class="globe3d-style-option" data-base="futuristic" data-price="60">
              Futuriste
              <span class="globe3d-price">+60€</span>
            </div>
          </div>
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Couleur du socle</label>
          <input
            type="color"
            class="globe3d-color-picker"
            id="globe3d-base-color"
            value="#8B4513" />
        </div>
      </div>

      <div class="globe3d-section">
        <div class="globe3d-section-title">✉️ Message sur le Socle</div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Votre message personnalisé</label>
          <input
            type="text"
            class="globe3d-input-field globe3d-text-input-field"
            id="globe3d-base-text"
            placeholder="Ex: Pour l'amour du monde"
            maxlength="30" />
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Couleur du texte</label>
          <input
            type="color"
            class="globe3d-color-picker"
            id="globe3d-text-color"
            value="#FFFFFF" />
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Style du texte</label>
          <div class="globe3d-text-options">
            <div class="globe3d-text-option globe3d-active" data-font="normal">Normal</div>
            <div class="globe3d-text-option" data-font="bold">Gras</div>
            <div class="globe3d-text-option" data-font="italic">Italique</div>
          </div>
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Taille du texte</label>
          <input
            type="range"
            class="globe3d-slider"
            id="globe3d-text-size"
            min="0.2"
            max="0.8"
            step="0.05"
            value="0.5" />
        </div>
      </div>

      <div class="globe3d-section">
        <div class="globe3d-section-title">✨ Effets Spéciaux</div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Brillance du globe</label>
          <input
            type="range"
            class="globe3d-slider"
            id="globe3d-glossiness"
            min="0"
            max="100"
            value="50" />
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Effet de profondeur</label>
          <input
            type="range"
            class="globe3d-slider"
            id="globe3d-depth-effect"
            min="0"
            max="100"
            value="30" />
        </div>
        <div class="globe3d-control-group">
          <div
            style="
                display: flex;
                align-items: center;
                justify-content: space-between;
              ">
            <span style="font-size: 14px">Rotation automatique</span>
            <div class="globe3d-toggle-switch globe3d-active" id="globe3d-rotation-toggle"></div>
          </div>
        </div>
        <div class="globe3d-control-group">
          <div
            style="
                display: flex;
                align-items: center;
                justify-content: space-between;
              ">
            <span style="font-size: 14px">Éclairage dynamique</span>
            <div class="globe3d-toggle-switch globe3d-active" id="globe3d-lighting-toggle"></div>
          </div>
        </div>
      </div>

      <div class="globe3d-section">
        <div class="globe3d-section-title">📍 Marqueurs Personnalisés</div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Type de marqueur</label>
          <div class="globe3d-style-grid">
            <div class="globe3d-style-option globe3d-active" data-marker="pin" data-price="5">
              📌 Épingle
              <span class="globe3d-price">+5€</span>
            </div>
            <div class="globe3d-style-option" data-marker="star" data-price="7">
              ⭐ Étoile
              <span class="globe3d-price">+7€</span>
            </div>
            <div class="globe3d-style-option" data-marker="heart" data-price="8">
              ❤️ Cœur
              <span class="globe3d-price">+8€</span>
            </div>
            <div class="globe3d-style-option" data-marker="diamond" data-price="12">
              💎 Diamant
              <span class="globe3d-price">+12€</span>
            </div>
          </div>
        </div>
        <div class="globe3d-control-group">
          <label class="globe3d-control-label">Couleur des marqueurs</label>
          <input
            type="color"
            class="globe3d-color-picker"
            id="globe3d-marker-color"
            value="#FF0000" />
        </div>
        <div class="globe3d-control-group">
          <button class="globe3d-button" id="globe3d-add-marker">Placer un marqueur</button>
          <p style="font-size: 10px; color: #888; margin-top: 5px">
            Marqueurs placés: <span id="globe3d-marker-count">0</span>/10
          </p>
        </div>
      </div>

      <button class="globe3d-button globe3d-command-button" id="globe3d-order-button">
        🛒 COMMANDER MAINTENANT - <span id="globe3d-final-price">189€</span>
      </button>

      <p
        style="
            font-size: 10px;
            color: #888;
            margin-top: 8px;
            text-align: center;
          ">
        ✅ Livraison gratuite • ✅ Garantie 2 ans • ✅ Retour 30 jours
      </p>
      <div
        style="
            margin-top: 15px;
            font-size: 11px;
            color: #666;
            text-align: center;
          ">
        💳 Paiement sécurisé • 📦 Expédition 48h • 🇫🇷 Fabriqué en France
      </div>
    </div>

    <div class="globe3d-main-view">
      <div id="globe3d-canvas-container">
        <div class="globe3d-loading" id="globe3d-loading">
          <div class="globe3d-loading-spinner"></div>
          <p>Chargement de votre globe...</p>
        </div>
      </div>

      <div class="globe3d-floating-panels">
        <div class="globe3d-floating-panel">
          <h3 style="margin-bottom: 8px; font-size: 13px">Contrôles 3D</h3>
          <p style="font-size: 11px; color: #ccc">
            🖱️ Faire glisser : Rotation
          </p>
          <p style="font-size: 11px; color: #ccc">🔍 Molette : Zoom</p>
          <p style="font-size: 11px; color: #ccc">
            👆 Clic : Placer marqueur
          </p>
        </div>
      </div>
    </div>
  </div>

  <div class="globe3d-notification" id="globe3d-notification"></div>
</section>
<script>
  // === VARIABLES GLOBALES ===
  let scene, camera, renderer, globe, globeMesh, base, controls;
  let markers = [];
  let isAddingMarker = false;
  let raycaster = new THREE.Raycaster();
  let mouse = new THREE.Vector2();
  let earthTexture, bumpMap, specularMap;
  let landColor = 0x4caf50,
    oceanColor = 0x2196f3,
    borderColor = 0xcccccc;
  let baseColor = 0x8b4513;
  let markerColor = 0xff0000;
  let markerType = "pin";
  let baseText = null;
  let font = null;

  // Système de prix
  let pricing = {
    base: 149,
    finish: 0,
    landColor: 0,
    oceanColor: 0,
    borderColor: 0,
    markers: 0,
    baseType: 0,
    markerPrice: 5,
    textEngraving: 20,
  };

  // Finitions avec propriétés visuelles
  const finishes = {
    standard: {
      roughness: 0.8,
      metalness: 0.2,
      price: 0
    },
    premium: {
      roughness: 0.6,
      metalness: 0.4,
      price: 25
    },
    luxury: {
      roughness: 0.4,
      metalness: 0.6,
      price: 45
    },
    diamond: {
      roughness: 0.2,
      metalness: 0.8,
      price: 75
    },
  };

  // === INITIALISATION ===
  function init() {
    const container = document.getElementById("globe3d-canvas-container");

    // Scène
    scene = new THREE.Scene();
    scene.background = new THREE.Color(0x0f172a);

    // Caméra
    camera = new THREE.PerspectiveCamera(
      60,
      container.clientWidth / container.clientHeight,
      0.1,
      1000
    );
    camera.position.z = 5;

    // Renderer
    renderer = new THREE.WebGLRenderer({
      antialias: true,
      alpha: true
    });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(window.devicePixelRatio);
    renderer.shadowMap.enabled = true;
    container.appendChild(renderer.domElement);

    // Contrôles
    controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.minDistance = 3;
    controls.maxDistance = 10;

    // Lumière ambiante
    const ambientLight = new THREE.AmbientLight(0x404040, 1);
    scene.add(ambientLight);

    // Lumière directionnelle
    const directionalLight = new THREE.DirectionalLight(0xffffff, 1);
    directionalLight.position.set(1, 1, 1);
    directionalLight.castShadow = true;
    scene.add(directionalLight);

    // Lumière supplémentaire
    const hemisphereLight = new THREE.HemisphereLight(
      0xffffff,
      0x444444,
      0.5
    );
    hemisphereLight.position.set(0, 1, 0);
    scene.add(hemisphereLight);

    // Chargement des textures
    const textureLoader = new THREE.TextureLoader();
    earthTexture = textureLoader.load(
      "https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_atmos_2048.jpg"
    );
    bumpMap = textureLoader.load(
      "https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_normal_2048.jpg"
    );
    specularMap = textureLoader.load(
      "https://raw.githubusercontent.com/mrdoob/three.js/master/examples/textures/planets/earth_specular_2048.jpg"
    );

    // Chargement de la police
    const fontLoader = new THREE.FontLoader();
    fontLoader.load(
      "https://cdn.jsdelivr.net/npm/three@0.128.0/examples/fonts/helvetiker_bold.typeface.json",
      function(loadedFont) {
        font = loadedFont;
        // Création du globe
        createGlobe();
        createBase();
        createBaseText();

        // Masquer l'écran de chargement
        document.getElementById("globe3d-loading").style.display = "none";

        // Notification de bienvenue
        showNotification(
          "🌎 Votre globe terrestre est prêt ! Personnalisez-le à votre goût.",
          "success"
        );
      }
    );

    // Gestion des événements
    setupEvents();

    // Animation
    animate();
  }

  // === CRÉATION DU GLOBE ===
  function createGlobe() {
    const geometry = new THREE.SphereGeometry(1.5, 64, 64);

    // Création d'un matériau avec les textures
    const material = new THREE.MeshPhongMaterial({
      map: earthTexture,
      bumpMap: bumpMap,
      bumpScale: 0.05,
      specularMap: specularMap,
      specular: new THREE.Color(0x333333),
      shininess: 10,
    });

    globeMesh = new THREE.Mesh(geometry, material);
    scene.add(globeMesh);

    // Groupe pour le globe (pour la rotation)
    globe = new THREE.Group();
    globe.add(globeMesh);
    scene.add(globe);
  }

  // === CRÉATION DU SOCLE ===
  function createBase() {
    const baseGeometry = new THREE.CylinderGeometry(1.6, 1.8, 0.3, 32);
    const baseMaterial = new THREE.MeshStandardMaterial({
      color: baseColor,
      roughness: 0.7,
      metalness: 0.3,
    });

    base = new THREE.Mesh(baseGeometry, baseMaterial);
    base.position.y = -1.8;
    base.castShadow = true;
    base.receiveShadow = true;
    scene.add(base);
  }

  // === CRÉATION DU TEXTE SUR LE SOCLE ===
  function createBaseText() {
    if (baseText) {
      scene.remove(baseText);
    }

    const text = document.getElementById("globe3d-base-text").value;
    if (!text || !font) return;

    const textSize = parseFloat(document.getElementById("globe3d-text-size").value);
    const textColor = document.getElementById("globe3d-text-color").value;

    const textGeometry = new THREE.TextGeometry(text, {
      font: font,
      size: textSize,
      height: 0.05,
      curveSegments: 12,
      bevelEnabled: true,
      bevelThickness: 0.01,
      bevelSize: 0.01,
      bevelOffset: 0,
      bevelSegments: 5,
    });

    // Centrer la géométrie du texte
    textGeometry.computeBoundingBox();
    const centerOffset = -0.5 *
      (textGeometry.boundingBox.max.x - textGeometry.boundingBox.min.x);

    const textMaterial = new THREE.MeshPhongMaterial({
      color: textColor,
      specular: 0xffffff,
      shininess: 100,
    });

    baseText = new THREE.Mesh(textGeometry, textMaterial);
    baseText.position.set(centerOffset, -1.65, 0.9);
    baseText.rotation.x = Math.PI / 2;
    baseText.castShadow = true;

    scene.add(baseText);
  }

  // === MISE À JOUR DES COULEURS ===
  function updateGlobeColors() {
    if (globeMesh && globeMesh.material) {
      // Créer une copie de la texture originale pour la manipuler
      const canvas = document.createElement("canvas");
      const ctx = canvas.getContext("2d");
      canvas.width = earthTexture.image.width;
      canvas.height = earthTexture.image.height;

      // Dessiner la texture originale
      ctx.drawImage(earthTexture.image, 0, 0);

      // Obtenir les données de l'image
      const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
      const data = imageData.data;

      // Convertir les couleurs RVB en HSL pour manipulation
      for (let i = 0; i < data.length; i += 4) {
        const r = data[i] / 255;
        const g = data[i + 1] / 255;
        const b = data[i + 2] / 255;

        // Identifier les zones terrestres (plus vertes/brunes) and les océans (plus bleus)
        const isOcean = b > r && b > g;
        const isLand = !isOcean;

        if (isLand) {
          // Teinter les terres avec la couleur choisie
          const landHex = new THREE.Color(landColor);
          data[i] = Math.min(255, landHex.r * 255 * r);
          data[i + 1] = Math.min(255, landHex.g * 255 * g);
          data[i + 2] = Math.min(255, landHex.b * 255 * b);
        } else if (isOcean) {
          // Teinter les océans avec la couleur choisie
          const oceanHex = new THREE.Color(oceanColor);
          data[i] = Math.min(255, oceanHex.r * 255 * r);
          data[i + 1] = Math.min(255, oceanHex.g * 255 * g);
          data[i + 2] = Math.min(255, oceanHex.b * 255 * b);
        }
      }

      // Mettre à jour la texture
      ctx.putImageData(imageData, 0, 0);
      globeMesh.material.map = new THREE.CanvasTexture(canvas);
      globeMesh.material.needsUpdate = true;
    }
  }

  // === MISE À JOUR DU SOCLE ===
  function updateBase(type) {
    if (base) {
      scene.remove(base);
    }

    let baseGeometry;

    switch (type) {
      case "classic":
        baseGeometry = new THREE.CylinderGeometry(1.6, 1.8, 0.3, 32);
        break;
      case "modern":
        baseGeometry = new THREE.ConeGeometry(1.6, 0.4, 32);
        break;
      case "wood":
        baseGeometry = new THREE.CylinderGeometry(1.5, 1.7, 0.4, 32);
        break;
      case "metal":
        baseGeometry = new THREE.CylinderGeometry(1.4, 1.6, 0.3, 32);
        break;
      case "crystal":
        baseGeometry = new THREE.OctahedronGeometry(1.4, 0);
        break;
      case "futuristic":
        baseGeometry = new THREE.TorusGeometry(1.5, 0.1, 16, 100);
        break;
      default:
        baseGeometry = new THREE.CylinderGeometry(1.6, 1.8, 0.3, 32);
    }

    const baseMaterial = new THREE.MeshStandardMaterial({
      color: baseColor,
      roughness: 0.7,
      metalness: 0.3,
    });

    base = new THREE.Mesh(baseGeometry, baseMaterial);
    base.position.y = type === "futuristic" ? -1.5 : -1.8;
    base.castShadow = true;
    base.receiveShadow = true;
    scene.add(base);

    // Recréer le texte sur le nouveau socle
    createBaseText();
  }

  // === PLACER UN MARQUEUR ===
  function placeMarker(position) {
    if (markers.length >= 10) {
      showNotification(
        "Vous avez atteint le nombre maximum de marqueurs (10).",
        "error"
      );
      isAddingMarker = false;
      return;
    }

    let markerGeometry;

    switch (markerType) {
      case "pin":
        markerGeometry = new THREE.ConeGeometry(0.05, 0.2, 8);
        break;
      case "star":
        // Géométrie d'étoile simplifiée
        markerGeometry = new THREE.SphereGeometry(0.07, 8, 6);
        break;
      case "heart":
        // Géométrie de cœur simplifiée
        markerGeometry = new THREE.SphereGeometry(0.07, 8, 6);
        break;
      case "diamond":
        markerGeometry = new THREE.OctahedronGeometry(0.07, 0);
        break;
      default:
        markerGeometry = new THREE.SphereGeometry(0.05, 16, 16);
    }

    const markerMaterial = new THREE.MeshBasicMaterial({
      color: markerColor,
    });

    const markerMesh = new THREE.Mesh(markerGeometry, markerMaterial);

    // Ajuster la position et l'orientation
    markerMesh.position.copy(position).normalize().multiplyScalar(1.52);

    // Orienter le marqueur vers l'extérieur
    markerMesh.lookAt(0, 0, 0);

    scene.add(markerMesh);

    markers.push(markerMesh);
    document.getElementById("globe3d-marker-count").textContent = markers.length;

    pricing.markers = markers.length * pricing.markerPrice;
    updatePricing();

    showNotification(
      `Marqueur ${markers.length} placé avec succès!`,
      "success"
    );
  }

  // === MISE À JOUR DU PRIX ===
  function updatePricing() {
    let optionsPrice = 0;

    // Finition
    const activeFinish = document.querySelector(
      ".globe3d-style-option[data-finish].globe3d-active"
    );
    pricing.finish = activeFinish ?
      parseFloat(activeFinish.dataset.price) :
      0;
    optionsPrice += pricing.finish;

    // Couleurs
    pricing.landColor = 15;
    pricing.oceanColor = 10;
    pricing.borderColor = 5;
    optionsPrice +=
      pricing.landColor + pricing.oceanColor + pricing.borderColor;

    // Marqueurs
    optionsPrice += pricing.markers;

    // Type de socle
    const activeBase = document.querySelector(
      ".globe3d-style-option[data-base].globe3d-active"
    );
    pricing.baseType = activeBase ?
      parseFloat(activeBase.dataset.price) :
      0;
    optionsPrice += pricing.baseType;

    // Gravure de texte
    const text = document.getElementById("globe3d-base-text").value;
    pricing.textEngraving = text.trim() !== "" ? 20 : 0;
    optionsPrice += pricing.textEngraving;

    const totalPrice = pricing.base + optionsPrice;

    document.getElementById("globe3d-total-price").textContent = `${totalPrice}€`;
    document.getElementById(
      "globe3d-options-price"
    ).textContent = `${optionsPrice}€`;
    document.getElementById("globe3d-final-price").textContent = `${totalPrice}€`;

    const progress = (optionsPrice / 250) * 100;
    document.getElementById(
      "globe3d-customization-progress"
    ).style.width = `${Math.min(progress, 100)}%`;
  }

  // === GESTION DES ÉVÉNEMENTS ===
  function setupEvents() {
    // Options de finition
    document
      .querySelectorAll(".globe3d-style-option[data-finish]")
      .forEach((option) => {
        option.addEventListener("click", function() {
          document
            .querySelectorAll(".globe3d-style-option[data-finish]")
            .forEach((opt) => opt.classList.remove("globe3d-active"));
          this.classList.add("globe3d-active");

          const finishType = this.dataset.finish;
          if (globeMesh && globeMesh.material) {
            globeMesh.material.roughness = finishes[finishType].roughness;
            globeMesh.material.metalness = finishes[finishType].metalness;
            globeMesh.material.needsUpdate = true;
          }

          updatePricing();
        });
      });

    // Options de socle
    document
      .querySelectorAll(".globe3d-style-option[data-base]")
      .forEach((option) => {
        option.addEventListener("click", function() {
          document
            .querySelectorAll(".globe3d-style-option[data-base]")
            .forEach((opt) => opt.classList.remove("globe3d-active"));
          this.classList.add("globe3d-active");

          updateBase(this.dataset.base);
          updatePricing();
        });
      });

    // Options de marqueurs
    document
      .querySelectorAll(".globe3d-style-option[data-marker]")
      .forEach((option) => {
        option.addEventListener("click", function() {
          document
            .querySelectorAll(".globe3d-style-option[data-marker]")
            .forEach((opt) => opt.classList.remove("globe3d-active"));
          this.classList.add("globe3d-active");

          markerType = this.dataset.marker;
          pricing.markerPrice = parseFloat(this.dataset.price);
          updatePricing();
        });
      });

    // Sélecteurs de couleur
    document
      .getElementById("globe3d-land-color")
      .addEventListener("input", function() {
        landColor = this.value;
        updateGlobeColors();
        updatePricing();
      });

    document
      .getElementById("globe3d-ocean-color")
      .addEventListener("input", function() {
        oceanColor = this.value;
        updateGlobeColors();
        updatePricing();
      });

    document
      .getElementById("globe3d-border-color")
      .addEventListener("input", function() {
        borderColor = this.value;
        updateGlobeColors();
        updatePricing();
      });

    document
      .getElementById("globe3d-base-color")
      .addEventListener("input", function() {
        baseColor = this.value;
        if (base && base.material) {
          base.material.color.set(baseColor);
        }
      });

    document
      .getElementById("globe3d-marker-color")
      .addEventListener("input", function() {
        markerColor = this.value;
        markers.forEach((marker) => {
          marker.material.color.set(markerColor);
        });
      });

    // Options de texte
    document
      .getElementById("globe3d-base-text")
      .addEventListener("input", function() {
        createBaseText();
        updatePricing();
      });

    document
      .getElementById("globe3d-text-color")
      .addEventListener("input", function() {
        createBaseText();
      });

    document
      .getElementById("globe3d-text-size")
      .addEventListener("input", function() {
        createBaseText();
      });

    document.querySelectorAll(".globe3d-text-option").forEach((option) => {
      option.addEventListener("click", function() {
        document
          .querySelectorAll(".globe3d-text-option")
          .forEach((opt) => opt.classList.remove("globe3d-active"));
        this.classList.add("globe3d-active");
        // Ici, nous pourrions appliquer le style de texte sélectionné
      });
    });

    // Bouton d'ajout de marqueur
    document
      .getElementById("globe3d-add-marker")
      .addEventListener("click", function() {
        isAddingMarker = true;
        showNotification(
          "Cliquez sur le globe pour placer un marqueur",
          "info"
        );
      });

    // Clic sur le globe pour placer un marqueur
    renderer.domElement.addEventListener("click", function(event) {
      if (!isAddingMarker) return;

      const rect = renderer.domElement.getBoundingClientRect();
      mouse.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
      mouse.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

      raycaster.setFromCamera(mouse, camera);
      const intersects = raycaster.intersectObject(globeMesh);

      if (intersects.length > 0) {
        placeMarker(intersects[0].point);
      }
    });

    // Redimensionnement de la fenêtre
    window.addEventListener("resize", function() {
      const container = document.getElementById("globe3d-canvas-container");
      camera.aspect = container.clientWidth / container.clientHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(container.clientWidth, container.clientHeight);
    });

    // Toggle de rotation automatique
    document
      .getElementById("globe3d-rotation-toggle")
      .addEventListener("click", function() {
        this.classList.toggle("globe3d-active");
      });

    // Toggle d'éclairage dynamique
    document
      .getElementById("globe3d-lighting-toggle")
      .addEventListener("click", function() {
        this.classList.toggle("globe3d-active");
      });

    // Command button
    document
      .getElementById("globe3d-order-button")
      .addEventListener("click", function() {
        showNotification(
          "🎉 Félicitations ! Votre commande a été passée avec succès.",
          "success"
        );
      });
  }

  // === NOTIFICATIONS ===
  function showNotification(message, type = "info") {
    const notification = document.getElementById("globe3d-notification");
    notification.textContent = message;

    if (type === "error") {
      notification.style.background =
        "linear-gradient(135deg, #ef4444, #dc2626)";
    } else if (type === "success") {
      notification.style.background =
        "linear-gradient(135deg, #10b981, #059669)";
    } else {
      notification.style.background =
        "linear-gradient(135deg, #3b82f6, #2563eb)";
    }

    notification.classList.add("globe3d-show");

    setTimeout(() => {
      notification.classList.remove("globe3d-show");
    }, 3000);
  }

  // === ANIMATION ===
  function animate() {
    requestAnimationFrame(animate);

    // Rotation automatique si activée
    if (
      document
      .getElementById("globe3d-rotation-toggle")
      .classList.contains("globe3d-active")
    ) {
      globe.rotation.y += 0.002;
    }

    controls.update();
    renderer.render(scene, camera);
  }

  // Initialisation
  window.addEventListener("load", init);
</script>
<script src="js/code.js"></script>
<?php include("inc/footer.php"); ?>
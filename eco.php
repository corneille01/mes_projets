<?php session_start();
include("inc/menu.php");

?>
<!-- Hero Section -->
<section class="hero">
  <img
    src="https://images.unsplash.com/photo-1543269865-cbf427effbad?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
    alt="Création écoresponsable dans un intérieur élégant" />
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Notre Éco-engagement</h1>

    <p>
      Des créations écoresponsables conçues avec passion pour préserver
      notre planète
    </p>

  </div>

</section>

<div class="container-eco">
  <!-- Engagement Section -->
  <div class="section-eco">
    <h2 style="font-size: 18px; margin-bottom: 30px; max-width: 100%; text-align:center; font-size: 30px;">L'écologie au cœur de nos proccessus de fabrication et de vente</h2>
    <p style="font-size: 18px; margin-bottom: 30px; max-width: 100%; text-align:justify">
      Nous créons bien plus que des objets : nous façonnons
      un avenir durable pour notre planète. Chaque création est une
      promesse, celle de préserver la beauté du monde tout en célébrant
      l’artisanat français. Grâce à des matériaux soigneusement
      sélectionnés, des procédés respectueux de l’environnement et une
      passion pour l’excellence, nous vous offrons des produits uniques qui
      allient esthétique, durabilité et responsabilité. Rejoignez-nous dans
      cette aventure écoresponsable et apportez une touche de planète
      durable à votre quotidien.
    </p>

    <div class="card">
      <h3>
        <i class="fas fa-pallet"></i> Choix des Matériaux Responsables
      </h3>
      <p>
        Chaque matériau que nous utilisons est choisi avec soin pour
        minimiser notre empreinte écologique tout en garantissant une
        qualité exceptionnelle. En optant pour les créations Globe EHOU,
        vous investissez dans des objets durables, respectueux de la nature
        et conçus pour embellir votre espace pendant des générations.
      </p>

      <div class="materials-grid">
        <div class="material-item">


          <div class="material-icon"><i class="fas fa-tree"></i></div>
          <h4>Bois Certifié FSC/PEFC</h4>
          <p>
            Nos produits sont fabriqués à partir de bois massif provenant de
            forêts gérées durablement, certifiées FSC et PEFC. En
            choisissant nos créations, vous contribuez à la préservation des
            écosystèmes forestiers tout en profitant d’un matériau noble et
            chaleureux.
          </p>
          <div class="eco-badge">Écologique</div>
        </div>
        <div class="material-item">

          <div class="material-icon"><i class="fas fa-ban"></i></div>
          <h4>Sans PVC</h4>
          <p>
            Nous bannissons les plastiques nocifs comme le PVC pour protéger
            votre santé et celle de la planète. Nos créations sont conçues
            avec des matériaux naturels, garantissant un produit sûr et
            respectueux de l’environnement, sans compromis sur l’esthétique.
          </p>
          <div class="eco-badge">Sans toxique</div>
        </div>
        <div class="material-item">
          <div class="material-icon"><i class="fas fa-fill-drip"></i></div>
          <h4>Peintures Écologiques</h4>
          <p>
            Nos peintures à base d’eau, sans composés organiques volatils
            (COV), offrent des couleurs vibrantes tout en préservant la
            qualité de l’air. Choisir nos globes, c’est opter pour des
            créations saines pour votre intérieur et respectueuses de
            l’environnement.
          </p>
          <div class="eco-badge">Sans toxique</div>
        </div>
        <div class="material-item">


          <div class="material-icon">
            <i class="fas fa-paint-brush"></i>
          </div>
          <h4>Vernis Naturels</h4>
          <p>
            Nos vernis à base d’huile de lin et de cire d’abeille protègent
            nos créations tout en respectant la nature. Ces finitions
            naturelles subliment le bois et assurent une durabilité
            exceptionnelle, pour des objets qui embellissent votre espace
            pendant des années.
          </p>
          <div class="eco-badge">Naturel</div>
        </div>
      </div>
      <a href="boutique.php" class="btn"
        style="margin-top: 30px; width:40%; display:block; margin-left:auto; margin-right:auto; text-align:center;"></i> Découvrez nos créations
        écoresponsables</a>
    </div>

    <div class="card">
      <h3>
        <i class="fas fa-hands-helping"></i> Partenaires Artisans Locaux
      </h3>
      <p>
        GLOBOOS collabore avec des artisans français dont le savoir-faire ancestral et l’engagement
        écologique donnent vie à nos créations. En choisissant nos produits,
        vous soutenez des communautés locales et des métiers traditionnels,
        tout en acquérant des objets uniques, chargés d’histoire et de sens.
      </p>

      <div id="artisans" class="artisans-grid">

      </div>
      <a href="boutique.php" class="btn"
        style="margin-top: 30px; width:40%; display:block; margin-left:auto; margin-right:auto; text-align:center;">
        <i class="fas fa-store"></i> Soutenez l’artisanat français
      </a>

    </div>

    <div class="card">
      <h3>
        <i class="fas fa-recycle"></i> Gestion des Déchets, Emballages et
        Transport
      </h3>
      <p>
        Notre engagement écologique ne s’arrête pas à la fabrication. Nous
        optimisons chaque étape du cycle de vie de nos produits pour réduire
        notre impact environnemental, des emballages aux livraisons. En
        choisissant nos globes, vous soutenez une démarche qui protège la
        planète tout en garantissant une expérience d’achat responsable et
        sans compromis.
      </p>

      <div class="infographic">
        <div class="info-item">

          <div class="info-icon"><i class="fas fa-box-open"></i></div>
          <div class="info-number">100%</div>
          <h4>Emballages Recyclés</h4>
          <p>
            Nos produits sont expédiés dans des cartons 100% recyclés avec
            des calages en amidon de maïs biodégradable. Protégez la planète
            tout en recevant votre commande dans un emballage aussi
            respectueux qu’élégant.
          </p>
        </div>

        <div class="info-item">

          <div class="info-icon"><i class="fas fa-truck"></i></div>
          <div class="info-number">-65%</div>
          <h4>Réduction CO2</h4>
          <p>
            Grâce à des transports optimisés et à l’utilisation de véhicules
            électriques pour les livraisons locales, nous avons réduit nos
            émissions de CO2 de 65%. Faites un choix écoresponsable sans
            sacrifier la rapidité de livraison.
          </p>
        </div>

        <div class="info-item">

          <div class="info-icon"><i class="fas fa-recycle"></i></div>
          <div class="info-number">92%</div>
          <h4>Déchets Recyclés</h4>
          <p>
            92% des déchets de nos ateliers sont recyclés grâce à un système
            de tri rigoureux. En achetant nos produits, vous soutenez une
            production propre et responsable.
          </p>
        </div>

        <div class="info-item">

          <div class="info-icon"><i class="fas fa-tint"></i></div>
          <div class="info-number">-80%</div>
          <h4>Eau Économisée</h4>
          <p>
            Nos systèmes de récupération des eaux de pluie permettent de
            réduire notre consommation d’eau de 80%. Chaque produit que vous
            achetez contribue à préserver cette ressource précieuse.
          </p>
        </div>
      </div>

      <div class="impact-chart">
        <h3
          style="
                margin-top: 40px;
                margin-bottom: 20px;
                color: var(--violet);
              ">
          Notre Réduction d'Impact Environnemental
        </h3>
        <div class="impact-bar">
          <div class="impact-label">Émissions CO2</div>
          <div class="impact-value">
            <div class="impact-fill" style="width: 65%">-65%</div>
          </div>
        </div>
        <div class="impact-bar">
          <div class="impact-label">Consommation d'eau</div>
          <div class="impact-value">
            <div class="impact-fill" style="width: 80%">-80%</div>
          </div>
        </div>
        <div class="impact-bar">
          <div class="impact-label">Déchets non recyclés</div>
          <div class="impact-value">
            <div class="impact-fill" style="width: 92%">-92%</div>
          </div>
        </div>
        <div class="impact-bar">
          <div class="impact-label">Énergie renouvelable</div>
          <div class="impact-value">
            <div class="impact-fill" style="width: 75%">75%</div>
          </div>
        </div>
      </div>
      <a href="boutique.php" class="btn"
        style="margin-top: 30px; width:40%; display:block; margin-left:auto; margin-right:auto; text-align:center;"><i class="fas fa-store"></i> Commandez un produit durable</a>
    </div>

    <div class="card">
      <h3><i class="fas fa-certificate"></i> Labels et Certifications</h3>
      <p>
        Nos créations ne sont pas seulement belles, elles sont aussi
        validées par des certifications internationales reconnues pour leur
        exigence. Ces labels garantissent que chaque produit que vous
        achetez respecte des normes écologiques et artisanales strictes,
        pour une tranquillité d’esprit et un impact positif sur la planète.
      </p>

      <div class="labels-container">
        <div class="label-card">

          <div class="label-icon" style="color: #199c68">
            <i class="fab fa-pagelines"></i>
          </div>
          <h4>FSC Certification</h4>
          <p>
            Le label FSC garantit que le bois utilisé pour nos produits
            provient de forêts gérées de manière durable, préservant la
            biodiversité et les droits des communautés locales.
          </p>
          <div class="eco-badge">Écologique</div>
        </div>

        <div class="label-card">

          <div class="label-icon" style="color: #008bcc">
            <i class="fas fa-tree"></i>
          </div>
          <h4>PEFC Certification</h4>
          <p>
            Avec PEFC, nous assurons une gestion forestière durable et
            éthique. Chaque produit contribue à protéger les forêts pour les
            générations futures.
          </p>
          <div class="eco-badge">Durable</div>
        </div>

        <div class="label-card">

          <div class="label-icon" style="color: #e6ac00">
            <i class="fas fa-medal"></i>
          </div>
          <h4>EPV Label</h4>
          <p>
            Le label Entreprise du Patrimoine Vivant récompense l’excellence
            de notre savoir-faire français. En choisissant nos produits,
            vous soutenez l’artisanat local d’exception.
          </p>
          <div class="eco-badge">Artisanal</div>
        </div>

        <div class="label-card">

          <div class="label-icon" style="color: #6cc24a">
            <i class="fas fa-leaf"></i>
          </div>
          <h4>Ecocert</h4>
          <p>
            Ecocert valide notre utilisation d’encres écologiques et de
            procédés respectueux de l’environnement, pour des produits aussi
            verts que beaux.
          </p>
          <div class="eco-badge">Vert</div>
        </div>
      </div>
      <a href="boutique.php" class="btn"
        style="margin-top: 30px; width:40%; display:block; margin-left:auto; margin-right:auto; text-align:center;"><i class="fas fa-store"></i> Achetez un produit certifié</a>
    </div>
  </div>
</div>
<script src="js/code.js" defer></script>
<!-- Footer -->
<?php include("inc/footer.php"); ?>
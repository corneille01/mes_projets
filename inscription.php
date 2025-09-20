<?php session_start();
include("inc/menu.php");

?>

<main>
    <form id="form-inscription" class="form-container">
        <h4 class="form-title">Veuillez remplir les informations pour vous inscrire</h4>

        <!-- Nom -->
        <label for="nom" class="form-label">Nom :</label>
        <input type="text" id="nom" name="nom" class="form-input" placeholder="Ex: Dupont" required />

        <!-- Email -->
        <label for="mail" class="form-label">Votre e-mail :</label>
        <input type="email" id="mail" name="mail" class="form-input" placeholder="Ex: monemail@example.com" required />

        <!-- Mot de passe -->
        <label for="motdepasse" class="form-label">Mot de passe :</label>
        <input type="password" id="motdepasse" name="motdepasse" class="form-input" placeholder="Votre mot de passe" required />

        <!-- Pays -->
        <label for="pays" class="form-label">Pays :</label>
        <input type="text" id="pays" name="pays" class="form-input" placeholder="Ex: France" />

        <!-- Ville -->
        <label for="ville" class="form-label">Ville :</label>
        <input type="text" id="ville" name="ville" class="form-input" placeholder="Ex: Paris" />

        <!-- Code postal -->
        <label for="code_postal" class="form-label">Code postal :</label>
        <input type="text" id="code_postal" name="code_postal" class="form-input" placeholder="Ex: 75001" />

        <!-- Boutons -->
        <!-- Boutons -->
        <div class="form-buttons">
            <button type="submit" id="submit" class="btn">
                S'inscrire
            </button>

            <!-- Redirection vers la page de connexion -->
            <a href="connexion.php" class="btn btn-login">
                Se connecter
            </a>
        </div>

    </form>
</main>






<script src="js/inscription.js" defer></script>

<?php
include("inc/footer.php");
?>
<?php session_start();
include("inc/menu.php");

?>

<main>
    <form id="form-login" class="form-container">
        <h4 class="form-title">Connectez-vous à votre compte</h4>

        <!-- Nom ou Login -->
        <label for="login" class="form-label">Nom ou login :</label>
        <input type="email" id="mail" name="login" class="form-input" placeholder="Ex: Dupont@gmail.com" required />

        <!-- Mot de passe -->
        <label for="password" class="form-label">Mot de passe :</label>
        <input type="password" id="motdepasse" name="password" class="form-input" placeholder="Votre mot de passe" required />

        <div class="form-buttons">
            <button type="submit" id="btn-login" class="btn btn-login">Se connecter</button>
        </div>
    </form>
</main>

<script src="js/inscription.js" defer></script>

<?php
include("inc/footer.php");
?>
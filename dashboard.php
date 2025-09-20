<?php
session_start();
include("inc/menu.php");
if (!isset($_SESSION['id'])) {
    header("Location: index.php");
    exit;
}
?>




<main class="dashboard-container">
    <!-- Sidebar -->
    <aside class="dashboard-sidebar">
        <h2>Bienvenue, <?= htmlspecialchars($_SESSION['nom']) ?></h2>
        <ul>
            <li><a href="#info">Mes infos</a></li>
            <li><a href="#orders">Mes commandes</a></li>
            <li><a href="#settings">Paramètres</a></li>
            <li><a href="logout.php">Se déconnecter</a></li>
        </ul>
    </aside>

    <!-- Main Content -->
    <section class="dashboard-main">
        <!-- Infos utilisateur -->
        <div class="dashboard-section" id="info">
            <h3>Mes informations</h3>
            <div class="user-info">
                <p><strong>Nom :</strong> <?= htmlspecialchars($_SESSION['nom']) ?></p>
                <p><strong>Email :</strong> <?= htmlspecialchars($_SESSION['mail']) ?></p>
                <p><strong>Pays :</strong> <?= htmlspecialchars($_SESSION['pays']) ?></p>
                <p><strong>Ville :</strong> <?= htmlspecialchars($_SESSION['ville']) ?></p>
                <p><strong>Code postal :</strong> <?= htmlspecialchars($_SESSION['code_postal']) ?></p>
            </div>
        </div>

        <!-- Historique commandes -->
        <div class="dashboard-section" id="orders">
            <h3>Historique de mes commandes</h3>


            <p style="display: none;">Aucune commande passée pour le moment.</p>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Quantité</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody id="commandes">

                </tbody>
            </table>

        </div>


        <!-- Paramètres -->
        <div class="dashboard-section" id="settings">
            <h3>Paramètres du compte</h3>
            <form id="update-profile">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($_SESSION['nom']) ?>" />

                <label>Email</label>
                <input type="email" name="mail" value="<?= htmlspecialchars($_SESSION['mail']) ?>" />
                <label>Mot de passe</label>
                <input type="password" name="password" value="<?= htmlspecialchars($_SESSION['motdepasse']) ?>" />

                <label>Ville</label>
                <input type="text" name="ville" value="<?= htmlspecialchars($_SESSION['ville']) ?>" />

                <label>Pays</label>
                <input type="text" name="pays" value="<?= htmlspecialchars($_SESSION['pays']) ?>" />

                <label>Code postal</label>
                <input type="text" name="code_postal" value="<?= htmlspecialchars($_SESSION['code_postal']) ?>" />

                <button type="submit" id="miseajour" class="btn">Mettre à jour</button>
            </form>
        </div>
    </section>
</main>



<script>
    // mise à jour du profil 
    document.addEventListener("DOMContentLoaded", () => {
        const form = document.querySelector("#update-profile"); // ✅ bon sélecteur

        if (!form) return;

        form.addEventListener("submit", (e) => { // ✅ écoute submit du formulaire
            e.preventDefault();

            const formData = new FormData(form);
            const data = {
                action: "update_profile",
                nom: formData.get("nom")?.trim(),
                mail: formData.get("mail")?.trim(),
                password: formData.get("password")?.trim(),
                ville: formData.get("ville")?.trim(),
                pays: formData.get("pays")?.trim(),
                code_postal: formData.get("code_postal")?.trim(),
            };


            fetch("../api_globoos/index_api.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify(data)
                })
                .then(res => res.json())
                .then(resp => {
                    if (resp.success) {
                        alert("Profil mis à jour avec succès !");
                        window.location.reload();
                    } else {
                        alert("Erreur : " + (resp.message || "Impossible de mettre à jour le profil."));
                    }
                })
                .catch(err => console.error(err));
        });



        let commande = document.querySelector("#commandes");
        let com = "";
        let totalGeneral = 0;

        fetch("../api_globoos/index_api.php?tuveuxquoi=commandes")
            .then(r => r.json())
            .then(data => {
                if (!data.length) {
                    com = `<tr><td colspan="5">Aucune commande passée pour le moment.</td></tr>`;
                } else {
                    data.forEach(ligne => {
                        let totalLigne = parseFloat(ligne.total_commande);
                        totalGeneral += totalLigne;

                        com += `<tr>
                            <td>${ligne.date_commande}</td>
                            <td>${ligne.nom}</td>
                                    <td>${parseFloat(ligne.prix).toFixed(2)} €</td>
                            <td>${ligne.quantite}</td>
                            <td>${totalLigne.toFixed(2)} €</td>
                        </tr>`;
                    });

                    // Ajouter une ligne "Total général"
                    com += `<tr style="font-weight:bold;">
                        <td colspan="4" align="right">Total général :</td>
                        <td>${totalGeneral.toFixed(2)} €</td>
                    </tr>`;
                }

                commande.innerHTML = com;
            })
            .catch(err => console.error(err));



    });
</script>



<?php
include("inc/footer.php");
?>
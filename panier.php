<?php
session_start();
include("inc/menu.php");
?>

<div class="panier-container">
    <h1 class="panier-title">Mon Panier</h1>
    <div id="panier-content">Chargement...</div>
    <div id="commande-action" style="margin-top:20px; text-align:center;">
        <a href="#"
            class="btn-commande"
            style="display:inline-block; padding:10px 20px; background:#28a745; color:#fff; text-decoration:none; border-radius:5px; margin-bottom:20px">
            Valider ma commande
        </a>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const panierDiv = document.getElementById("panier-content");

        function afficherPanier(panier) {
            if (!panier || !panier.length) {
                panierDiv.innerHTML = "<p class='panier-empty'>Votre panier est vide.</p>";
                document.getElementById("commande-action").style.display = "none";
                return;
            }

            let totalGeneral = 0;
            let html = `
        <table class="panier-table">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Supprimer</th>
                </tr>
            </thead>
            <tbody>
        `;

            panier.forEach(item => {
                let totalLigne = item.prix * item.quantite;
                totalGeneral += totalLigne;

                html += `
            <tr data-id="${item.produit_id}" data-nom="${item.nom}" data-prix="${item.prix}">
                <td>${item.nom}</td>
                <td>${item.prix} €</td>
                <td><input type="number" value="${item.quantite}" min="1"></td>
                <td class="total-ligne">${totalLigne.toFixed(2)} €</td>
                <td><button class="supprimer-ligne">❌</button></td>
            </tr>
            `;
            });

            html += `
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" align="right"><strong>Total général :</strong></td>
                    <td><strong id="total-general">${totalGeneral.toFixed(2)} €</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        `;

            panierDiv.innerHTML = html;

            // --- Ajouter suppression des lignes ---
            const supprimerButtons = panierDiv.querySelectorAll(".supprimer-ligne");
            supprimerButtons.forEach(btn => {
                btn.addEventListener("click", (e) => {
                    const tr = e.target.closest("tr");
                    tr.remove();
                    recalculerTotal();
                });
            });

            // --- Ajouter modification de quantité ---
            const quantites = panierDiv.querySelectorAll("tbody input[type=number]");
            quantites.forEach(input => {
                input.addEventListener("change", () => {
                    const tr = input.closest("tr");
                    const prix = parseFloat(tr.dataset.prix);
                    const quantite = parseInt(input.value) || 1;
                    tr.querySelector(".total-ligne").textContent = (prix * quantite).toFixed(2) + " €";
                    recalculerTotal();
                });
            });
        }

        function recalculerTotal() {
            let total = 0;
            const lignes = panierDiv.querySelectorAll("tbody tr");
            lignes.forEach(tr => {
                const prix = parseFloat(tr.dataset.prix);
                const quantite = parseInt(tr.querySelector("input").value) || 1;
                total += prix * quantite;
            });

            const totalElement = document.getElementById("total-general");
            if (totalElement) totalElement.textContent = total.toFixed(2) + " €";

            // Si plus de lignes, vider le panier
            if (lignes.length === 0) {
                panierDiv.innerHTML = "<p class='panier-empty'>Votre panier est vide.</p>";
                document.getElementById("commande-action").style.display = "none";
            }
        }

        // --- Charger le panier depuis l'API ---
        fetch("../api_globoos/index_api.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json"
                },
                credentials: "include",
                body: JSON.stringify({
                    action: "get_panier"
                })
            })
            .then(res => res.json())
            .then(reponse => {
                if (reponse.ok && reponse.panier) {
                    afficherPanier(reponse.panier);
                } else {
                    panierDiv.innerHTML = "<p class='panier-empty'>Votre panier est vide.</p>";
                    document.getElementById("commande-action").style.display = "none";
                }
            })
            .catch(err => {
                console.error(err);
                panierDiv.innerHTML = "<p class='panier-empty'>Erreur de chargement du panier.</p>";
                document.getElementById("commande-action").style.display = "none";
            });

        // --- Valider la commande ---
        document.querySelector(".btn-commande").addEventListener("click", (e) => {
            e.preventDefault();

            const lignes = panierDiv.querySelectorAll("tbody tr");
            const commandes = [];
            lignes.forEach(tr => {
                commandes.push({
                    produit_id: tr.dataset.id,
                    nom: tr.dataset.nom,
                    prix: parseFloat(tr.dataset.prix),
                    quantite: parseInt(tr.querySelector("input").value)
                });
            });

            const total = parseFloat(document.getElementById("total-general").textContent);

            fetch("../api_globoos/index_api.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    credentials: "include",
                    body: JSON.stringify({
                        action: "valider_commande",
                        commandes,
                        total
                    })
                })
                .then(rep => rep.json())
                .then(rep => {
                    console.log(rep);
                    if (rep.ok) {
                        alert("✅ Commande validée avec succès !");
                        panierDiv.innerHTML = "<p class='panier-empty'>Votre panier est vide.</p>";
                        document.getElementById("commande-action").style.display = "none";
                    } else {
                        alert("❌ Erreur lors de la validation de la commande : " + (rep.erreur || ""));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert("⚠️ Erreur réseau.");
                });
        });

    });
</script>



<?php
include("inc/footer.php");
?>
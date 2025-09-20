// inscription
document.addEventListener("DOMContentLoaded", () => {
  const submitBtn = document.querySelector("#submit");
  if (!submitBtn) return;

  submitBtn.addEventListener("click", function (e) {
    e.preventDefault();

    const getValue = (selector) => document.querySelector(selector)?.value.trim() || "";

    const nom = getValue("#nom");
    const mail = getValue("#mail");
    const motdepasse = getValue("#motdepasse");
    const pays = getValue("#pays");
    const ville = getValue("#ville");
    const code_postal = getValue("#code_postal");

    // Vérification des champs obligatoires
    if (!nom || !mail || !motdepasse) {
      alert("Veuillez remplir tous les champs obligatoires (Nom, Email, Mot de passe).");
      return;
    }
   

    const data = {
      action: "cree_utilisateur",
      nom,
      mail,
      motdepasse,
      pays,
      ville,
      code_postal
    };

     console.log(data)

    fetch("../api_globoos/index_api.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(data)
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          document.querySelector("#form-inscription")?.reset();
          setTimeout(() => {
            alert(" Inscription réussie ! Vous pouvez vous connecter.");

          }, 100);
        } else {
          alert(" Erreur : " + (data.message || "Inscription échouée."));
        }
      })
      .catch((error) => {
        console.error("Erreur:", error);
        alert(" Une erreur est survenue lors de l'inscription.");
      });
  });
});


document.addEventListener("DOMContentLoaded", () => {
  const btnLogin = document.querySelector("#btn-login");
  if (!btnLogin) return;

  btnLogin.addEventListener("click", (e) => {
    e.preventDefault(); // empêche le submit classique

    const login = document.querySelector("#mail").value.trim();
    const password = document.querySelector("#motdepasse").value.trim();

    if (!login || !password) {
      return alert("Veuillez remplir email et mot de passe");
    }

    fetch("../api_globoos/index_api.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ action: "login", login, password })
    })
      .then(res => res.json())
      .then(data => {
        console.log(data); // pour debug
        if (data.success) {
          window.location.href = data.redirect; // redirection
        } else {
          alert(data.message || "Connexion échouée");
        }
      })
      .catch(err => {
        console.error(err);
        alert("Une erreur est survenue lors de la connexion");
      });
  });
});

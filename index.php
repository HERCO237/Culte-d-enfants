<?php
session_start();
require_once __DIR__ . '/config/database.php';

if (!isset($_SESSION["id"])) {
    $_SESSION["message"] = "Connectez-vous à votre compte";
    header("Location: auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestion des Enfants</title>
    <link rel="stylesheet" href="style/style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="wrapper">

<!-- SIDEBAR -->
<div class="left-sidebar">
    <div class="card">

        <div class="header">
            <h3>Gestion des Enfants</h3>
            <p>Bienvenue, <?= htmlspecialchars($_SESSION['nom']) ?> !</p>
        </div>

        <?php if (isset($_SESSION["message"])): ?>
            <div class="alert-success">
                <?= htmlspecialchars($_SESSION["message"]) ?>
            </div>
            <?php unset($_SESSION["message"]); ?>
        <?php endif; ?>

        <?php
            $dateConnexion = $_SESSION["connexion"] ?? "Non disponible";
            echo "<p>Date de connexion: " . htmlspecialchars($dateConnexion) . "</p>";
        ?>

        <div class="dashboard-menu">
            <button class="btn-add" onclick="openModal()">
                Inscrire un enfant
            </button>

            <button class="btn-secondary"
                onclick="window.location.href='encadreurs.html'">
                Encadreurs
            </button>
        </div>

        <div class="logout-section">
            <a class="btn-delete" href="auth/logout.php">
                Déconnexion
            </a>
        </div>

    </div>
</div>

<!-- CONTENT -->
<div class="right-content">

    <div class="table-container">

        <div class="header" style="display:flex; justify-content:space-between; align-items:center;">
            <h2>Registre des Enfants</h2>
            <span class="badge" id="count">0 inscrits</span>
        </div>

        <div class="search">
            <input type="text" id="search" placeholder="🔍 Rechercher..." onkeyup="afficher()">
        </div>

        <table id="table"></table>

    </div>
</div>

<!-- MODAL -->
<div class="modal" id="modal">
    <div class="modal-content">

        <div class="header">
            <h3>Fiche d'inscription</h3>
        </div>

        <div class="alert-warning">
            Tous les champs importants doivent être remplis.
        </div>

        <form class="form-grid" action="traitement/ajouteE.php" method="POST">

            <input type="hidden" name="id_moniteur" value="<?= $_SESSION['id'] ?>">

            <div class="input-group full">
                <label>Nom</label>
                <input type="text" id="nom" name="nom" required>
            </div>

            <div class="input-group full">
                <label>Prénom</label>
                <input type="text" id="prenom" name="prenom" required>
            </div>

            <div class="input-group">
                <label>Date de naissance</label>
                <input type="date" id="dateNaissance" name="date_naissance">
            </div>

            <div class="input-group">
                <label>Classe</label>
                <input type="text" id="classe" name="classe">
            </div>

            <div class="input-group">
                <label>Sexe</label>
                <select id="sexe" name="sexe" required>
                    <option value="">Choisir</option>
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                </select>
            </div>

            <div class="input-group">
                <label>Paroisse</label>
                <input type="text" id="paroisse" name="paroisse" required>
            </div>

            <div class="input-group">
                <label>Annexe</label>
                <input type="text" id="annexe" name="annexe">
            </div>

            <div class="input-group">
                <label>Contact</label>
                <input type="text" name="contact_campeur">
            </div>

            <div class="input-group">
                <label>Nombre de camps</label>
                <input type="number" name="nbr_camp" value="0">
            </div>

            <div class="input-group">
                <label>Nom parent</label>
                <input type="text" name="nom_parent" required>
            </div>

            <div class="input-group">
                <label>Atelier</label>
                <input type="text" id="atelier" name="atelier">
            </div>

            <div class="input-group">
                <label>Allergies</label>
                <input type="text" name="allergies">
            </div>

            <div class="input-group">
                <label>Maladies</label>
                <input type="text" name="nom_maladie">
            </div>

            <div class="input-group">
                <label>Camps Zap ?</label>
                <select name="camp_isZap">
                    <option value="0">Non</option>
                    <option value="1">Oui</option>
                </select>
            </div>

            <div class="actions">
                <button type="submit" class="btn-add">Enregistrer</button>
                <button type="button" class="btn-back" onclick="closeModal()">Annuler</button>
            </div>

        </form>

    </div>
</div>

<!-- JS CLEAN -->
<script>
function openModal(){
    document.getElementById("modal").style.display = "flex";
}

function closeModal(){
    document.getElementById("modal").style.display = "none";

    document.querySelectorAll("#modal input, #modal select").forEach(el => {
        el.value = "";
    });
}

function afficher(){
    let table = document.getElementById("table");

    table.innerHTML = `
        <tr>
            <th>Nom</th>
            <th>Date</th>
            <th>Classe</th>
            <th>Annexe</th>
            <th>Atelier</th>
            <th>Actions</th>
        </tr>
    `;

    document.getElementById("count").innerText = "0 inscrits";
}

function supprimer(){
    alert("Suppression désactivée (sécurité).");
}

function edit(){
    alert("Fonction à connecter à la base de données.");
}

afficher();
</script>

</body>
</html>
<?php
    session_start();
    //include 'config/databse.php';
     require_once __DIR__ . '/config/database.php';

     if(!isset($_SESSION["id"])){
      $_SESSION["message"] = "Connextez vous à votre compte";
       header("Location: auth/login.php");
       exit();        
     }
   //  $idMcde = $_SESSION["id"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dash Board - Gestion des Enfants</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body class="wrapper">

<script>
    /*
if(localStorage.getItem("auth") !== "true"){
    window.location.href = "log.html"; 
}
*/
</script>

<div class="left-sidebar">
    <div class="card">
        <div class="header">
            <h3>Gestion des Enfants</h3>
            <p>Bienvenue, <?php echo $_SESSION['nom']; ?>!</p>
        </div>

        <div class="dashboard-menu">
            <button class="btn-add" onclick="openModal()">
                Inscrire un enfant
            </button>
            <button type="button" class="btn-secondary" onclick="window.location.href='encadreurs.html'" title="Voir les encadreurs">
                 Encadreurs
            </button>
            <!--<button type="button" class="btn-reset" onclick="resetTable()" title="Réinitialiser la recherche">
                Reset
            </button>-->
        </div>

        <div class="logout-section">
            <a class="btn-delete" href="auth/logout.php" onclick="">
                Déconnexion
            </a>
        </div>
    </div>
</div>

<div class="right-content">
    <div class="table-container">
        <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
            <h2>Registre des Enfants</h2>
            <span class="badge" id="count">0 inscrits</span>
        </div>

        <div class="search">
            <input type="text" id="search" placeholder="🔍 Rechercher par nom..." onkeyup="afficher()">
        </div>

        <table id="table">
            <!-- Rempli par JS -->
        </table>
    </div>
</div>

<!-- MODAL D'INSCRIPTION -->
<div class="modal" id="modal">
    <div class="modal-content">
        <div class="header">
            <h3>Fiche d'Inscription</h3>
        </div>
        <?php
        
            if (isset($_SESSION["message"])) {
                echo '<div style="background-color: #d4edda; border-left: 4px solid #28a745; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
                        <strong style="color: #155724;">Succès:</strong> ' . $_SESSION["message"] . '
                    </div>';
                unset($_SESSION["message"]);
            }
            
            ?>
        <div style="background-color: #fff3cd; border-left: 4px solid #ff6b6b; padding: 12px; margin-bottom: 15px; border-radius: 4px;">
            <strong style="color: #d63031;"> Important:</strong> Tous les champs restants sont obligatoires.
        </div>
        
<form class="form-grid" action="traitement/ajouteE.php" method="POST">

    <input type="hidden" name="id_moniteur" value="<?= $_SESSION['id'] ?>">

    <div class="input-group full">
        <label>Nom</label>
        <input type="text" name="nom" required>
    </div>

    <div class="input-group full">
        <label>Prénom</label>
        <input type="text" name="prenom" required>
    </div>

    <div class="input-group">
        <label>Date de naissance</label>
        <input type="date" name="date_naissance">
    </div>
<div class="input-group">
    <label>Classe</label>
    <input type="text" name="classe" placeholder="Ex: CE2">
</div>
    <div class="input-group">
        <label>Paroisse</label>
        <input type="text" name="paroisse" required>
    </div>

    <div class="input-group">
        <label>Annexe</label>
        <input type="text" name="annexe">
    </div>

    <div class="input-group">
        <label>Contact campeur</label>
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
        <input type="text" name="atelier">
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
        <button type="submit" class="btn-add" name="ajouter">Enregistrer</button>
            <button class="btn-back" onclick="closeModal()">Annuler</button>
    </div>

</form>

    </div>
</div>

<script>
let data = JSON.parse(localStorage.getItem("enfants")) || [];
let editIndex = null;

function afficher() {
    let search = document.getElementById("search").value.toLowerCase();
    let table = document.getElementById("table");
    
    // Ajout de la colonne Annexe ici
    table.innerHTML = `
        <tr>
            <th>Nom Complet</th>
            <th>Date Naissance</th>
            <th>Classe</th>
            <th>Téléphone</th>
            <th>Annexe</th>
            <th>Atelier</th>
            <th>Camps</th>
            <th>Actions</th>
        </tr>`;

    let filtered = data.filter(e => e.nom.toLowerCase().includes(search));
    document.getElementById("count").innerText = filtered.length + " inscrits";

    filtered.forEach((e, index) => {
        table.innerHTML += `
        <tr>
            <td><strong>${e.nom}</strong></td>
            <td>${e.dateNaiss || "-"}</td>
            <td>${e.classe || "-"}</td>
            <td>${e.telephone || "-"}</td>
            <td>${e.annexe || "-"}</td>
            <td>${e.Atelier || "-"}</td>
            <td><span class="badge" style="background: #6c5ce7;">${e.camps || "1"}</span></td>
            <td>
                <button class="btn-edit" onclick="edit(${index})">✏️</button>
                <button class="btn-delete" onclick="supprimer(${index})">🗑️</button>
            </td>
        </tr>`;
    });
}

function openModal() {
    document.getElementById("modal").style.display = "flex";
}

function closeModal() {
    document.getElementById("modal").style.display = "none";
    editIndex = null;
    document.querySelectorAll("#modal input").forEach(i => i.value = "");
    document.getElementById("Atelier").value = "Cuisine";
    document.getElementById("paroisse").value = "MESSA MOKOLO";
    document.getElementById("camps").value = "1";
}

function save() {
    let vNom = document.getElementById("nom").value.trim();
    let vDate = document.getElementById("dateNaiss").value;
    let vClasse = document.getElementById("classe").value.trim();
    let vTel = document.getElementById("telephone").value.trim();
    let vAtelier = document.getElementById("Atelier").value;
    let vParoisse = document.getElementById("paroisse").value;
    let vAnnexe = document.getElementById("annexe").value.trim();
    let vNomParents = document.getElementById("nomParents").value.trim();
    let vCamps = document.getElementById("camps").value;

    if (!vNom) { alert("❌ Le NOM COMPLET est obligatoire !"); return; }
    if (!vDate) { alert("❌ La DATE DE NAISSANCE est obligatoire !"); return; }
    if (!vClasse) { alert("❌ La CLASSE est obligatoire !"); return; }
    if (!vTel) { alert("❌ Le TÉLÉPHONE est obligatoire !"); return; }
    if (!vAnnexe) { alert("❌ L'ANNEXE est obligatoire !"); return; }
    if (!vNomParents) { alert("❌ Le NOM DES PARENTS est obligatoire !"); return; }

    let enfant = {
        nom: vNom,
        dateNaiss: vDate,
        classe: vClasse,
        telephone: vTel,
        Atelier: vAtelier,
        paroisse: vParoisse,
        annexe: vAnnexe,
        nomParents: vNomParents,
        camps: vCamps
    };

    if (editIndex !== null) {
        data[editIndex] = enfant;
    } else {
        data.push(enfant);
    }

    localStorage.setItem("enfants", JSON.stringify(data));
    closeModal();
    afficher();
}

// MODIFICATION : Empêcher la suppression définitive
function supprimer(i) {
    alert("⛔ Action interdite : Les données des enfants ne peuvent pas être supprimées du registre par mesure de sécurité.");
}

function edit(i) {
    let e = data[i];
    editIndex = i;
    document.getElementById("nom").value = e.nom;
    document.getElementById("dateNaiss").value = e.dateNaiss || "";
    document.getElementById("classe").value = e.classe || "";
    document.getElementById("telephone").value = e.telephone || "";
    document.getElementById("Atelier").value = e.Atelier;
    document.getElementById("paroisse").value = e.paroisse || "";
    document.getElementById("annexe").value = e.annexe || "";
    document.getElementById("nomParents").value = e.nomParents || "";
    document.getElementById("camps").value = e.camps || "1";
    openModal();
}

function logout() {
    localStorage.removeItem("auth");
    window.location.href = "log.html";
}

function resetTable() {
    document.getElementById("search").value = "";
    afficher();
}

afficher();
</script>

</body>
</html>
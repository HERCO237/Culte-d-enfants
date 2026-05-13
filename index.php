<?php
session_start();
require_once __DIR__ . '/config/database.php';
include __DIR__ . '/config/function.php';

if (!isset($_SESSION["id"])) {
    $_SESSION["message"] = "Connectez-vous à votre compte";
    header("Location: auth/login.php");
    exit();
}
$nom = $_SESSION["nom"] ?? "Utilisateur";
$isAdmin = isset($_SESSION["isAdmin"]) && $_SESSION["isAdmin"] == 1;

// Récupération des données et statistiques filtrées dynamiquement
$statsAteliers = getStatsEnfantsByAtelier($pdo, $_SESSION["id"], $isAdmin);
$nbrEnfants = countEnfantsByMoniteur($pdo, $_SESSION["id"], $isAdmin);
$listeEnfants = getEnfantsByMoniteur($pdo, $_SESSION["id"], $isAdmin);
$nbrPenalites = countEnfantsEnPenalite($pdo, $_SESSION["id"], $isAdmin);

// Récupération des statistiques par paroisse pour l'administrateur
$statsParoisses = $isAdmin ? getStatsEnfantsByParoisse($pdo) : [];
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
            <p>Bienvenue, <?= htmlspecialchars($_SESSION['nom'] ?? 'Utilisateur') ?> !
                <?php if ($isAdmin): ?>
                    <span style="font-size: 12px; color: #cc2e2e; display: block;">(Administrateur)</span>
                <?php endif; ?>
            </p>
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
        </div>

        <div class="logout-section">
            <a class="btn-delete" href="auth/logout.php" style="display: block; text-align: center;">
                Déconnexion
            </a>
        </div>
        
        <div class="rules-section" style="margin-top: 15px;">
            <label class="alert-label-security" style="font-size: 12px; color: #cc2e2e; display: block; line-height: 1.5; text-align: justify; background: #fff4f4; padding: 10px; border-radius: 6px; border: 1px solid #fecaca;">
                <strong>RÈGLEMENT OFFICIEL :</strong><br>
                Il est impossible de supprimer les enfants une fois enregistrés.<br>
                Les inscriptions se clôturent le <strong>14 juin 2026</strong>. 
                Passé ce délai, des pénalités de <strong>2 000 francs</strong> seront ajoutées pour toute nouvelle inscription.
            </label>
        </div>
    </div>
</div>

<!-- CONTENT -->
<div class="right-content">

    <!-- BLOC STATISTIQUES PAR PAROISSE (RÉSERVÉ À L'ADMINISTRATEUR) -->
    <?php if ($isAdmin): ?>
        <h3 style="margin: 0 0 10px 0; color: #2c3e50;">Répartition par Paroisse</h3>
        <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 25px;">
            <?php if (!empty($statsParoisses)): ?>
                <?php foreach ($statsParoisses as $stat): ?>
                    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 4px solid #2ecc71; text-align: center;">
                        <h4 style="margin: 0 0 5px 0; font-size: 14px; color: #555; text-transform: uppercase;">
                            <?= htmlspecialchars($stat['paroisse'] ?: 'Non spécifiée') ?>
                        </h4>
                        <span style="font-size: 24px; font-weight: bold; color: #2c3e50;">
                            <?= (int)$stat['total'] ?>
                        </span>
                        <p style="margin: 5px 0 0 0; font-size: 12px; color: #7f8c8d;">enfant(s)</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background: #fff; padding: 15px; border-radius: 8px; text-align: center; width: 100%; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    Aucune donnée statistique de paroisse disponible.
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    
    <!-- BLOC STATISTIQUES ATELIERS (RÉSERVÉ À L'ADMINISTRATEUR) -->
    <?php if ($isAdmin): ?>
        <h3 style="margin: 20px 0 10px 0; color: #2c3e50;">Répartition par Atelier</h3>
        <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-bottom: 25px;">
            <?php if (!empty($statsAteliers)): ?>
                <?php foreach ($statsAteliers as $stat): ?>
                    <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 4px solid #3498db; text-align: center;">
                        <h4 style="margin: 0 0 5px 0; font-size: 14px; color: #555; text-transform: uppercase;">
                            <?= htmlspecialchars($stat['atelier_nom'] ?: 'Non défini') ?>
                        </h4>
                        <span style="font-size: 24px; font-weight: bold; color: #2c3e50;">
                            <?= (int)$stat['total'] ?>
                        </span>
                        <p style="margin: 5px 0 0 0; font-size: 12px; color: #7f8c8d;">inscrit(s)</p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="background: #fff; padding: 15px; border-radius: 8px; text-align: center; width: 100%; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    Aucun enfant n'est inscrit dans un atelier pour le moment.
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- BLOC SUIVI DES PÉNALITÉS HORS DÉLAI -->
    <h3 style="margin: 20px 0 10px 0; color: #2c3e50;">Suivi des inscriptions hors délai</h3>
    <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-bottom: 25px;">
        
        <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 4px solid #e74c3c; text-align: center;">
            <h4 style="margin: 0 0 5px 0; font-size: 14px; color: #555; text-transform: uppercase;">
               Total Enfants en pénalité
            </h4>
            <span style="font-size: 24px; font-weight: bold; color: #c0392b;">
                <?= $nbrPenalites ?>
            </span>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #7f8c8d;"></p>
        </div>

        <div class="stat-card" style="background: #fff; padding: 15px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 4px solid #f39c12; text-align: center;">
            <h4 style="margin: 0 0 5px 0; font-size: 14px; color: #555; text-transform: uppercase;">
                Total pénalités dues
            </h4>
            <span style="font-size: 24px; font-weight: bold; color: #d35400;">
                <?= number_format($nbrPenalites * 2000, 0, ',', ' ') ?> F CFA
            </span>
            <p style="margin: 5px 0 0 0; font-size: 12px; color: #7f8c8d;"></p>
        </div>

    </div>

    <!-- TABLE CONTAINER -->
    <div class="table-container">
        <div class="header" style="display:flex; justify-content:space-between; align-items:center;">
            <h2>Registre des Enfants</h2>
            <span class="badge" id="count"><?= (int)$nbrEnfants ?> inscrits</span>
        </div>

        <div class="search">
            <input type="text" id="search" placeholder=" Rechercher par nom ou paroisse..." onkeyup="afficher()">
        </div>

        <table id="table">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Date de naissance</th>
                    <th>Classe</th>
                    <th>Sexe</th>
                    <th>Paroisse</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($listeEnfants)): ?>
                    <?php foreach ($listeEnfants as $enfant): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($enfant['nom']) ?>
                                <?php if (isset($enfant['is_late']) && $enfant['is_late'] == 1): ?>
                                    <span style="background-color: #fce8e6; color: #a94442; font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-left: 5px;">+2K Hors Délai</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($enfant['date_naissance']) ?></td>
                            <td><?= htmlspecialchars($enfant['classe']) ?></td>
                            <td><?= htmlspecialchars($enfant['sexe']) ?></td>
                            <td><?= htmlspecialchars($enfant['paroisse']) ?></td>
                            <td>
                                <button class="btn-edit" 
                                    onclick="openEditModal(this)"
                                    data-id="<?= (int)$enfant['id'] ?>"
                                    data-nom="<?= htmlspecialchars($enfant['nom']) ?>"
                                    data-date_naissance="<?= htmlspecialchars($enfant['date_naissance']) ?>"
                                    data-classe="<?= htmlspecialchars($enfant['classe']) ?>"
                                    data-sexe="<?= htmlspecialchars($enfant['sexe']) ?>"
                                    data-paroisse="<?= htmlspecialchars($enfant['paroisse']) ?>"
                                    data-contact_campeur="<?= htmlspecialchars($enfant['contact_campeur'] ?? '') ?>"
                                    data-nbr_camp="<?= (int)($enfant['nbr_camp'] ?? 0) ?>"
                                    data-nom_parent="<?= htmlspecialchars($enfant['nom_parent'] ?? '') ?>"
                                    data-atelier="<?= htmlspecialchars($enfant['atelier'] ?? '') ?>"
                                    data-allergies="<?= htmlspecialchars($enfant['allergies'] ?? '') ?>"
                                    data-nom_maladie="<?= htmlspecialchars($enfant['nom_maladie'] ?? '') ?>"
                                    data-camp_iszap="<?= (int)($enfant['camp_isZap'] ?? 0) ?>">
                                    Modifier
                                </button>
                                <button class="btn-delete" onclick="deleteEnfant(<?= (int)$enfant['id'] ?>)" style="opacity: 0.6; cursor: not-allowed;">Supprimer</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr class="no-data">
                        <td colspan="6" style="text-align: center; padding: 20px;">Aucun enfant inscrit pour le moment.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL UNIQUE (AJOUT & MODIFICATION BIEN ORGANISÉ) -->
<div class="modal" id="modal">
    <div class="modal-content">
        <div class="header">
            <h2 id="modal-title">Nouvel Enfant</h2>
            <p>Remplissez les informations ci-dessous</p>
        </div>
        
        <form id="enfantForm" action="traitement/ajouteE.php" method="POST">
            <input type="hidden" name="id_moniteur" value="<?= htmlspecialchars($_SESSION['id']) ?>">
            <input type="hidden" name="id_enfant" id="id_enfant" value="">
            <input type="hidden" id="prenom" name="prenom" value=" ">

            <div class="form-grid">
                <div class="input-group">
                    <label for="nom">Nom complet</label>
                    <input type="text" id="nom" name="nom" required>
                </div>
                <div class="input-group">
                    <label for="dateNaissance">Date de naissance</label>
                    <input type="date" id="dateNaissance" name="date_naissance">
                </div>
                <div class="input-group">
                    <label for="parent">Nom du parent</label>
                    <input type="text" id="parent" name="nom_parent" required>
                </div>
                <div class="input-group">
                    <label for="numero">Numéro parent</label>
                    <input type="tel" id="numero" name="contact_campeur">
                </div>
                <div class="input-group">
                    <label for="classe">Classe</label>
                    <input type="text" id="classe" name="classe">
                </div>
                <div class="input-group">
                    <label for="allergie">Allergies</label>
                    <input type="text" id="allergie" name="allergies">
                </div>
                <div class="input-group">
                    <label for="maladie">Maladie</label>
                    <input type="text" id="maladie" name="nom_maladie">
                </div>
                <div class="input-group">
                    <label for="sport">Aptitude sportive</label>
                    <select id="sport" name="camp_isZap">
                        <option value="0">Non</option>
                        <option value="1">Oui</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="sexe">Sexe</label>
                    <select id="sexe" name="sexe" required>
                        <option value="">--</option>
                        <option value="M">Masculin</option>
                        <option value="F">Féminin</option>
                    </select>
                </div>
                <div class="input-group">
                    <label for="participation">Participation</label>
                    <select id="participation" name="nbr_camp">
                        <option value="0">00</option>
                        <?php for($i=1; $i<=10; $i++): ?><option value="<?= $i ?>"><?= $i ?></option><?php endfor; ?>
                    </select>
                </div>
                
                <!-- GESTION ET COMPATIBILITÉ DES PAROISSES SELON UTILISATEUR -->
                <div class="input-group full">
                    <label for="paroisse">Paroisse</label>
                    <select id="paroisse" name="paroisse" required>
                        <option value="">Choisir une paroisse</option>
                        <?php 
                        $nomMoniteur = isset($_SESSION['nom']) ? strtoupper(trim($_SESSION['nom'])) : '';
                        if ($isAdmin): 
                        ?>
                            <option value="MESSA MOKOLO">MESSA MOKOLO</option>
                            <option value="OYOMA ABANG">OYOMA ABANG</option>
                            <option value="EKOREZOCK">EKOREZOCK</option>
                            <option value="ETETACK">ETETACK</option>
                            <option value="MBANKOLO">MBANKOLO</option>
                        <?php elseif ($nomMoniteur === "MEGAM"): ?>
                            <option value="MESSA MOKOLO">MESSA MOKOLO</option>
                        <?php elseif ($nomMoniteur === "TABOUE"): ?>
                            <option value="OYOMA ABANG">OYOMA ABANG</option>
                        <?php elseif ($nomMoniteur === "TAHANA"): ?>
                            <option value="EKOREZOCK">EKOREZOCK</option>
                        <?php elseif ($nomMoniteur === "DJEUDJI"): ?>
                            <option value="ETETACK">ETETACK</option>
                        <?php elseif ($nomMoniteur === "NGUANTCHOU"): ?>
                            <option value="MBANKOLO">MBANKOLO</option>
                        <?php else: ?>
                            <option value="">Aucune paroisse assignée</option>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="input-group full">
                    <label for="Atelier">Atelier</label>
                    <select id="Atelier" name="atelier">
                        <option value="">--</option>
                        <option value="chants">Chants</option>
                        <option value="Piano">Piano</option>
                        <option value="Guitare">Guitare</option>
                        <option value="Batterie">Batterie</option>
                        <option value="Cuisine">Cuisine</option>
                        <option value="Informatique">Informatique</option>
                        <option value="Dessin">Dessin</option>
                    </select>
                </div>
            </div>
            <div class="actions">
                <button type="button" class="btn-back" onclick="closeModal()">⬅ Annuler</button>
                <button type="submit" class="btn-save" id="btn-submit">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<!-- SCRIPTS JAVASCRIPT -->
<script src="js/script.js"></script>
</body>
</html>

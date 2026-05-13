<?php
session_start();
require_once '../config/database.php';
include '../config/function.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Détection de l'action (Ajout ou Modification)
    $id_enfant = (int) ($_POST["id_enfant"] ?? 0);
    $id_moniteur = (int) ($_POST["id_moniteur"] ?? 0);

    // 2. Nettoyage et récupération des données du formulaire
    $nom = trim($_POST["nom"] ?? '');
    // Permet de tolérer le champ prénom masqué envoyé par le formulaire
    $prenom = isset($_POST["prenom"]) ? trim($_POST["prenom"]) : ' '; 
    $date_naissance = !empty($_POST["date_naissance"]) ? $_POST["date_naissance"] : null;
    $classe = trim($_POST["classe"] ?? '');
    $sexe = trim($_POST["sexe"] ?? '');
    $nbr_camp = (int) ($_POST["nbr_camp"] ?? 0);
    $paroisse = trim($_POST["paroisse"] ?? '');
    $annexe = trim($_POST["annexe"] ?? '');
    $contact_campeur = trim($_POST["contact_campeur"] ?? '');
    $camp_isZap = (int) ($_POST["camp_isZap"] ?? 0);

    $nom_parent = trim($_POST["nom_parent"] ?? '');
    $nom_maladie = trim($_POST["nom_maladie"] ?? '');
    $allergies = trim($_POST["allergies"] ?? '');
    $atelier = trim($_POST["atelier"] ?? '');

    // 3. Validation stricte des données requises (Validation PHP)
    if (empty($nom) || empty($nom_parent) || empty($paroisse) || empty($sexe)) {
        $manquants = [];
        if (empty($nom)) $manquants[] = "Nom complet";
        if (empty($nom_parent)) $manquants[] = "Nom du parent";
        if (empty($paroisse)) $manquants[] = "Paroisse";
        if (empty($sexe)) $manquants[] = "Sexe";

        $_SESSION["message"] = "Champs obligatoires manquants : " . implode(', ', $manquants);
        header("Location: ../index.php");
        exit();
    }

    // 4. Routage dynamique selon la présence d'un ID Enfant
    if ($id_enfant > 0) {
        // --- MODE ENREGISTREMENT DES MODIFICATIONS (UPDATE) ---
        $success = updateEnfant(
            $pdo,
            $id_enfant,
            $nom,
            $prenom,
            $date_naissance,
            $classe,
            $sexe,
            $nbr_camp,
            $paroisse,
            $annexe,
            $contact_campeur,
            $camp_isZap,
            $nom_parent,
            $nom_maladie,
            $allergies,
            $atelier
        );

        if ($success) {
            $_SESSION["message"] = "Enfant mis à jour avec succès";
        } else {
            $_SESSION["message"] = "Aucune modification apportée ou erreur de mise à jour";
        }

    } else {
        // --- MODE NOUVELLE INSCRIPTION (INSERT) ---
        $success = registerEnfant(
            $pdo,
            $id_moniteur,
            $nom,
            $prenom,
            $date_naissance,
            $classe,
            $sexe,
            $nbr_camp,
            $paroisse,
            $annexe,
            $contact_campeur,
            $camp_isZap,
            $nom_parent,
            $nom_maladie,
            $allergies,
            $atelier
        );

        if ($success) {
            $_SESSION["message"] = "Enfant ajouté avec succès";
        } else {
            $_SESSION["message"] = "Erreur lors de l'insertion dans la base de données";
        }
    }

    header("Location: ../index.php");
    exit();
} else {
    // Redirection de sécurité en cas d'accès direct par URL au fichier
    header("Location: ../index.php");
    exit();
}
?>
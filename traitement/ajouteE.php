<?php
session_start();
require_once '../config/database.php';
include '../config/function.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter"])) {

    $id_moniteur = (int) ($_POST["id_moniteur"] ?? 0);

    $nom = trim($_POST["nom"] ?? '');
    $prenom = trim($_POST["prenom"] ?? '');
    $date_naissance = $_POST["date_naissance"] ?? null;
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

    // IMPORTANT : récupérer classe si tu l’utilises ailleurs (sinon supprime)
    $classe = trim($_POST["classe"] ?? '');

    if (empty($nom) || empty($prenom) || empty($nom_parent) || empty($paroisse)) {
        $_SESSION["message"] = "Champs obligatoires manquants";
        header("Location: ../index.php");
        exit();
    }

    // INSERT
$enfantAdded = registerEnfant(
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

    if ($enfantAdded) {
        $_SESSION["message"] = "Enfant ajouté avec succès";
    } else {
        $_SESSION["message"] = "Erreur lors de l'insertion";
    }

    header("Location: ../index.php");
    exit();
}
?>
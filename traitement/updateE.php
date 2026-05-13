<?php
session_start();
require_once '../config/database.php';
include '../config/function.php';

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["id_enfant"])) {

    // Récupération et conversion sécurisée des identifiants numériques
    $id_enfant = (int) ($_POST["id_enfant"] ?? 0);
    $id_moniteur = (int) ($_POST["id_moniteur"] ?? 0);

    // Nettoyage des chaînes de caractères
    $nom = trim($_POST["nom"] ?? '');
    $prenom = trim($_POST["prenom"] ?? '');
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

    // Validation stricte des données requises
  /*  if (empty($id_enfant) || empty($nom) || empty($prenom) || empty($nom_parent) || empty($paroisse) || empty($sexe)) {
        $_SESSION["message"] = "Erreur : Champs obligatoires manquants pour la modification.";
        header("Location: ../index.php");
        exit();
    }
*/    // Validation stricte des données requises (version plus détaillée)


    // Exécution de la mise à jour SQL et stockage du résultat booléen (true/false)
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

    // Attribution du message de session approprié selon le retour SQL
    if ($success) {
        $_SESSION["message"] = "Enfant mis à jour avec succès";
    } else {
        $_SESSION["message"] = "Aucune modification n'a été enregistrée ou une erreur est survenue";
    }

    header("Location: ../index.php");
    exit();
} else {
    // Redirection automatique en cas d'accès direct interdit au fichier
    header("Location: ../index.php");
    exit();
}

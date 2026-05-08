<?php

  require_once __DIR__ . '/database.php';

 function connexion($pdo, $nom, $mdp){
    $query = $pdo->prepare("SELECT * FROM moniteurs WHERE nom = ?");
    $query->execute([$nom]);

    return $query->fetch(PDO::FETCH_ASSOC);
 }

 function registerMce($pdo, $nom, $prenom, $mdp, $contact){
    $query = $pdo->prepare("INSERT INTO moniteurs (nom, prenom, mdp,contact)
                           VALUES (?,?,?,?)");
   return $query->execute([$nom,$prenom,$mdp, $contact]);
 }

function registerEnfant(
    $pdo,
    $id_moniteur,
    $nom,
    $prenom,
    $date_naissance,
    $nbr_camp,
    $paroisse,
    $annexe,
    $contact_campeur,
    $camp_isZap,
    $nom_parent,
    $nom_maladie,
    $allergies,
    $atelier
) {
   try{
          $query = $pdo->prepare("
        INSERT INTO enfants (
            id_moniteur,
            nom,
            prenom,
            date_naissance,
            nbr_camp,
            paroisse,
            annexe,
            contact_campeur,
            camp_isZap,
            nom_parent,
            nom_maladie,
            allergies,
            atelier
        )
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
    ");

    return $query->execute([
        $id_moniteur,
        $nom,
        $prenom,
        $date_naissance,
        $nbr_camp,
        $paroisse,
        $annexe,
        $contact_campeur,
        $camp_isZap,
        $nom_parent,
        $nom_maladie,
        $allergies,
        $atelier
    ]);
   } catch (PDOException $e) {
        error_log("Erreur lors de l'insertion de l'enfant : " . $e->getMessage());
        return false;
    }
}
?>
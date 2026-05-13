<?php

require_once __DIR__ . '/database.php';

function connexion($pdo, $nom) {
    $query = $pdo->prepare("SELECT * FROM moniteurs WHERE nom = ?");
    $query->execute([$nom]);
    return $query->fetch(PDO::FETCH_ASSOC);
}

function registerMce($pdo, $nom, $prenom, $mdp, $contact) {
    $query = $pdo->prepare("INSERT INTO moniteurs (nom, prenom, mdp, contact) VALUES (?, ?, ?, ?)");
    return $query->execute([$nom, $prenom, $mdp, $contact]);
}

function saveConnexion($pdo, $id_moniteur, $date_connexion) {
    $query = $pdo->prepare("UPDATE moniteurs SET date_connexion = ? WHERE id = ?");
    return $query->execute([$date_connexion, $id_moniteur]);
}

function registerEnfant(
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
) {

    $date_limite = "2026-06-14 23:59:59";
    $date_actuelle = date("Y-m-d H:i:s");

    $is_late = 0;
    $penalite_montant = 0;

    if ($date_actuelle > $date_limite) {
        $is_late = 1;
        $penalite_montant = 2000;
    }

    // Préparation de la requête SQL d'insertion incluant le suivi des retards
    try {
        $query = $pdo->prepare("
            INSERT INTO enfants (
                id_moniteur, nom, prenom, date_naissance, classe, sexe, nbr_camp, 
                paroisse, annexe, contact_campeur, camp_isZap, nom_parent, nom_maladie, 
                allergies, atelier, is_late, penalite_montant
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $success = $query->execute([
            $id_moniteur, $nom, $prenom, $date_naissance, $classe, $sexe, $nbr_camp,
            $paroisse, $annexe, $contact_campeur, $camp_isZap, $nom_parent, $nom_maladie, 
            $allergies, $atelier, $is_late, $penalite_montant
        ]);

        if ($success) {
            if ($is_late === 1) {
                $_SESSION["message"] = "Enfant enregistré avec succès. Attention : Inscription hors délai, pénalité de 2 000 frs appliquée.";
            } else {
                $_SESSION["message"] = "Enfant ajouté avec succès";
            }
        } else {
            $_SESSION["message"] = "Erreur lors de l'insertion dans la base de données";
        }

    } catch (PDOException $e) {
        error_log("Erreur insertion enfant avec pénalité : " . $e->getMessage());
        $_SESSION["message"] = "Une erreur technique est survenue.";
    }

}

function updateEnfant(
    $pdo,
    $id,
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
) {
    try {
        $query = $pdo->prepare("
            UPDATE enfants SET
                nom = ?, prenom = ?, date_naissance = ?, classe = ?, sexe = ?, nbr_camp = ?, 
                paroisse = ?, annexe = ?, contact_campeur = ?, camp_isZap = ?, nom_parent = ?, 
                nom_maladie = ?, allergies = ?, atelier = ?
            WHERE id = ?
        ");

        return $query->execute([
            $nom, $prenom, $date_naissance, $classe, $sexe, $nbr_camp,
            $paroisse, $annexe, $contact_campeur, $camp_isZap, $nom_parent, $nom_maladie, $allergies, $atelier, $id
        ]);
    } catch (PDOException $e) {
        error_log("Erreur modification enfant : " . $e->getMessage());
        return false;
    }
}

/**
 * Récupère les enfants (Tous si admin, sinon uniquement ceux du moniteur connecté)
 */
function getEnfantsByMoniteur($pdo, $id_moniteur, $isAdmin = false) {
    try {
        if ($isAdmin) {
            return getAllEnfants($pdo);
        }
        $query = $pdo->prepare("SELECT * FROM enfants WHERE id_moniteur = ? ORDER BY nom ASC, prenom ASC");
        $query->execute([$id_moniteur]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur récupération enfants par moniteur : " . $e->getMessage());
        return [];
    }
}

function getEnfantById($pdo, $id) {
    try {
        $query = $pdo->prepare("SELECT * FROM enfants WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur récupération enfant par ID : " . $e->getMessage());
        return false;
    }
}

function deleteEnfant($pdo, $id) {
    try {
        $query = $pdo->prepare("DELETE FROM enfants WHERE id = ?");
        return $query->execute([$id]);
    } catch (PDOException $e) {
        error_log("Erreur suppression physique enfant : " . $e->getMessage());
        return false;
    }
}

function getAllEnfants($pdo) {
    try {
        $query = $pdo->query("SELECT * FROM enfants ORDER BY nom ASC, prenom ASC");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur récupération de tous les enfants : " . $e->getMessage());
        return [];
    }
}

/**
 * Compte les enfants (Tous si admin, sinon uniquement ceux du moniteur connecté)
 */
function countEnfantsByMoniteur($pdo, $id_moniteur, $isAdmin = false) {
    try {
        if ($isAdmin) {
            return countAllEnfants($pdo);
        }
        $query = $pdo->prepare("SELECT COUNT(*) FROM enfants WHERE id_moniteur = ?");
        $query->execute([$id_moniteur]);
        return (int) $query->fetchColumn();
    } catch (PDOException $e) {
        error_log("Erreur comptage enfants par moniteur : " . $e->getMessage());
        return 0;
    }
}

function countAllEnfants($pdo) {
    try {
        $query = $pdo->query("SELECT COUNT(*) FROM enfants");
        return (int) $query->fetchColumn();
    } catch (PDOException $e) {
        error_log("Erreur comptage global enfants : " . $e->getMessage());
        return 0;
    }
}

function getStatsEnfantsByParoisse($pdo) {
    try {
        // Version simplifiée sans filtre de suppression pour le diagnostic
        $query = $pdo->query("
            SELECT paroisse, COUNT(*) as total 
            FROM enfants 
            GROUP BY paroisse 
            ORDER BY total DESC
        ");
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur statistiques paroisse : " . $e->getMessage());
        return [];
    }
}

/**
 * Compte le nombre d'enfants ayant une pénalité (Tous si Admin, propres enfants si Moniteur)
 */
function countEnfantsEnPenalite($pdo, $id_moniteur, $isAdmin = false) {
    try {
        if ($isAdmin) {
            $query = $pdo->query("SELECT COUNT(*) FROM enfants WHERE is_late = 1 AND (sup = 0 OR sup IS NULL)");
            return (int) $query->fetchColumn();
        } else {
            $query = $pdo->prepare("SELECT COUNT(*) FROM enfants WHERE id_moniteur = ? AND is_late = 1 AND (sup = 0 OR sup IS NULL)");
            $query->execute([$id_moniteur]);
            return (int) $query->fetchColumn();
        }
    } catch (PDOException $e) {
        error_log("Erreur comptage pénalités : " . $e->getMessage());
        return 0;
    }
}


/**
 * Récupère le nombre d'enfants groupés par atelier (Tous si Admin, propres enfants si Moniteur)
 */
function getStatsEnfantsByAtelier($pdo, $id_moniteur, $isAdmin = false) {
    try {
        if ($isAdmin) {
            // Requête globale Admin (Correction syntaxe + Tolérance sup=1 pour vos tests)
            $query = $pdo->prepare("
                SELECT atelier AS atelier_nom, COUNT(*) AS total 
                FROM enfants 
                WHERE atelier IS NOT NULL AND TRIM(atelier) != ''
                GROUP BY atelier 
                ORDER BY total DESC
            ");
            $query->execute();
        } else {
            // Requête restreinte au Moniteur connecté
            $query = $pdo->prepare("
                SELECT atelier AS atelier_nom, COUNT(*) AS total 
                FROM enfants 
                WHERE id_moniteur = ? AND atelier IS NOT NULL AND TRIM(atelier) != ''
                GROUP BY atelier 
                ORDER BY total DESC
            ");
            $query->execute([$id_moniteur]);
        }
        return $query->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Erreur statistiques atelier : " . $e->getMessage());
        return [];
    }
}



?>
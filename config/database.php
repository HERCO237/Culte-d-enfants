<?php
    $dsn ="mysql:host=localhost;port=3306;dbname=u636319906_mariages";  
   // $dsn = "mysql:host=localhost;port=3307;dbname=inscription_ceap";
    
    try{
      //  $pdo = new PDO($dsn,"root","So_lo@.12");
        $pdo = new PDO($dsn, 'u636319906_adminMariage', 'So_lo@.12');
      // echo 'Merci pour la connexion';
    }catch(PDOException $e){
        echo "erreur lors de la connexion : " .$e->getMessage();
        $pdo = null;
    }
    /*
$moniteurs = [
    // --- LES 5 MONITEURS ---
    [
        "nom" => "Megam",
        "prenom" => "Sorelle",
        "contact" => "655555555",
        "email" => "sorelle@mail.com",
        "mdp" => "Sorelle@1238",
        "isAdmin" => 0,
        "sexe" => "F"
    ],
    [
        "nom" => "TABOUE",
        "prenom" => "Dany",
        "contact" => "677777777",
        "email" => "dany@mail.com",
        "mdp" => "Dany@1237",
        "isAdmin" => 0,
        "sexe" => "M"
    ],
    [
        "nom" => "Tchana",
        "prenom" => "Odile",
        "contact" => "699999999",
        "email" => "odile@mail.com",
        "mdp" => "Odile@1236",
        "isAdmin" => 0,
        "sexe" => "F"
    ],
    [
        "nom" => "DJEUDJI",
        "prenom" => "Lucres",
        "contact" => "688888888",
        "email" => "lucres@mail.com",
        "mdp" => "Lucres@1235",
        "isAdmin" => 0,
        "sexe" => "F"
    ],
    [
        "nom" => "NGUANTCHOU",
        "prenom" => "Uriel",
        "contact" => "666666666",
        "email" => "uriel@mail.com",
        "mdp" => "Uriel@1234",
        "isAdmin" => 0,
        "sexe" => "M"
    ],
    // --- LES 2 ADMINISTRATEURS ---
    [
        "nom" => "Chakoualeu",
        "prenom" => "Arthur",
        "contact" => "655555555",
        "email" => "test@mail.com",
        "mdp" => "admin2026",
        "isAdmin" => 1,
        "sexe" => "M"
    ],
    [
        "nom" => "Flore",
        "prenom" => "Herco",
        "contact" => "611111111",
        "email" => "flore@mail.com",
        "mdp" => "admin2026",
        "isAdmin" => 1,
        "sexe" => "F"
    ]
];

// Requête mise à jour avec les colonnes 'isAdmin' et 'sexe' de votre structure SQL
$query = $pdo->prepare("
    INSERT INTO moniteurs (nom, prenom, mdp, contact, email, isAdmin, sexe)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$compteur = 0;

foreach ($moniteurs as $m) {
    // Génération du hash sécurisé propre à chaque mot de passe
    $mdpHash = password_hash($m['mdp'], PASSWORD_DEFAULT);

    // Exécution de la requête avec l'état administrateur (0 ou 1) et le sexe
    $succes = $query->execute([
        $m['nom'],
        $m['prenom'],
        $mdpHash,
        $m['contact'],
        $m['email'],
        $m['isAdmin'],
        $m['sexe']
    ]);

    if ($succes) {
        $compteur++;
        $statut = $m['isAdmin'] === 1 ? "[ADMIN]" : "[MONITEUR]";
        echo "$statut Inséré : " . htmlspecialchars($m['prenom'] . " " . $m['nom']) . "<br>";
    } else {
        echo "Erreur d'insertion pour : " . htmlspecialchars($m['prenom'] . " " . $m['nom']) . "<br>";
    }
}

echo "<br><strong>Opération terminée. Total inséré : $compteur / " . count($moniteurs) . "</strong>";
*/
?>
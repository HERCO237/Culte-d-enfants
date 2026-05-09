<?php
    $dsn = "mysql:host=localhost;port=3307;dbname=inscription_ceap";
    
    try{
        $pdo = new PDO($dsn,"root","So_lo@.12");
      // echo 'Merci pour la connexion';
    }catch(PDOException $e){
        echo "erreur lors de la connexion : " .$e->getMessage();
        $pdo = null;
    }

 /*   $nom = "Chakoualeu";
$prenom = "Arthur";
$contact = "655555555";
$email = "test@mail.com";

// mot de passe en clair
$mdp = "123";

// hash sécurisé
$mdpHash = password_hash($mdp, PASSWORD_DEFAULT);

$query = $pdo->prepare("
    INSERT INTO moniteurs (nom, prenom, mdp, contact, email)
    VALUES (?, ?, ?, ?, ?)
");

$query->execute([
    $nom,
    $prenom,
    $mdpHash,
    $contact,
    $email
]);
*/
?>
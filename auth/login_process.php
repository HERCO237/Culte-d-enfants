<?php
    session_start();
    include '../config/database.php';
    include '../config/function.php';

    if(isset($_POST["login"]) || $_SERVER["REQUEST_METHOD"] === "POST"){
        $nom = htmlspecialchars(trim($_POST["nom"]));
        $mdp = htmlspecialchars(trim($_POST["mdp"]));

        if(empty($nom) || empty($mdp)){
            $_SESSION["message"] = "Veillez remplir tous les champs";
            header("Location: login.php");
            exit();
        }
            $user = connexion($pdo,$nom, $mdp);

        if($user){

            if(!password_verify($mdp,$user["mdp"])){

                $_SESSION["message"] = "Vos informations son incorrectes";
                header("Location: login.php");
                exit();

            } else {

                 $_SESSION["id"] = $user["id"];
                 $_SESSION["nom"] = $user["nom"];
                 $_SESSION["prenom"] = $user["prenom"];
                 
                 $sqlUpdate = $pdo->prepare("UPDATE moniteurs 
                    set date_connexion = CURRENT_TIMESTAMP  
                    WHERE id = ?");
                 $sqlUpdate->execute([$_SESSION["id"]]);

                $_SESSION["connexion"] = $user["date_connexion"];

                header("Location: ../index.php");
                exit();
            }
        }else{
            $_SESSION["message"] = "Ce compte n'existe pas";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION["message"] = "Ce compte n'existe pas";
        header("Location: login.php");
         exit();
    }



?>
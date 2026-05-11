<?php 
session_start();
?><!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>EEC - RSC2 - DC1CE</title>
    <link rel="stylesheet" href="../style/style.css">
  </head>

<body class="login-page">

<form class="login-container" action="login_process.php" method="post">
    <img src="../images/logo.webp" alt="Logo Herco Flore" class="logo">

    <h2>Connexion moniteurs</h2>
    <?php 
        if(isset($_SESSION["message"])){
            echo $_SESSION["message"];
            unset($_SESSION["message"]);
        }
    ?>

    <input type="text"name="nom" id="username" placeholder="Nom d'utilisateur">
    <input type="password" name="mdp" id="password" placeholder="Mot de passe">
    
    <button class="btn-add" name="login" onclick="">Se connecter</button>
</form>

<script>
 /*  
 function login() {
  let user = document.getElementById("username").value;
    let pass = document.getElementById("password").value;

    if(user === "admin" && pass === "1234") {
        localStorage.setItem("auth", "true");
        window.location.href = "dashboard.html";
    } else {
        alert("Identifiants incorrects !");
    }
      
}
  */
</script>

</body>
</html>
<?php 
    if(isset($_POST['username']) && isset($_POST['password'])) {
        $username = htmlspecialchars($_POST['username']);
        $password = htmlspecialchars($_POST['password']);

        // Connexion à la base de données
        require_once 'connexion-bdd.php';

        // Préparation de la requête pour récupérer l'utilisateur
        $stmt = $pdo->prepare("INSERT INTO utilisateur (identifiant, mdp_hash) VALUES (:username, :password)");
        $stmt->execute(['username' => $username, 'password' => password_hash($password, PASSWORD_DEFAULT)]);
        $user = $stmt->fetch();
        header('Location: index.php');
        exit();
    }

?>
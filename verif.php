<?php
// Vérification des identifiants de connexion

if ($_POST['username'] && $_POST['password']) {
    $usrname  = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Connexion à la base de données
    require_once 'connexion-bdd.php';

    // Préparation de la requête pour récupérer l'utilisateur
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $usrname]);
    $user = $stmt->fetch();

    // Vérification du mot de passe
    if ($user && password_verify(password_hash($password, PASSWORD_DEFAULT), $user['mdp_hash'])){

        // Connexion réussie, démarrage de la session
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['identifiant'];
        header('Location: index.php');
        exit();
    } else {
        // Identifiants incorrects
        echo "<script>console.log('Nom d'utilisateur ou mot de passe incorrect.');</script>";
    }
}
?>
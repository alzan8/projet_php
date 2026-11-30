<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <a href="../todo-list/index.php">Acceuil</a>
            <a href="../liste.php">Liste</a>
            <p>Connecté <?php echo $_SESSION['username'] /*?? header('Location: ../acceuil.php');*/ ?> !</p>
            <a href="../acceuil.php">Déconnexion</a>
        </header>
    </body>
</html>
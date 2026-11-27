<!DOCTYPE html>
<html lang ="fr"> 
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page d'accueil</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <?php include 'include/menu.php'; ?>
        </header>
        <main>
            <h1>Inscription</h1>
            <form action="insc_bd.php" method="post">
                <label for="username">Nom d'utilisateur :</label>
                <input type="text" id="username" name="username" required><br><br>

                <label for="password">Mot de passe(8 caractères minimum) :</label>
                <input type="password" id="password" name="password" required><br><br>

                <input type="submit" value="Créer un compte">
            </form>
        </main>
        <footer>
            <p>&copy; ToDo List – projet PHP, BTS SIO SLAM</p>
        </footer>
    </body>
</html>

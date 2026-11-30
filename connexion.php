<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Page d'accueil</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <header>
            <?php include 'include/menu_deco.php'; ?>
        </header>
        <main>
            <h1>Connexion</h1>
            <form action="connexion-bdd.php" method="post">
                <label for="username">Nom d'utilisateur :</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required><br><br>

                <input type="submit" value="Se connecter">
            </form>
        </main>
        <footer>
            <?php include 'include/footer.php'; ?>
        </footer>
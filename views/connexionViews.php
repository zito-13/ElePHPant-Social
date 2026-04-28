<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription</title>
    <link rel="stylesheet" href="/style/connexion.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Climate+Crisis:YEAR@1979&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
    </style>
</head>

<body>
    <header>
        <h1>ElePHPant Social</h1>
        <h2></h2>

    </header>
    <main id="login">
        <section>
            <form method="post" action="/connexion">
                <h2>Connexion</h2>
                <div>
                    <label for="email">Email :</label>
                    <input type="text" id="email" name="email">
                </div>
                <div>
                    <label for="password">Password :</label>
                    <input type="password" id="password" name="password">
                </div>
                <button>Valider</button>
            </form>

        </section>

        <p> Créer un compte , cliquez <a href="./inscription"> ICI</a> .</p>
        <?php if (!empty($error)): ?>
            <p style="color:darkred;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

    </main>
</body>

</html>
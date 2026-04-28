<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>inscription</title>
    <link rel="stylesheet" href="/style/inscription.css">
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
    <main id="inscription">
        <section>

            <h2>inscription</h2>

            <form method="post">
                <div>
                    <label for="firstName">Pseudo:</label>
                    <input type="text" id="firstName" name="firstName">
                </div>
                <div>
                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email">
                </div>
                <div>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password">
                </div>
                <button>Valider</button>

            </form>

        </section>
        <p> Déja un compte , cliquez <a href="./connexion"> ICI</a> .</p>

    </main>
</body>

</html>
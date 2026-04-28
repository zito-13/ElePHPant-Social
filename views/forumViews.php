<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=*, initial-scale=1.0">
    <title>forum</title>
    <link rel="stylesheet" href="/style/forum.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Climate+Crisis:YEAR@1979&display=swap');
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap');
    </style>
    
</head>

<body>
    
    <header>
        <h1>ElePHPant Social</h1>
        <!-- debug utilisateur connecté -->
        <!-- <?php var_dump($_SESSION); ?> -->
        <a href="./connexion">Deconnexion</a>
    </header>
    <main>
        
        <h2 id="titre2">publications</h2>
        <section id="zonepublication">
            <?php foreach ($posts as $post) : ?>
                <div class="publication">
                    

                    <?php if (isset($_GET['edit']) && $_GET['edit'] == $post['id']) : ?>


                        <form method="post" action="/edit" id="edit">
                            <input type="hidden" name="id" value="<?= $post['id'] ?>">

                            <input type="text" name="titre" value="<?= htmlspecialchars($post['titre']) ?>">

                            <textarea name="message"><?= htmlspecialchars($post['message']) ?></textarea>

                            <button type="submit">Enregistrer</button>
                            <a href="/forum">Annuler</a>
                        </form>

                    <?php else : ?>

                        <div class="publicationbox">
                            <h2><?= htmlspecialchars($post['titre'] ?? '') ?></h2>
                            <p><?= htmlspecialchars($post['message'] ?? '') ?></p>
                            <small>publié par : <?= htmlspecialchars($post['firstName'] ?? '') ?></small>
                            <small><?= htmlspecialchars($post['created_at'] ?? '') ?></small>

                            <?php
                            $counts = ['like' => 0, 'dislike' => 0];
                            $userAction = null;
                            try {
                                $rows = ReactionRepositorie::getCounts($post['id']);
                                foreach ($rows as $row) {
                                    $counts[$row['action']] = $row['total'];
                                }
                                if (isset($_SESSION['userid'])) {
                                    $reaction = ReactionRepositorie::getReaction($post['id'], $_SESSION['userid']);
                                    $userAction = $reaction['action'] ?? null;
                                }
                            } catch (Exception $e) {
                                echo '<p style="color:red">Erreur : ' . $e->getMessage() . '</p>';
                            }
                            ?>

                            <div class="reactions">
                                <form method="post" action="/react">
                                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                    <input type="hidden" name="action" value="like">
                                    <button type="submit" class="btn-like <?= $userAction === 'like' ? 'active' : '' ?>">
                                        👍 <?= $counts['like'] ?>
                                    </button>
                                </form>
                                <form method="post" action="/react">
                                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                    <input type="hidden" name="action" value="dislike">
                                    <button type="submit" class="btn-dislike <?= $userAction === 'dislike' ? 'active' : '' ?>">
                                        👎 <?= $counts['dislike'] ?>
                                    </button>
                                </form>
                            </div>

                            <div id="button">
                                <?php if (isset($_SESSION['userid']) && $post['user_id'] == $_SESSION['userid']) : ?>
                                    <a id="modifier" href="/forum?edit=<?= $post['id'] ?>">Modifier</a>
                                    <a id="supprimer" href="/delete?id=<?= $post['id'] ?>">Supprimer</a>
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            <?php endforeach; ?>


        </section>
        <form method="post" action="/post">
            <h2>Crée un Post :</h2>
            <section>
                <div>
                    <label for="titre">Titre:</label>
                    <input type="text" id="titre" name="titre">
                </div>
                <div>
                    <textarea type="text" id="message" name="message"> </textarea>
                </div>
                <button>Publier</button>
            </section>

        </form>

    </main>


</body>

</html>
<?php
class PostController extends Controller
{
    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {

            $titre = trim($_POST["titre"]);
            $message = trim($_POST["message"]);

            if (!empty($titre) && !empty($message)) {

                $post = new Post($titre, $message);
                Post::create($post);
            }

            header("Location: /forum");
            exit;
        }

        
        $posts = PostRepositorie::getAll();

      
        require_once "../views/forumViews.php";
    }
}
  

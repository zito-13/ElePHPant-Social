<?php
class ReactController extends Controller {

   public function index() {

    if (!isset($_SESSION['userid'])) { 
        header('Location: /connexion');
        exit;
    }

    $action = $_POST['action'] ?? '';
    if (!in_array($action, ['like', 'dislike'])) {
        header('Location: /forum');
        exit;
    }

    $post_id = intval($_POST['post_id']);
    $user_id = $_SESSION['userid']; 

    $existing = ReactionRepositorie::getReaction($post_id, $user_id);

    if ($existing) {
        if ($existing['action'] === $action) {
            ReactionRepositorie::delete($post_id, $user_id);
        } else {
            ReactionRepositorie::update($post_id, $user_id, $action);
        }
    } else {
        ReactionRepositorie::add($post_id, $user_id, $action);
    }

    header('Location: /forum');
    exit;
}
}
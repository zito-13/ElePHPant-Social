<?php
class ForumController extends Controller{
 
public function index(): void {
    
    $posts = Post::getAll();
    require_once "../views/forumViews.php";
}
}
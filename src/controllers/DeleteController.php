<?php

class DeleteController
{
    public function index()
    {

        if (isset($_GET['id'])) {

            $postId = intval($_GET['id']);

            Post::delete($postId);

            header("Location: /post");
            exit;
        }
    }
}

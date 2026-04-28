<?php
class EditController extends Controller
{
    public function index()
    {
       
        if (!isset($_POST['id'], $_POST['titre'], $_POST['message'])) {
            
            header("Location: /forum");
            exit;
        }

        $id = $_POST['id'];
        $titre = $_POST['titre'];
        $message = $_POST['message'];

        PostRepositorie::update($id, $titre, $message);

        header("Location: /forum");
        exit;
    }
}


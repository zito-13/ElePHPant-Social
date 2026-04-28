<?php

class InscriptionController extends Controller
{


    public function index(): void
    {

        if (isset($_POST["firstName"])  && isset($_POST["email"]) && isset($_POST["password"])) {
            $firstName = htmlspecialchars($_POST["firstName"]);
            $email =  htmlspecialchars($_POST['email']);
            $password = $_POST['password'];

            $user = new User($firstName,$email,$password);
            User::CreateUsers($user);

            header('Location: /connexion');
        }
        require_once "../views/inscriptionViews.php";
    }
}

<?php

class ConnexionController extends Controller
{

    public function index(): void
    {
        if (isset($_POST["email"]) && isset($_POST["password"])) {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $userdata = User::getUser($email);

            if (!empty($userdata) && password_verify($password, $userdata["password"])) {

                $_SESSION["userid"] = $userdata["id"];
                header("Location: /forum");
                exit;
            }
        }
        if (isset($_GET['logout'])) {
            $_SESSION = [];
            session_destroy();
            header('Location: /connexion');
            exit;
        }
        require_once "../views/connexionViews.php";
    }
}

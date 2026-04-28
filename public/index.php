<?php

session_start();
require_once "../src/models/Bdd.php";
require_once "../core/Router.php";

//repositories
require_once "../src/models/repositories/UserRepositorie.php";
require_once "../src/models/repositories/PostRepositorie.php";
require_once "../src/models/repositories/ReactionRepositorie.php";

//modeles
require_once "../src/models/User.php";
require_once "../src/models/Post.php";

//controller
require_once "../src/controllers/Controller.php";
require_once "../src/controllers/InscriptionController.php";
require_once "../src/controllers/MainController.php";
require_once "../src/controllers/ConnexionController.php";
require_once "../src/controllers/ForumController.php";
require_once "../src/controllers/PostController.php";
require_once "../src/controllers/DeleteController.php";
require_once "../src/controllers/EditController.php";
require_once "../src/controllers/ReactController.php";
$router = new Router();
$router->start();
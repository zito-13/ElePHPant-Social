<?php

abstract class UserRepositorie extends Bdd
{


    private static function request($request)
    {
        $result = self::getInstance()->query($request);
        return $result;
    }

    public static function CreateUsers(User $user)
    {
        $fn = $user->getName();
        $em = $user->getEmail();
        $pw = $user->getPassword();

        $Sql = "INSERT INTO users (firstName, email, password) VALUES ('$fn','$em','$pw')";

        return self::request($Sql);
    }
    public static function getUser(string $email)
    {
        $pdo = self::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);

        
    }
}

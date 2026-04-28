<?php

class Bdd
{
    private static $instance;

    public static function getInstance()
    {
        if (self::$instance == null) {
            try {
                self::$instance = new PDO("mysql:host=localhost;dbname=elephpant_social;charset=utf8", "root", "");
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (\Throwable $e) {
                echo "Erreur BDD : " . $e->getMessage();
                die;
            }
        }
        return self::$instance;
    }

    public static function disconnect()
    {
        self::$instance = null;
    }
}

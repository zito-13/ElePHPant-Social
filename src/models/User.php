<?php

class User extends UserRepositorie
{

    private int $id;
    private string $name;
    private string $email;
    private string $password;

    public function __construct(string $_name, string $_email, string $_password, ?int $_id = 0)
    {
        $this->id = $_id;
        $this->name = $_name;
        $this->email = $_email;
        $this->password =  password_hash($_password, PASSWORD_DEFAULT); 
    }

    public function getName()
    {
        return $this->name;
    }
    public function setName($_name)
    {
        $this->name = $_name;
    }
    
    public function getId()
    {
        return $this->id;
    }

    public function setId($_id)
    {
        $this->id = $_id;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function setEmail($_email)
    {
        $this->email = $_email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword($_password)
    {
        $this->password = password_hash($_password, PASSWORD_DEFAULT);
    }
}
   
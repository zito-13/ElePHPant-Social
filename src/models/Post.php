<?php
class Post extends PostRepositorie {
    public string $titre;
    public string $message;

    public function __construct(string $_titre, string $_message) {
        $this->titre = $_titre;
        $this->message = $_message;
    }

    public function getTitre()
    {
        return $this->titre;
    }
    public function setTitre($_titre)
    {
        $this->titre = $_titre;
    }
     public function getMessage()
    {
        return $this->message;
    }
    public function setMessage($_message)
    {
        $this->message = $_message;
    }

}

<?php

Interface cri{
   public function loup():string;
}

class bddConnection{

    private string $pass;
    private string $host;
    private string $user;
    private string $bdd;

    public function __construct(string $bdd, string $host, string $user, string $pass){
        $this->bdd = $bdd;
        $this->host = $host;
        $this->user = $user;
        $this->pass = $pass;
    }

  

    public function connexion():PDO|string{
       try {
            return new PDO("mysql:host=".$this->host.";dbname=".$this->bdd, $this->user, $this->pass);
        } catch (PDOException $e) {
            echo 'probleme....';
        }
    }


}





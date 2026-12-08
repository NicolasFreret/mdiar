<?php

Interface cri{
   public function loup():string;
}

class bddConnection implements cri{

    private string $bdd;
    private string $host;
    private string $user;
    private string $bddName;

    public function __construct(){
        
    }

    public function loup():string {
        return 'ldkslkdsl';
    }
  

    public function connexion():PDO|string{
       try {
            return new PDO('mysql:host=localhost;dbname=test', $user, $pass);
        } catch (PDOException $e) {
            echo 'probleme....';
        }
    }


}



$class = new bddConnection();

<?php

Interface cri{
   public function loup():string;
}

class bddConnection{

    private string $bdd;
    private string $host;
    private string $user;
    private string $bddName;

    public function __construct(){
        
    }

  

    public function connexion():PDO|string{
       try {
            return new PDO('mysql:host=localhost;dbname=test', $user, $pass);
        } catch (PDOException $e) {
            echo 'probleme....';
        }
    }


}



class coucou extends bddConnection{
    public function loup(){
        return 'lkjlkljlj';
    }
}

$class = new coucou();
echo $class->test;
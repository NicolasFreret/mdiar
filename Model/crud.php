<?php
require 'bddConnection.php';

class crud{

    static private function connect(){
        $bdd = new bddConnection("mdiar", "62.171.190.162:8632","mdiar_123456", "KjmpCpuS7siyMZ/q");
        return $bdd->connexion();
    }



    public function login(string $email, string $mdp){
        $pdo = $this->connect();
        $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email AND mot_de_passe = :mdp');
        $stmt->execute(['email' => $email, 'mdp'=> $mdp]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}


// for ($i=1; $i < count($users); $i++) { 
//     $user = $users[$i];
//     echo $user['prenom'].' '.$user['id'].'<br>';
// }

// foreach ($users as $key => $user) {
//     if($key > 0) echo $user['prenom'].' '.$user['id'].'<br>';
// }





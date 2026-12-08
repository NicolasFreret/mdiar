<?php
require 'bddConnection.php';

class crud{

    static private function connect(){
        $bdd = new bddConnection("mdiar", "62.171.190.162:8632","mdiar_123456", "KjmpCpuS7siyMZ/q");
        return $bdd->connexion();
    }



    public function login(){
        $pdo = $this->connect();
        $stmt = $pdo->query('SELECT * FROM utilisateurs');
        //$stmt->execute(['id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
$crud = new crud();
$users = $crud->login();

for ($i=1; $i < count($users); $i++) { 
    $user = $users[$i];
    echo $user['prenom'].' '.$user['id'].'<br>';
}

// foreach ($users as $key => $user) {
//     if($key > 0) echo $user['prenom'].' '.$user['id'].'<br>';
// }





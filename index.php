<?php
session_start();
  if($_POST){
    
    require 'Model/crud.php';
    $crud = new crud();
    $user = $crud->login(htmlspecialchars($_POST['email']), htmlentities($_POST['pwd']));
    
    if(count($user)!= 0 && !isset($_SESSION['user'])){
        $_SESSION['user'] = $user;
    }
  }

  $form = '
            <form action="" method="POST">
            <video loop autoplay muted src="/mdiar/assets/video/bg.mp4" fetchpriority="high"></video>
              <div class="fieldContainer">
                <h1>Connexion</h1>
                <input type="email" name="email" required> <br>
                <input type="password" name="pwd" required> <br>
                <button>Se connecter</button>
               </div> 
            </form>';

  if(isset($_SESSION['user'])){
    $form = "tu es connecté.e ".$_SESSION['user'][0]['prenom'];
  }
  

  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coucou</title>
    <link rel='stylesheet' href='/mdiar/assets/css/style.css'  />
</head>
<body>
    

    <?= $form ?>

</body>
</html>



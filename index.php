<?php
session_start();
  if($_POST){
    
    require 'Model/crud.php';
    $crud = new crud();
    $user = $crud->login(htmlspecialchars($_POST['email']), htmlentities($_POST['pwd']));
    
    if(count($user)!= 0 && !isset($_SESSION['user'])){
        $_SESSION['user'] = $user;
    }else{
        header('location: http://127.0.0.1/mdiar/?error=credentials');
    }
  }

  if( isset($_GET['logout']) && isset($_SESSION['user']) ){
    unset($_SESSION['user']);
  }

  $error = '';
  if( isset($_GET['error']) ) $error = '<p class="error">Vos identifiants sont faux</p>';

  $form = '
            <form action="" method="POST">
            
              <div class="fieldContainer">
                <h1>Connexion</h1>
                <label for="email">Email</label>
                <input placeholder="Ton email...." type="email" name="email" required> <br>
                <label for="pwd">Mot de passe</label>
                <input placeholder="Ton mot de passe...." type="password" name="pwd" required> <br>
                <button>Se connecter</button>
                '.$error.'
               </div> 
            </form>';

  if(isset($_SESSION['user'])){
    $form = "<p class='connected'>
                tu es connecté.e ".$_SESSION['user'][0]['prenom']."
                <a href='http://127.0.0.1/mdiar/?logout'>Déconnexion</a>
            </p>";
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
    

    <section class="bg-video">
        <video poster="/mdiar/assets/img/festival-hero.webp" loop autoplay muted src="https://www.festivalbeauregard.com/media/video-beauregard-hero.mp4" fetchpriority="high"></video>
        <?= $form ?>
    </section>

    

</body>
</html>



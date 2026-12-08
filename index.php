<?php
  if($_POST){
    require 'Model/crud.php';
    $crud = new crud();
    $user = $crud->login(htmlspecialchars($_POST['email']), htmlentities($_POST['pwd']));
    
    if(count($user)!= 0){
        print_r($user);
    }
  }
  
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coucou</title>

</head>
<body>
    <!-- <form action="">
        <input value="Joe" disabled type="text" name="coucou"> <br>
        <input required placeholder="Votre mdp" type="password" name="pwd"> <br>
        <input placeholder="ton email" type="email" name="email"> <br>
        <input placeholder="number" type="number" name="tel">
        <p>Celib <input checked value="celib" type="radio" name="status"></p>
        <p>pacse <input value="pasce" type="radio" name="status"></p>
        <p>Marié <input value="marie" type="radio" name="status"></p>
        <p>Lundi: <input value="monday" type="checkbox" name="day[]"></p>
        <p>Mar: <input value="tues" type="checkbox" name="day[]"></p>
        <p>Mer: <input value="wed" type="checkbox" name="day[]"></p>
        <p>Jeu: <input value="thu" type="checkbox" name="day[]"></p>
        <p>Ven: <input value="fri" type="checkbox" name="day[]"></p>
        <input min="2026-12-07" type="date" name="date">
        <select required name="options">
            <option value="">Choisissez un otpion</option>
            <option value="1">Opt2</option>
            <option selected value="2">Opt3</option>
            <option value="3">Opt4</option>
        </select>
        <textarea name="msg"></textarea>
        <input type="submit">
    </form> -->
    <form action="" method="POST">
        <input type="email" name="email" required> <br>
        <input type="password" name="pwd" required> <br>
        <button>Se connecter</button>
    </form>

</body>
</html>



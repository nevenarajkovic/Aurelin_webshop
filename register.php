<?php

    require_once "Models/User.php";

    $name = $_POST['name'] ?? null;
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  
  
    if (!isset($name) || empty($name)) {
        die("Niste prosledili name");
    }
    if (!isset($email) || empty($email)) {
        die("Niste prosledili email");
    }
    if (!isset($password) || empty($password)) {
        die("Niste prosledili lozinku");
    }

     
        $newUser = new Users(); 
        $newUser->register($name, $email, $password);
    
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurelin</title>
</head>
<body>
    
    <form  method="POST" action="register.php">
        <input type="text" name="name" placeholder="Ime">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Lozinka" required>
        <button type="submit">Registruj se</button>
    </form>
</body>
</html>
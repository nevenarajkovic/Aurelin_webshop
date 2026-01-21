<?php
require_once "Models/User.php";

$user = new Users();



if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    $user->logout();
    echo "<p>Uspesno ste se odjavili.</p>";
    echo '<a href="index.php"><button>Vratite se na pocetnu stranicu</button></a>';
    exit;
}

if ($user->checkSession()) {
    echo "<p>Dobrodošli, " . htmlspecialchars($_SESSION['user_name']) . "!</p>";
   
    echo '<a href="? action=logout">Odjavite se</a>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    if (!empty($email) && !empty($password)) {
        $result = $user->login($email, $password);

        if ($result == true) {
            header("Location: log_in.php");
            exit;
        } else {
            echo $result;
        }
    } else {
       echo "Molimo Vas da popunite sva polja!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logovanje</title>
</head>
<body>
    <p>Ulogujte se.</p>
    <form method="POST" action="log_in.php">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Lozinka" required>
        <button type="submit">Prijavi se</button>
    </form>
   
</body>
</html>

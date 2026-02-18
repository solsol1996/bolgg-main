<?php
session_start();
// połączenie z bazą danych
$condom = mysqli_connect("localhost", "root", "", "blog");
if($condom->errno){
    echo "nie udało sie połoczyć się z bazą danych😢😢😢😢";
    exit;
} else{                                                                         
    echo "podłaczono udało się wow!😂😂😂";
}


// pobranie danych z formularza
$username = $_POST["new-username"];
$pass = $_POST["new-password"];
$rePass = $_POST["new-re-password"];



// sprawdzenie czy hasła są takie same
if($pass == $rePass){
    $_SESSION["msg"] = "Hasło są takie same";
// dodanie użytkownika do bazy
    $sql = "INSERT INTO `users` (`id`, `login`, `password`, `nickname`) VALUES (NULL, '$username', '$pass', 'user".time()."')";
    mysqli_query($condom, $sql);

} else{
    $_SESSION["msg"] = "Podano różne hasła😢😢😢😢😢😢";
}

// zamknięcie połączenia
header("Location: index.php");

$condom->close();






?>
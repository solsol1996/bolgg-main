<?php
session_start();

$condom = mysqli_connect("localhost", "root", "", "blog");
if($condom->errno){
    echo "nie udało sie połoczyć się z bazą danych😢😢😢😢";
    exit;
} else{                                                                         
    echo "podłaczono udało się wow!😂😂😂";
}


$username = $_POST["new-username"];
$pass = $_POST["new-password"];
$rePass = $_POST["new-re-password"];




if($pass == $rePass){
    $_SESSION["msg"] = "Hasło są takie same";

    $sql = "INSERT INTO `users` (`id`, `login`, `password`, `nickname`) VALUES (NULL, '$username', '$pass', 'user".time()."')";
    mysqli_query($condom, $sql);

} else{
    $_SESSION["msg"] = "Podano różne hasła😢😢😢😢😢😢";
}
header("Location: index.php");

$condom->close();






?>
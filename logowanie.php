<?php
session_start();
require_once("./connect.php"); // połączenie z bazą

// pobranie danych z formularza
$username = $_POST["username"];
$pass = $_POST["password"];

$sql = "SELECT * FROM users WHERE login='$username' AND password='$pass'";

// sprawdzenie czy znaleziono użytkownika
$result = mysqli_query($condom, $sql);

if(!mysqli_num_rows($result)){
    $_SESSION["msg"] = "Podano nieprawidłowe dane. <br> Nie przejdziesz dalej!😂😂😂😂😂😂😂😂😂😂😂😂😂"; // komunikat błędu
    header("Location: index.php");
}else{
    header("Location: blog-article.html");
}

?>
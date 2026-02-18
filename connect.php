<?php
// połączenie z bazą danych
$condom = mysqli_connect("localhost", "root", "", "blog");
if($condom->errno){
    echo "nie udało sie połoczyć się z bazą danych😢😢😢😢";
    exit;
} else{
    echo "podłaczono udało się wow!😂😂😂";
}
?>
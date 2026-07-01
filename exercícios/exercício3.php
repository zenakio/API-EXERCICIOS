<?php
$nota1 = 5;
$nota2 = 6;
$nota3 = 8.5;
$media = ($nota1+$nota2+$nota3)/3;

if($media >= 7) {
    echo "Sua média é <b>".$media."</b>, portando: <b>Aprovado.</b>";
} elseif ($media < 7 && $media >= 5){
 echo "Sua média é <b>".$media."</b>, portando: <b>Recuperção.</b>";
} else {
    echo "Sua média é <b>".$media."</b>, portando: <b>aprovado.</b>";
}

?>
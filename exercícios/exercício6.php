<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de maior idade</title>
</head>
<body>
    <form method="POST">
       <label for="anoNascimento">Ano de nascimento</label>
       <input type="date" id="anoNascimento" name="anoNascimento">
       <input type="submit" value="Enviar">
    </form>
    
</body>
</html>

<?php
    if(isset($_POST['anoNascimento']) && $_POST['anoNascimento'] != "") {
       $nascimento = strtotime($_POST['anoNascimento']);
       $anoNascimento = date("Y", $nascimento);
       $anoAtual = date("Y");

         $idade = $anoAtual - $anoNascimento;
         echo "Você tem <b>".$idade."</b> anos, portanto: ";
         if($idade >= 18) {
            echo "<b>Maior de idade.</b>";
         } else {
            echo "<b>Menor de idade.</b>";
         }
    }
?>
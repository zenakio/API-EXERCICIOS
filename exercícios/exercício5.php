<!DOCTYPE html>
<html lang="pt_BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="GET">
        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome">
        <input type="submit" value="Enviar">
    </form>
    
</body>
</html>

<?php
if(isset($_GET['nome']) && $_GET['nome'] != "") {
    $nome = $_GET['nome'];
    echo "Bem vindo(a) <b>".$nome."</b>";
} else {
    echo "Bem vindo(a) <b>Visitante</b>";
}

?>
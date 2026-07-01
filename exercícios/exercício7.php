<?php
if ($_POST) {
    $numero = $_POST['numero'];
    $tipo = $_POST['tipo'];
    
    if ($tipo == 'celsius') {
        $resultado = ($numero * 9 / 5) + 32;
        echo "<p>$numero °C = $resultado °F</p>";
    }
    
    if ($tipo == 'fahrenheit') {
        $resultado = ($numero - 32) * 5 / 9;
        echo "<p>$numero °F = $resultado °C</p>";
    }
}
?>

<h1>Conversor de Temperatura</h1>

<form method="POST">
    <label>Digite um número:</label>
    <input type="number" name="numero" step="0.01" required>
    
    <br><br>
    
    <label>Escolha a conversão:</label><br>
    <input type="radio" name="tipo" value="celsius"> Celsius para Fahrenheit
    <input type="radio" name="tipo" value="fahrenheit"> Fahrenheit para Celsius
    
    <br><br>
    
    <button type="submit">Converter</button>
</form>

<?php
$valor = $_POST["valor"];

$dolar = 5.10;
$euro  = 5.55;
$libra = 6.40;

echo "<br>Dolares: " . number_format($valor / $dolar, 2);
echo "<br>Euros: " . number_format($valor / $euro, 2);
echo "<br>Libras: " . number_format($valor / $libra, 2);
?>
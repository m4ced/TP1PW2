<?php
$peso = $_POST["peso"];
$altura = $_POST["altura"];

$imc = $peso / ($altura * $altura);

if($imc < 18.5){
    $sit = "Abaixo do peso";
} elseif($imc < 25){
    $sit = "Peso normal";
} elseif($imc < 30){
    $sit = "Sobrepeso";
} else {
    $sit = "Obesidade";
}

echo "Seu IMC e: " . number_format($imc,2);
echo "<br>Situacao: $sit";
?>
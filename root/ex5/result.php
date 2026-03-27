<?php
$bruto = $_POST["bruto"];
$minimo = 1412 * 2;  

if($bruto <= $minimo){
    $desconto = $bruto * 0.08;
} else {
    $desconto = $bruto * 0.10;
}

$liquido = $bruto - $desconto;

echo "Salario liquido: R$ " . number_format($liquido, 2, ',', '.');
?>
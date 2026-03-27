<?php
$n1 = $_POST["nota1"];
$n2 = $_POST["nota2"];
$n3 = $_POST["nota3"];

$media = ($n1 + $n2 + $n3) / 3;

if($media < 5){
    $sit = "I";
} elseif($media < 7){
    $sit = "R";
} elseif($media < 9){
    $sit = "B";
} else {
    $sit = "MB";
}

echo "Media: " . number_format($media,2);
echo "Situacao: $sit";
?>
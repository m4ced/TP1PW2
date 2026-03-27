<?php
$nome = strtolower($_POST["nome"]);
$sobrenome = strtolower($_POST["sobrenome"]);

$email = "$nome.$sobrenome@cps.sp.gov.br";

echo "Seu email institucional e: $email";
?>
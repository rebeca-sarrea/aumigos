<?php

$conexao = mysqli_connect(

"localhost",

"root",    

"root",     

"veterinario"

);



if ($conexao-> connect_error) {
    die("Falha na conexão: " . $conexao->connect_error);
}
echo "Conectado com sucesso!";
?>
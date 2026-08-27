<?php
$conn = new mysqli("localhost", "root", "root", "veterinario");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $especie = $_POST['especie'] ?? '';
    $raca = $_POST['raca'] ?? '';
    $idade = $_POST['idade'] ?? '';
    $dono_id = $_POST['dono_id'] ?? '';

    $sql = "INSERT INTO animais (nome, especie, raca, idade, dono_id) 
            VALUES ('$nome', '$especie', '$raca', '$idade', '$dono_id')";

    if ($conn->query($sql) === TRUE) {
        echo "Animal cadastrado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Animais</title>
</head>
<body>
    <h2>Cadastro de Animal</h2>
    <form method="post">
        Nome do Pet: <input type="text" name="nome" required><br><br>
        Espécie: <input type="text" name="especie" required><br><br>
        Raça: <input type="text" name="raca" required><br><br>
        Idade: <input type="number" name="idade" required><br><br>
        Dono (ID do cliente): <input type="number" name="dono_id" required><br><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>

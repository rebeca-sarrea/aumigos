<?php
$conn = new mysqli("localhost", "root", "root", "veterinario");

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $endereco = $_POST['endereco'] ?? '';
    $telefone = $_POST['telefone'] ?? '';

    $sql = "INSERT INTO usuario (nome, email, endereco, telefone) 
            VALUES ('$nome', '$email', '$endereco', '$telefone')";

    if ($conn->query($sql) === TRUE) {
        echo "Cliente cadastrado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Clientes</title>
</head>
<body>
    <h2>Cadastro de Cliente</h2>
    <form method="post">
        Nome: <input type="text" name="nome" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Endereço: <input type="text" name="endereco" required><br><br>
        Telefone: <input type="text" name="telefone" required><br><br>
        <input type="submit" value="Cadastrar">
    </form>
</body>
</html>

<?php
require_once("../conex/conexao.php");

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM animais WHERE id=$id");
$animal = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $especie = $_POST['especie'];
    $raca = $_POST['raca'];
    $idade = $_POST['idade'];
    $dono_id = $_POST['dono_id'];

    $sql = "UPDATE animais 
            SET nome='$nome', especie='$especie', raca='$raca', idade='$idade', dono_id='$dono_id' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Animal atualizado com sucesso!";
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head><meta charset="UTF-8"><title>Editar Animal</title></head>
<body>
    <h2>Editar Animal</h2>
    <form method="post">
        Nome: <input type="text" name="nome" value="<?= $animal['nome'] ?>" required><br><br>
        Espécie: <input type="text" name="especie" value="<?= $animal['especie'] ?>" required><br><br>
        Raça: <input type="text" name="raca" value="<?= $animal['raca'] ?>" required><br><br>
        Idade: <input type="number" name="idade" value="<?= $animal['idade'] ?>" required><br><br>
        Dono (ID): <input type="number" name="dono_id" value="<?= $animal['dono_id'] ?>" required><br><br>
        <input type="submit" value="Salvar">
    </form>
</body>
</html>

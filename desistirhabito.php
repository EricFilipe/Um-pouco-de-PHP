<?php
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $bancoDeDados = "listaDeHabito";

    $conexao = new mysqli($servidor, $usuario, $senha, $bancoDeDados);

    if($conexao->connect_error) {
        die("Falha na conxao: " .$conexao->connect_error);
    }

    $id = $_GET["id"];

    $sql = "DELETE FROM habito WHERE id =" .$id;

    if(!($conexao->query($sql) === TRUE)) {
        die("Erro ao excluir: " .$conexao->error);
    }

    $conexao->close();

    header("Location: index.php");
?>
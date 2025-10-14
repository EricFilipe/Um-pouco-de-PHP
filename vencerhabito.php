<?php
    $servidor = "lcoalhost";
    $usuario = "root";
    $senha = "";
    $bancoDeDados = "listaDeHabito";

    $conexao = new mysqli($servidor, $usuario, $senha, $bancoDeDados);

    if ($conexao->connect_error) {
        die("Falha na conexao: " . $conexao->connect_error);
    }

    $id = $_GET["id"];

    $sql = "UPDATE habito SET hStatus = 'V' WHERE id =" .$id;

    if(!($conexao->query($sql) === TRUE)) {
        $conexao->close();
        die("Error ao atualizar: " .$conexao->error);
    }

    $conexao->close();

    header("Location: index.php");
?>
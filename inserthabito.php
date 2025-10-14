<?php
    $servidor = "localhost";
    $usuario = "root";
    $senha = "";
    $bancoDeDados = "listaDeHabito";

    $conexao = new mysqli($servidor, $usuario, $senha, $bancoDeDados);

    if ($conexao->connect_error) {
        die("A conxao falhou: " . $conxao->connect_error);
    }

    $nome = $_GET["nome"];

    $sql = "INSERT INTO habito(nome) VALUES ('$nome')";

    if(!($conexao->query($sql) === TRUE)) {
        $conexao->close();
        die("Error: " .$sql. "<br>" .$conexao->error);
    }

    $conexao->close();

    header("Location: index.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Habitos</title>
    <link rel="stylesheet" type="text/css" href="styles.css">
</head>
<body>
    <div class="center">
        <h1>Lista de Habitos</h1>
        <p>
            Cadastre aqui os hábitos que você tem que vencer
            para melhorar sua vida!
        </p>

        <?php
        
            $servidor = "localhost";
            $usuario = "root";
            $senha = "";
            $bancoDeDados = "listaDeHabito";

            $conexao = new mysqli($servidor, $usuario, $senha, $bancoDeDados);
            
            if ($conexao->connect_error) {
                die("Falha na conexao: " . $conexao->connect_error);
            }

            $sql = "SELECT id, nome FROM habito WHERE hStatus = 'A'";

            $resultado = $conexao->query($sql);
        ?>
            <?php
            if ($resultado->num_rows > 0) {
            ?>
                
                <br />
                <table class="center">
                    <tbody>
                        <?php
                            while($registro = $resultado->fetch_assoc()) {
                        ?>
                                
                                <tr>
                                    <td><?php echo $registro["nome"]; ?></td>
                                    <td><a href="vencerhabito.php?id=<?php echo $registro["id"]; ?>">Vencer</a></td>
                                    <td><a href="desistirhabito.php?id=<?php echo $registro["id"]; ?>">Desistir</a></td>
                                </tr>
                            <?php   
                            }
                            ?>
                    </tbody>
                </table>
                <p>Continue mudadndo sua vida!</p>
                <p>Cadastre mais hábitos!</p>
            <?php    
            } else {
            ?>
                
                    <p>Você não possui hábitos cadastrados!</p>
                    <p>Comece já a mudar sua vida!</p>
            <?php
            }
            

            $conexao->close();
            ?>

        

        <a href="novohabito.php">Cadastrar novo hábito</a>
        
    </div>
    
</body>
</html>
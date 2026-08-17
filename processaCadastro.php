<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Colaboradores - Lojas Brincos e Companhia</title>
    <style>
        /* O seu CSS lindo continua aqui igualzinho... */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #74b9ff, #a29bfe);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        #form-cadastro {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            width: 100%;
            max-width: 380px;
        }
        h2 {
            text-align: center;
            color: #2d3436;
            margin-top: 0;
        }
    </style>
</head>
<body> <!-- 1. INDIQUEI O INÍCIO DO CORPO -->

    <div id="form-cadastro"> <!-- 2. CRIEIE A CAIXINHA DO CARTÃO BRANCO -->
        <h2>Dados Confirmados</h2>
        
        <?php
        // 3. O SEU PROGRAMA PHP ENTRA AQUI PARA PREENCHER OS DADOS!
        $nomeCompleto = $_POST['nome1'];
        $idade        = $_POST['idade2'];
        $profissao    = $_POST['profissao3'];
        $salario      = $_POST['salario4'];
        $experiencia  = $_POST['experiencia5'];

        echo "<strong>Nome Completo:</strong> " . $nomeCompleto . "<br>";
        echo "<strong>Idade:</strong> " . $idade . "<br>";
        echo "<strong>Profissão:</strong> " . $profissao . "<br>";
        echo "<strong>Salário Pretendido:</strong> R$ " . $salario . "<br>";
        echo "<strong>Experiência Anterior:</strong> " . $experiencia . "<br>";

        echo "<br>";

        echo "Olá $nomeCompleto, seu perfil de $profissao foi enviado. Registramos sua experiência em: $experiencia.<br>";

        echo "<br>";

        echo "<a href='cadastro.html'>Voltar ao formulário</a>";
        ?>
        
    </div> <!-- FECHEI A CAIXINHA DO CARTÃO -->

</body> <!-- FECHEI O CORPO -->
</html>
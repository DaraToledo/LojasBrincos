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
            max-width: 450px; 
        }
        h2 {
            text-align: center;
            color: #2d3436;
            margin-top: 0;
        }
        .colaborador-card {
            border-bottom: 1px solid #eee;
            padding: 8px 0;
        }
        .colaborador-card:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

    <div id="form-cadastro">
        <h2>Equipe Atualizada</h2>
        
        <?php
        $novoNome        = $_POST['nome1'];
        $novaIdade       = $_POST['idade2'];
        $novaProfissao   = $_POST['profissao3'];
        $novoSalario     = $_POST['salario4'];
        $novaExperiencia = $_POST['experiencia5'];

        $equipeLojasBrincos = [
            [
                "nome" => "Ana Paula",
                "idade" => "25",
                "profissao" => "Designer de Brincos",
                "salario" => "2800.00",
                "experiencia" => "2 anos de experiência com folheados."
            ],
            [
                "nome" => "Carlos Eduardo",
                "idade" => "30",
                "profissao" => "Vendedor Líder",
                "salario" => "2100.00",
                "experiencia" => "Trabalhou em lojas de acessórios femininos."
            ]
        ];

        $equipeLojasBrincos[] = [
            "nome" => $novoNome,
            "idade" => $novaIdade,
            "profissao" => $novaProfissao,
            "salario" => $novoSalario,
            "experiencia" => $novaExperiencia
        ];

        function mostrarEquipeCompleta($lista) {
            foreach ($lista as $indice => $colaborador) {
                $numero = $indice + 1;
                echo "<div class='colaborador-card'>";
                echo "<strong>Colaborador #$numero:</strong><br>";
                echo "Nome: " . $colaborador['nome'] . "<br>";
                echo "Idade: " . $colaborador['idade'] . " anos<br>";
                echo "Profissão: " . $colaborador['profissao'] . "<br>";
                echo "Salário Pretendido: R$ " . $colaborador['salario'] . "<br>";
                echo "Experiência: " . $colaborador['experiencia'] . "<br>";
                echo "</div>";
                echo "<hr>";
            }
        }

        mostrarEquipeCompleta($equipeLojasBrincos);

        echo "<br>";
        echo "<a href='cadastro.html' style='display:block; text-align:center; color:#0984e3; text-decoration:none;'>Cadastrar outro colaborador</a>";
        ?>
        
    </div>

</body>
</html>

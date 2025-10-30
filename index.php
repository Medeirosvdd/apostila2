<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apostila 2 - Estruturas de Controle</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #212529;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        h1 {
            background-color: #007bff;
            color: white;
            padding: 20px;
            margin: 0;
            text-align: center;
        }

        .exercicio {
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }

        .exercicio:last-child {
            border-bottom: none;
        }

        .exercicio h3 {
            margin-top: 0;
            color: #0056b3;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .resultado {
            background-color: #e9f5ff;
            border: 1px solid #b3d7ff;
            padding: 10px 15px;
            border-radius: 4px;
            margin-top: 10px;
        }

        .resultado strong {
            color: #004a99;
        }

        code {
            background-color: #e8e8e8;
            padding: 2px 5px;
            border-radius: 3px;
        }

        ul,
        ol {
            padding-left: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Apostila 2: Estruturas de Controle 👨‍🏫</h1>

        <?php
        // ------------------------------ Exemplo 1: IF / ELSE ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura Condicional if / else</h3>";
        $diaSemana = 3;
        if ($diaSemana == 1) {
            $res = "Domingo";
        } else if ($diaSemana == 2) {
            $res = "Segunda";
        } else if ($diaSemana == 3) {
            $res = "Terça";
        } else {
            $res = "Dia inválido";
        }
        echo "<p>Dia da semana: <code>$diaSemana</code></p>";
        echo "<div class='resultado'>Resultado: <strong>$res</strong></div>";
        echo "</div>";

        // ------------------------------ Exemplo 2: OPERADOR TERNÁRIO ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura Condicional Ternária</h3>";
        $idade = 20;
        $maioridade = ($idade >= 18) ? "Maior de idade" : "Menor de idade";
        echo "<p>Idade: <code>$idade</code></p>";
        echo "<div class='resultado'>Resultado: <strong>$maioridade</strong></div>";
        echo "</div>";

        // ------------------------------ Exemplo 3: SWITCH ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura Condicional switch</h3>";
        $diaSemana = 3;
        switch ($diaSemana) {
            case 1:
                $res = "Domingo";
                break;
            case 2:
                $res = "Segunda";
                break;
            case 3:
                $res = "Terça";
                break;
            default:
                $res = "Dia inválido";
        }
        echo "<p>Dia da semana: <code>$diaSemana</code></p>";
        echo "<div class='resultado'>Resultado: <strong>$res</strong></div>";
        echo "</div>";

        // ------------------------------ Exemplo 4: DO-WHILE ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura de Repetição do-while</h3>";
        $contador = 1;
        $saida = "";
        do {
            $saida .= "Contador: $contador <br>";
            $contador++;
        } while ($contador <= 5);
        echo "<div class='resultado'><strong>$saida</strong></div>";
        echo "</div>";

        // ------------------------------ Exemplo 5: WHILE ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura de Repetição while</h3>";
        $contador = 1;
        $saida = "";
        while ($contador <= 5) {
            $saida .= "Contador: $contador <br>";
            $contador++;
        }
        echo "<div class='resultado'><strong>$saida</strong></div>";
        echo "</div>";

        // ------------------------------ Exemplo 6: FOR ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura de Repetição for</h3>";
        $saida = "";
        for ($contador = 1; $contador <= 5; $contador++) {
            $saida .= "Contador: $contador <br>";
        }
        echo "<div class='resultado'><strong>$saida</strong></div>";
        echo "</div>";

        // ------------------------------ Exemplo 7: FOREACH ------------------------------
        echo "<div class='exercicio'>";
        echo "<h3>Estrutura de Repetição foreach</h3>";
        $cores = array("Vermelho", "Verde", "Azul");
        $saida = "";
        foreach ($cores as $cor) {
            $saida .= "Cor: $cor <br>";
        }
        echo "<div class='resultado'><strong>$saida</strong></div>";
        echo "</div>";
        ?>

    </div>
</body>

</html>

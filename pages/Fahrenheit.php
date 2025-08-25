


 
<?php
$temperatura = filter_input(type: INPUT_GET, var_name:"temperatura", filter: FILTER_VALIDATE_FLOAT);
$tipo = filter_input(type: INPUT_GET, var_name: "tipo", filter: FILTER_SANITIZE_STRING);
 
if ($temperatura === false || $temperatura === null) {
    $mensagem = "Informe uma temperatura válida!";
} else {
    if ($tipo === "c2f") {
       
        $resultado = ($temperatura * 9/5) + 32;
        $mensagem = "<p>Temperatura em Celsius: $temperatura °C</p>" .
                    "<p>Temperatura em Fahrenheit: $resultado °F</p>";
    } elseif ($tipo === "f2c") {
       
        $resultado = ($temperatura - 32) * 5/9;
        $mensagem = "<p>Temperatura em Fahrenheit: $temperatura °F</p>" .
                    "<p>Temperatura em Celsius: $resultado °C</p>";
    } else {
        $mensagem = "Escolha um tipo de conversão válido!";
    }
}
?>
 
 
 
<!DOCTYPE html>
<html lang="pt-BR">
 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado da Conversão</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
 
<body>
    <div id="resultado">
        <h1>Resultado da Conversão</h1>
        <p>
            <?= $mensagem; ?>
        </p>
    </div>
</body>
 
</html>
 
 
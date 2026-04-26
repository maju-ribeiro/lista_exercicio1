<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 11</title>
</head>
<body>
    
    <?php  
    $numeros= [5, 8, 2, 15, 3];
    $maior=$numeros[0];
    foreach($numeros as $numero)
        {
            if($numero>$maior)
                {
                    $maior=$numero; // tem que dar 15
                }
        }

    echo "O maior numero é: $maior"; // demorou um pouco ate eu entender
    ?>

</body>
</html>
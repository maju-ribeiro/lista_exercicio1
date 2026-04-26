<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 9</title>
</head>
<body>
    
    <?php  
    $cont=1;
    $soma=0;
    while($cont<=10)
        {
            if($cont%2==0)
                {
                    $soma += $cont;
                }
            $cont++;
        }
    
    echo "Soma dos pares de 1 a 10: $soma"; //consegui de primeiraaaaaaaaaaaaaa
    ?>

</body>
</html>
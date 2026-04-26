<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicio 7</title>
</head>
<body>
    
    <?php  
    $notas= [8, 5, 7, 4 ,9]; // agora entendi oq é array
    $aprovado= 0; // tem que mostrar 3
    foreach($notas as $nota) // ainda estou pegando o jeito com essa parte
        {
            if($nota>=6)
                {
                    $aprovado++;
                }
        }
    
    echo "Total de aprovados: $aprovado"; // pelo menos funciona
    ?>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    $globalVar = 11;

    function testeEscopo() {
        $localVar = 7;
        echo "Local: $localVar<br>";
    
        global $globalVar;
        echo "Global dentro da função: $globalVar<br>";
    }
    
    testeEscopo();
    echo "<hr>";

    ?>
    
</body>
</html>
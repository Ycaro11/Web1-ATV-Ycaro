<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <?php

    class Carro {
        public $marca;
        public $modelo;
    
        public function dirigir() {
            return "O carro está muito rápido!";
        }
    }
    
    $carro = new Carro();
    $carro->marca = "Lamborghini";
    $carro->modelo = "Urus";
    
    echo $carro->dirigir();
    echo "<hr>";
    
    ?>
    
</body>
</html>
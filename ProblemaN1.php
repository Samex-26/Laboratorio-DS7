<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Problema n°1</title>
</head>
<body>
    <h1>Calcula el area de tu circunferencia</h1>

    <form method="post">
        <p>Ingresa el radio</p>
       <input type = "number" name = "radio" require >
       <button type="submit">Calcular</button>
    </form>

    <?php 
       //condicional para calcular circunferencia
       if ($_POST) {
           $radio = $_POST['radio'];
           $area = pi() * pow($radio, 2);
           echo "<div> El area de tu circuenferencia es: ". $area. "</div>"."<br>";
       }
     
     
    ?>
</body>
</html>
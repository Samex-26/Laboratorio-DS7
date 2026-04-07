<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Style.css">
    <title>Pulgadas to centimetros</title>
</head>
<body>
    <form method="post">
       <h1>Quieres convertir de pulgadas a centimetros?</h1><br>
       <h2>Ingresa aqui tu valor a convertir</h2>
       <input type = "number" name = "Pulgadas" require >
       <button type="submit">Calcular</button>
    </form>

 <?php
   //condicional para calcular de pulgadas a cm
    if ($_POST) {
    $Pulgadas = $_POST['Pulgadas'];
    $cm = 2.54 * $Pulgadas;

    echo "<div>" . $Pulgadas . " pulgadas son " . round($cm, 2) . " centímetros.</div>";
}
?>
    
</body>
</html>
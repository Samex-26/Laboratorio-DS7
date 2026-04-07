<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de verificacion de elecciones </title>
    <link rel="stylesheet" href="problemaN5.css">
</head>
<body>
 <form method="post" action="">
    
    <h2>Formulario</h2>

    Ingrese su nombre:
    <input type="text" name="nombre" id="nombre" required>
    <br><br>
    Ingrese su Edad:
    <input type="number" name="edad" id="edad" required min="0" step="1">
    <br><br>

    <input type="submit" value="Confirmar">

 </form>

<hr>

<?PHP
  $Nombre = $_REQUEST['nombre'];
  
  $Edad = $_POST["edad"];

  if (isset($Edad) and $Edad > 18){
    //Acciones
    echo "<div>" . $Nombre ." Usted puede votar en las próximas elecciones 2029</div>";
    }else{
      echo "<div>Usted no es mayor de edad</div>";
    }
?>


</body>
</html>
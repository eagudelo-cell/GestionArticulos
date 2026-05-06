<?php

include("conexion.php");

$id = $_GET['id'];

$resultado = mysqli_query(
    $conexion,
    "SELECT * FROM articulo WHERE id=$id"
);

$fila = mysqli_fetch_assoc($resultado);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Artículo</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Editar Artículo</h1>

    <form action="actualizar.php"
          method="POST"
          class="formulario">

        <input type="hidden"
               name="id"
               value="<?php echo $fila['id']; ?>">

        <input type="text"
               name="nombre"
               value="<?php echo $fila['nombre']; ?>"
               required>

        <input type="text"
               name="marca"
               value="<?php echo $fila['marca']; ?>"
               required>

        <input type="number"
               name="cantidad"
               value="<?php echo $fila['cantidad']; ?>"
               required>

        <input type="text"
               name="bodega"
               value="<?php echo $fila['bodega']; ?>"
               required>

        <button type="submit">
            Actualizar
        </button>

    </form>

</div>

</body>
</html>
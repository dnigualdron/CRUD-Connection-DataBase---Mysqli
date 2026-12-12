<?php

require_once "PruebaConexion.php";

//Empezamos creando el formulario normal para ingresar datos con html
?>
<form method="POST">
    <br><br>
    <label for="text">Ingresar Información</label> <br><br>
        Nombre: <input type="text" name="nombre"> <br><br>
        Edad: <input type="number" name="edad"> <br><br>
    <input type="submit" value="Registrar" name="guardar"> 
</form> <br><br>

<form method="POST">
    <label for="text">Actualizar Información</label> <br><br>
        Nombre: <input type="text" name="nombre"> <br><br>
        Edad: <input type="number" name="edad"> <br><br>
        ID: <input type="number" name="id"> <br><br>
    <button type="submit" name="actualizar">Actualizar</button>
</form> <br><br>

<form method="POST">
    <label for="text">Eliminar Información</label> <br><br>
        Ingrese el ID a eliminar <br> <input type="number" name="idBorrar"> <br><br>
    <button type="submit" name="eliminar">Eliminar</button>
</form> <br><br>


<?php

/* Creamos la insersión de datos por medio del insert que es el C = Create 
Para el Create usamos el Prepare es la indicación para que ejecute la orden y 
el bind_param es para decirle que el nombre es string y la edad int y el excute es para que lo ejecute y lo guarde
prepare + bind_param = evitar inyección SQL, enviando los datos separados*/

if(isset($_POST["guardar"])){
    $sentencia = $conexion->prepare("INSERT INTO estudiantes (nombre, edad) VALUES (?, ?)");
    $sentencia->bind_param("si", $_POST["nombre"], $_POST["edad"]);
    $sentencia->execute();
    echo "Guardado" . "<br>";
}

// Creamos la parte de la U = UPDATE 
// Si le dan a actualizar, cambiamos el nombre y la edad donde el id sigue siendo el mismo. 

if(isset($_POST["actualizar"])){
    $sentencia = $conexion->prepare("UPDATE estudiantes SET nombre=?, edad=? WHERE id=?");
    $sentencia->bind_param("sii", $_POST["nombre"], $_POST["edad"], $_POST["id"]);
    $sentencia->execute();
    echo "Actualizado";
}

// Creamos la parte de la D = DELETE
// Si le dan a eliminar, borramos donde el id sea igual
if(isset($_POST["eliminar"])){
    $sentencia = $conexion->prepare("DELETE FROM estudiantes WHERE id = ?");
    $sentencia->bind_param("i", $_POST["idBorrar"]);
    $sentencia->execute();
    echo "Eliminado Correctamente";
}

/*Creamos la lectura de los datos mostrando todo por medio de R = READ
Acá usamos el query de consulta y el fetch_assoc para que recoja los datos por medio de array asociativo
en donde las claves son los nombres de las columnas con $fila["nombre"] para que php 
entienda lo que le está mostrando MySQL y con el while le decimos que busque los datos y los traiga por medio del array asociativo
y que los muestre siempre y cuando existan, sino existen, pare*/

$resultado = $conexion->query("SELECT * FROM estudiantes");
    while($fila = $resultado->fetch_assoc()){
        echo $fila["nombre"] . "-" . $fila["edad"] . "años" . "<br>";
    }
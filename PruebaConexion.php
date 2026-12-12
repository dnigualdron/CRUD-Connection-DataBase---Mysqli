<?php

$conexion = new mysqli("localhost", "root", "123456", "colegio", 3306); //el puerto 3306 no es necesario ingresarlo ya que él lo sabe solito
    if($conexion->connect_error){
        die("Error no se ha podido ingresar" . $conexion->connect_error); //si la conexión falla muestra el conect_error
    }
    $conexion->set_charset("utf8");     // es opcional para que los datos ingresen con caracteres especiales como ñ o tildes 

    echo "Conectadooo";
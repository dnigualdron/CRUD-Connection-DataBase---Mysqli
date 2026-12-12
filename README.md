## Pruebas de investigación por medio de la extensión MySQLi.

<p align="center">
En este repositorio se encuentran las primeras pruebas de investigación sobre la conexión a Bases de Datos relacional teniendo en cuenta que la extensión de MySQLi solo permite hacer dicha conexión a MySQL.
</p>

## ¿Qué hace?

| Archivo PruebaConexion.php... |
| :--- |
| • Se hizo la conexión a la base de datos MySQL por medio de la extensión MySQLi.<br>• Se le agregó un set_charset("utf8") de forma opcional para que permitiera el ingreso de carácteres especiales como la ñ y tildes. |

<br>

| Parte del Index... |
| :--- |
| • Se creó la parte de HTML sencillo para pruebas rápidas generando el Create, Update y Delete correspondiente al `CRUD`.<br>• Se integró la conexión de datos entre HTML y PHP previamente conectada la Base de Datos para inicializar las pruebas de funcionamiento.<br>• Se usó dentro de las validaciones el `Prepare` que es la indicación para que ejecute la orden.<br>• Se usó el `bind_param` para indicar los tipos de datos que ingresan para enviar los datos separados y ser precavidos con la inyección SQL.<br>• También usamos el `fetch_assoc()`, ya que cuando queremos leer/mostrar la info ('R = READ') por medio de un `SELECT*FROM` PHP no puede leer directamente como un texto las filas y columnas, entonces con esta función lo que hace es extraer una fila a la vez organizando la información por medio de Array Asociativo. |

## Estructura del proyecto

- prueba_conexion_sqli/
    - index.php
    - PruebaConexion.php
    - README.md
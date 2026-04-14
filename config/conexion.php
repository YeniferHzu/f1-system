<?php

    //CONEXIÓN A LA BD f1-system
    $conexion = new mysqli("localhost", "root", "", "f1-system");

        if ($conexion->connect_error) {
            die("Error en la conexión: ".$conexion->connect_error);
        }
        //echo "Conexión exitosa"; Aquí va el mensaje de conexión exitosa pero se sigue
            //mostrando en el sistema si se agrea el comentario
            
                //REGLA REAL:
                    //los  archivos de configuración NO deben imprimir nada

?>
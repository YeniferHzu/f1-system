<?php

//CONEXIÖN A LA BD
require "../config/conexion.php";

    //INSERTAR CARRERA
        //Crear función para insert
        function insertarCarrera($nombre_carrera, $pais, $fecha){
            global $conexion;

        //PREPARED STATEMENTS CON TRY CATCH
        try {
            $stmt =$conexion->prepare("INSERT INTO carreras
            (nombre_carrera, pais, fecha)
            VALUES (?,?,?)");
        if (!$stmt){
            throw new Exception("Error en prepare: ".$conexion->error);
        }
            $stmt->bind_param("sss", $nombre_carrera, $pais, $fecha);
        if (!$stmt->execute()){
            throw new Exception("Error al ejecutar: " . $stmt->error);
        }
            return true;
        }catch(Exception $e){
            error_log($e->getMessage(), 3, "../logs/errores.log");
            return false;
        }            
        }
            
            #SIRVE PERO TIENE RIESGO DE INYECCIÓN SQL
            #$sql = "INSERT INTO carreras (nombre_carrera, pais, fecha)
            #VALUES ('$nombre_carrera', '$pais', '$fecha')";
            #return $conexion->query($sql);
        
//OBTENER CARRERAS
function obtenerCarrera(){
    global $conexion;

        $sql = "SELECT id, nombre_carrera FROM carreras";
            return $conexion->query($sql);
}

?>
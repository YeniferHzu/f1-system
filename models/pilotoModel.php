<?php

//CONEXIÖN A LA BD
require "../config/conexion.php";

    //INSERTAR PILOTO
        //Crear función para insert
        function insertarPiloto($nombre, $escuderia, $numero_piloto){
            global $conexion;

            //PREPARED STATEMENTS CON TRY CATCH
            try{ 

            $stmt =$conexion->prepare("INSERT INTO pilotos
            (nombre, escuderia, numero_piloto)
            VALUES (?,?,?)");
            if(!$stmt){
                throw new Exception("Error en prepare: ".$conexion->error);
            }
                $stmt->bind_param("ssi", $nombre, $escuderia, $numero_piloto);
            if(!$stmt->execute()){
                throw new Exception("Error al ejecutar: " . $stmt->error);
            }
                return true;
            } catch(Exception $e){
                error_log($e->getMessage(), 3, "../logs/errores.log");
                return false;
            }
        }
            #SIRVE PERO TIENE RIESGO DE INYECCIÓN SQL        
            #$sql = "INSERT INTO pilotos (nombre, escuderia, numero_piloto)
            #VALUES ('$nombre', '$escuderia', '$numero_piloto')";
            #return $conexion->query($sql);
        

//OBTENER PILOTOS
function obtenerPilotos(){
    global $conexion;

        $sql = "SELECT id, nombre, escuderia FROM pilotos";
            return $conexion->query($sql);
}

?>
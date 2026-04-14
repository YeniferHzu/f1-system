<?php

//CONEXIÖN A LA BD
require "../config/conexion.php";

    //INSERTAR RESULTADOS
        //Crear función para insert
        function insertarResultado($piloto_id, $carrera_id, $posicion_final, $vueltas_completadas, $pit_stop, $puntos){
            global $conexion;

            //PREPARED STATEMENTS CON TRY CATCH
            try { 
            $stmt = $conexion->prepare("INSERT INTO resultados
                                        (piloto_id, carrera_id, posicion_final, vueltas_completadas, pit_stop, puntos)
                                        VALUES (?,?,?,?,?,?)");
                if (!$stmt){
                    throw new Exception("Error en prepare: ".$conexion->error);
                }
                    $stmt->bind_param("iiiiii", $piloto_id, $carrera_id, $posicion_final, $vueltas_completadas, $pit_stop, $puntos);
                if (!$stmt->execute()) {
                    throw new Exception("EError al ejecutar: " . $stmt->error);
                }
                    return true;
            }catch(Exception $e){
                error_log($e->getMessage(), 3, "../logs/errores.log");
                return false;
            }
        }
            
            #SIRVE PERO TIENE RIESGO DE INYECCIÓN SQL
            #$sql = "INSERT INTO resultados (piloto_id, carrera_id, posicion_final, vueltas_completadas, pit_stop, puntos)
            #VALUES ('$piloto_id', '$carrera_id', '$posicion_final', '$vueltas_completadas', '$pit_stop', '$puntos' )";
            #return $conexion->query($sql);
        

//REGLA DE ORO
//bind_param() necesita:
//un tipo por cada variable
//Tipos:
//"i" → integer
//"s" → string
//"d" → double

?>
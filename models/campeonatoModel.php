<?php

//CONEXIÓN A LA BD
require "../config/conexion.php";

    function obtenerCampeonato($busqueda, $limite, $offset){
        global $conexion;

        //HACE LA CONSULTA
        $sql = "SELECT p.nombre, p.escuderia, 
                        AVG(r.posicion_final) AS promedio_posicion_final,
                        SUM(r.puntos) AS puntos,
                        SUM(r.pit_stop) AS pit_stops,
                        SUM(r.vueltas_completadas) AS total_vueltas_piloto
                FROM resultados r
                JOIN pilotos p ON r.piloto_id = p.id";

        if (!empty($busqueda)){
            $sql .= " WHERE p.nombre LIKE ?";
            }
        $sql .= " GROUP BY p.id  ORDER BY puntos DESC LIMIT ? OFFSET ?";
            $stmt = $conexion->prepare($sql);

        if (!empty($busqueda)){
            $like = "%$busqueda%";
            $stmt->bind_param("sii", $like, $limite, $offset);
        } else {
            $stmt->bind_param("ii", $limite, $offset);
        }   
             
        $stmt->execute();
        return $stmt->get_result();
    }

//FUNCIÓN PARA CONTAR LOS PILOTOS
function contarPilotos($busqueda = ""){
    global $conexion;

    $sql = "SELECT COUNT(DISTINCT p.id) as total
            FROM resultados r
            JOIN pilotos p ON r.piloto_id = p.id";

    if (!empty($busqueda)) {
            $sql .= " WHERE p.nombre LIKE ?";
                $stmt = $conexion->prepare($sql);
                    $like = "%$busqueda%";
                $stmt->bind_param("s", $like);
    } else {
        $stmt = $conexion->prepare($sql);
    }

    $stmt->execute();
        $resultado = $stmt->get_result();
            $fila = $resultado->fetch_assoc();

    return $fila['total'];
}

?>

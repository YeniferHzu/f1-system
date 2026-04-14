<?php

//RECIBIENDO DATOS DE RESULTLADOS
    
    //PILOTO ID
    $piloto_id = (int) $_POST['piloto_id']; //El int del () fuerza a que sea número entero
        //Valida que no este vacío el ID del piloto
        if (empty($piloto_id)) {
            echo "El ID de piloto es obligatorio";
            exit();
        }

        //CARRERA ID
        $carrera_id = (int) $_POST['carrera_id'];
            //Valida que no este vacío el ID de la carrera
            if (empty($carrera_id)) {
                echo "El ID de carrera es obligatorio";
                exit();
            }

            //POSICIÓN FINAL
            $posicion_final = (int) $_POST['posicion_final'];
                //Valida que no este vacía la posición
                if (empty($posicion_final)) {
                    echo "La posición final es obligatoria o es incorrecta";
                    exit();
                } 
            
            //VUELTAS COMPLETADAS
            $vueltas_completadas = (int) $_POST['vueltas_completadas'];
                //Valida que no esten vacías las vueltas completadas
                if (empty($vueltas_completadas)) {
                    echo "Las vueltas son obligatorias";
                    exit();
                }

                //PIT STOP
                $pit_stop = isset($_POST['pit_stop']) ? 1 : 0;
                    // 0 = no pit stop -> sí no se marca el checkbox es como decir "no hizo pit stop /no paró"
                    // 1 = sí pit stop -> sí se marca el checkbox es como decir "si hizo pit stop / sí paró"

    //HACER CÁLCULO DE PUNTOS --> FUNCIONA PERO NO ES LO MEJOR
#    if ($posicion_final == 1) {
#         $puntos = 25;
#        } elseif ($posicion_final == 2) {
#            $puntos = 18;
#            }elseif ($posicion_final == 3){
#                $puntos = 15;
#                }elseif ($posicion_final == 4) {
#                    $puntos = 12;
#                    }elseif ($posicion_final == 5) {
#                       $puntos = 10;
#                        }elseif ($posicion_final == 6) {
#                            $puntos = 8;
#                            }elseif ($posicion_final == 7) {
#                                $puntos = 6;
#                                }elseif ($posicion_final == 8) {
#                                    $puntos = 4;
#                                    }elseif ($posicion_final == 9) {
#                                        $puntos = 2;
#                                        }elseif ($posicion_final == 10) {
#                                            $puntos = 1;
#                                            }else {
#                                                $puntos = 0;
#                                            }

//VALIDA QUE NO SEA CERO LA POSICIÓN FINAL
if ($posicion_final <= 0) {
    echo "Posición final inválida";
    exit();
} 

    // HACER CÁLCULO DE PUNTOS FUNCIONA MEJOR CON UN ARRAY
    $puntosTabla =[
        1 => 25,
        2 => 18,
        3 => 15,
        4 => 12,
        5 => 10,
        6 => 8,
        7 => 6,
        8 => 4,
        9 => 2,
        10 => 1
    ];

        $posicion_final = (int) $_POST['posicion_final'];
        
            if (array_key_exists($posicion_final, $puntosTabla)) {
            $puntos =$puntosTabla[$posicion_final];
            } else {
            $puntos = 0;
            }             
    
//LLAMAR AL MODELO
require "../models/resultadoModel.php";

        $resultado = insertarResultado($piloto_id, $carrera_id, $posicion_final, $vueltas_completadas, $pit_stop, $puntos);
            if ($resultado) {
                header("Location: ../views/registrar_resultado.php?success=1");
                exit();
                    #LO SIGUIENTE FUNCIONA PERO ES MEJOR USAR EL PARÁMETRO SUSCCESS
                    #echo '<script type="text/javascript">alert("¡Resultados guardados correctamente 🏎️");
                    #window.location.href="../views/registrar_resultado.php";
                    #</script>';
            } else {
                header("Location: ../views/registrar_resultado.php?error=1");
                exit();
                    #echo "Error al guardar";
            }
            
?>
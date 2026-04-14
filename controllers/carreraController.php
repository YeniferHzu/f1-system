<?php

//RECIBIENDO DATOS DE CARRERAS
    
    //NOMBRE
    $nombre_carrera = htmlspecialchars(trim($_POST['nombre_carrera'])); //El trim() para strings / texto, elimina espacios en basura
        //Valida que no este vacío el nombre
        if (empty($nombre_carrera)) {
            echo "El nombre de carrera es obligatorio";
            exit();
        } 
    
    //PAÍS
    $pais = htmlspecialchars(trim($_POST['pais']));
        //Valida que no este vacío el país
        if (empty($pais)) {
            echo "El país es obligatorio";
            exit();
        }

    //FECHA
    $fecha = $_POST['fecha'];
        //Valida que no este vacía la fecha 
        if (empty($fecha) || !strtotime($fecha)) { //strtotime() para validar que sea una fecha válida
            echo "La fecha es incorrecta";
            exit();
        }

//LLAMAR AL MODELO
require "../models/carreraModel.php";

        $resultado = insertarCarrera($nombre_carrera, $pais, $fecha);
            if ($resultado) {
                header("Location: ../views/registrar_carrera.php?success=1");
                exit();
                    #LO SIGUIENTE FUNCIONA PERO ES MEJOR USAR EL PARÁMETRO SUCCESS
                    #echo '<script type="text/javascript">alert("¡Carrera guardada correctamente 🏎️");
                    #window.location.href="../views/registrar_carrera.php";
                    #</script>';
            } else {
                header("Location: ../views/registrar_piloto.php?error=1");
                exit();    
                #echo "Error al guardar";
            }
        
?>
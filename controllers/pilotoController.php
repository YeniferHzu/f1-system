<?php

//RECIBIENDO DATOS DE PILOTOS
    
    //NOMBRE
    $nombre = htmlspecialchars(trim($_POST['nombre'])); //El trim() para strings / texto elimina espacios en basura
        //Valida que no este vacío el nombre
        if (empty($nombre)) {
            echo "El nombre es obligatorio";
            exit();
        } 
    
    //ESCUDERÍA
    $escuderia = htmlspecialchars(trim($_POST['escuderia'])); 
        //Valida que no este vacía la escudería
        if (empty($escuderia)) {
            echo "La escudería es obligatoria";
            exit();
        }

    //NÚMERO
    $numero_piloto = (int) $_POST['numero_piloto']; //El int del () fuerza a que sea número entero
        //Valida que no este vacío el número y que sea número
        if (empty($numero_piloto)) { //|| !is_numeric($numero_piloto) --> No es necesario porque el (int) ya fuerza a que sea número, si no es número se convierte en 0
            echo "Número inválido";
            exit();
        }

//LLAMAR AL MODELO
require "../models/pilotoModel.php";

        $resultado = insertarPiloto($nombre, $escuderia, $numero_piloto);
            if ($resultado) {
                header("Location: ../views/registrar_piloto.php?success=1");
                exit();
                        #LO SIGUIENTE FUNCIONA PERO ES MEJOR USAR EL PARÁMETRO SUCCESS
                        #echo '<script type="text/javascript">alert("¡Piloto guardado correctamente 🏎️");
                        #window.location.href="../views/registrar_piloto.php";
                        #</script>';
            } else {
                header("Location: ../views/registrar_piloto.php?error=1");
                exit();
                        #echo "Error al guardar";
            }
            

?>
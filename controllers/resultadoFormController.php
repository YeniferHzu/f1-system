<?php

//PARA OBTENER A LOS PILOTOS
require "../models/pilotoModel.php";

    $pilotos = obtenerPilotos();

    //PARA OBTENER A LAS CARRERAS
    require "../models/carreraModel.php";

        $carrera = obtenerCarrera();


?>
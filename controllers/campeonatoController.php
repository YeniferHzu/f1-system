<?php

//LLAMAR AL MODELO
require "../models/campeonatoModel.php";

    //$consulta = obtenerCampeonato(); -->Lo primero que se hizo

//PAGINACIÓN CON BÚSQUEDA
$busqueda = $_GET['busqueda'] ?? '';
    $pagina = $_GET['pagina'] ?? 1;
    $limite = 10; //RESULTADOS POR PÁGINA
            $offset = ($pagina - 1) * $limite;

$consulta = obtenerCampeonato($busqueda, $limite, $offset);
  
//CONTAR PÁGINAS
$total_registros = contarPilotos($busqueda);
    $total_paginas = ceil($total_registros / $limite);

?>
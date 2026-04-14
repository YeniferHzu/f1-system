<!DOCTYPE html>
<html lang="ES">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="icon" type="../img/png" href="../img/f1.png">
    <title>Campeonato</title>
</head>
<body>

<!--LLAMA A campeonatoController.php-->
<?php

require "../controllers/campeonatoController.php";

?>


<!--MENÚ-->
<?php

    include "../config/menu.php";

?>

<br><br><br>

<!--BÚSQUEDA-->
<form method="GET">
    <input type="text" name="busqueda" placeholder="Buscar piloto...">
    <button type="submit">Buscar</button>
</form>

<br><br>

<!--IMPRIME DATOS-->
<h1>TABLA DE CAMPEONATO</h1>

    <table>
        <thead>
            <tr>
                <th>PILOTO</th><!--Nombre de piloto-->
                <th>ESCUDERÍA</th>
                <th>POSICIÓN FINAL</th>
                <th>PUNTOS</th>
                <th>PIT STOPS</th>
                <th>VUELTAS TOTALES</th>
            </tr>
        </thead>
    <tbody>

<?php            
    
    while ($fila = $consulta->fetch_assoc()){ ?>

    <!--CELDAS DE RESULTADOS-->
        <tr>
            <td><?= $fila["nombre"] ?></td>
            <td><?= $fila["escuderia"] ?></td>
            <td><?= $fila["promedio_posicion_final"] ?></td>
            <td><?= $fila["puntos"] ?></td>
            <td><?= $fila["pit_stops"] ?></td>
            <td><?= $fila["total_vueltas_piloto"]?></td>
        </tr>
    <?php } ?>
    <!--CIERRE DE TABLA-->
    </tbody>
    </table>

<br>

<!--PAGINACIÓN-->
<div class="contendedor">

<?php for ($i = 1; $i <= $total_paginas; $i++): ?>

    <a href="?pagina=<?= $i ?>&busqueda=<?= $busqueda ?>"
       style="<?= ($i == $pagina) ? ' ' : '' ?>" class="boton-capsula-f1">
        <?= $i ?>
    </a>

<?php endfor; ?>


</div>

<!--EMOJIS-->
<div class="emoji-anclado">
    <a href="https://linktr.ee/yen_hzu" target="_blank" class="link-bottas">Yenifer Uz | VB77 MODE 🚲 ☕</a>
</div>

</body>
</html>


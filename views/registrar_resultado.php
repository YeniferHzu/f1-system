<?php

//LLAMAR resultadoFormControllelr.php
require "../controllers/resultadoFormController.php";

?>

<!DOCTYPE html>
<html lang="ES">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="icon" type="../img/png" href="../img/f1.png">
    <title>Resultados</title>
</head>
<body>

<!--MENÚ-->
<?php

    include "../config/menu.php";

?>

<h1>REGISTRO DE RESULTADOS</h1>

    <!--MENSAJES DE SUCCESS Y ERROR AL GUARDAR LOS DATOS -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alerta">
            ¡Resultados guardados correctamente!🏎️🏁
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alerta error">
            Error al guardar resultados
        </div>
    <?php endif; ?>

    <br><br>
        
        <!--INICIO DE FORMULARIO-->
        <form action="../controllers/resultadoController.php" method="post">
        
        <!--SELEC DE PILOTO-->
        <p>Selecciona un piloto:</p>
        <select name="piloto_id" required>
            <option value="">Selecciona una opción</option>
            <!--Trayendo pilotos desde la BD-->
            <?php while($fila = $pilotos->fetch_assoc()) { ?>
                
                <option value="<?= $fila['id'] ?>">
                    <?= $fila['nombre'] ?> | <?= $fila['escuderia'] ?>
                </option>

            <?php } ?>
        </select>
        <br><br>

            <!--SELECT DE CARRERA-->
            <p>Selecciona una carrera:</p>
            <select name="carrera_id" required>
                <option value="">Selecciona una opción</option>
                    <!--Trayendo pilotos desde la BD-->
                    <?php while($fila = $carrera->fetch_assoc()) { ?>
                        
                        <option value="<?= $fila['id'] ?>">
                            <?= $fila['nombre_carrera'] ?>
                        </option>

                    <?php } ?>
            </select>
            <br><br>

                <!--POSICIÓN FINAL-->
                    <label for="posicion_final">Posición final</label>
                    <br><br>
                    <input type="number" name="posicion_final" required min="1">
                    <br><br>
                        
                    <!--VUELTAS COMPLETADAS-->
                        <label for="vueltas_completadas">Vueltas completadas</label>
                        <br><br>
                        <input type="number" name="vueltas_completadas" required min="1">
                        <br><br>

                        <!--PIT STOP-->
                        <label for="pit_stop">Pit Stop</label>
                        <input type="checkbox" name="pit_stop">

                            <!--BUTTON PARA ENVIAR-->
                            <br><br>
                            <button type="submit">Guardar</button>
        </form>
    
<!--EMOJIS-->
<div class="emoji-anclado">
    <a href="https://linktr.ee/yen_hzu" target="_blank" class="link-bottas">Yenifer Uz | VB77 MODE 🚲 ☕</a>
</div>

</body>
</html>
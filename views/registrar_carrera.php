<!DOCTYPE html>
<html lang="ES">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="icon" type="../img/png" href="../img/f1.png">
    <title>Carreras</title>
</head>
<body>
    
<!--MENÚ-->
<?php

    include "../config/menu.php";

?>

<h1>REGISTRO DE CARRERAS</h1>

    <!--MENSAJES DE SUCCESS Y ERROR AL GUARDAR LOS DATOS -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alerta">
            ¡Carrera guardada correctamente!🏎️🏁
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alerta error">
            Error al guardar la carrera
        </div>
    <?php endif; ?>

    <br><br>
        
        <!--INICIO DE FORMULARIO-->
        <form action="../controllers/carreraController.php" method="post">
            
        <!--CARRERA-->
            <label for="nombre_carrera">Nombre de Carrera</label>
            <br><br>
            <input type="text" name="nombre_carrera" required>
            <br><br>
                
            <!--PAÍS-->
                <label for="pais">País</label>
                <br><br>
                <input type="text" name="pais" required>
                <br><br>

                <!--FECHA-->
                <label for="fecha">Fecha</label>
                <br><br>
                <input type="date" name="fecha" required>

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
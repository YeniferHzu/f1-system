<!DOCTYPE html>
<html lang="ES">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="icon" type="../img/png" href="../img/f1.png">
    <title>Pilotos</title>
</head>
<body>

<!--MENÚ-->
<?php

    include "../config/menu.php";

?>

<h1>REGISTRO DE PILOTOS</h1>

    <!--MENSAJES DE SUCCESS Y ERROR AL GUARDAR LOS DATOS -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alerta">
            ¡Piloto guardado correctamente!🏎️🏁
        </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alerta error">
            Error al guardar el piloto
        </div>
    <?php endif; ?>

    <br><br>
        
        <!--INICIO DE FORMULARIO-->
        <form action="../controllers/pilotoController.php" method="post">
            
        <!--PILOTOS-->
            <label for="nombre">Nombre de piloto</label>
            <br><br>
            <input type="text" name="nombre" required>
            <br><br>
                
            <!--ESCUDERIA-->
                <label for="escuderia">Escuderia</label>
                <br><br>
                <input type="text" name="escuderia" required>
                <br><br>

                <!--NÚMERO DE PILOTO-->
                <label for="numero_piloto">Numero de piloto</label>
                <br><br>
                <input type="number" name="numero_piloto" required min="1">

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
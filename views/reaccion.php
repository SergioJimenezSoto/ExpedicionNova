<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Interacción</title>
    <link rel="stylesheet" href="estyles.css">
</head>
<body>
    <video autoplay muted loop id="video-fondo">
        <source src="fondo.mp4" type="video/mp4">
    </video>
    <div class="capa-oscura"></div>

    <h1>>> REPORTE DE INTERACCIÓN</h1>
    
    <div class="mensaje-interaccion">
        <h3>RESULTADO DEL ESTÍMULO:</h3>
        <p style="font-size: 1.2em;"><?php echo $resultadoReaccion; ?></p>
    </div>

    <div style="text-align: center;">
        <a href="index.php">RETORNAR AL LISTADO</a>
    </div>
</body>
</html>
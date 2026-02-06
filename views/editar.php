<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Registro</title>
    <link rel="stylesheet" href="estyles.css">
</head>
<body>
    <video autoplay muted loop id="video-fondo">
        <source src="fondo.mp4" type="video/mp4">
    </video>
    <div class="capa-oscura"></div>

    <h2>>> MODIFICACIÓN DE DATOS: <?php echo $hallazgo->getId(); ?></h2>

    <form method="POST" action="index.php?accion=editar&id=<?php echo $hallazgo->getId() ?>">
        
        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?php echo $hallazgo->getNombre() ?>" required>

        <label>Planeta Origen:</label>
        <input type="text" name="planetaOrigen" value="<?php echo $hallazgo->getPlanetaOrigen() ?>" required>

        <label>Nivel Estabilidad:</label>
        <input type="number" name="nivelEstabilidad" min="1" max="10" value="<?php echo $hallazgo->getNivelEstabilidad() ?>" required>

        <div class="grupo-especifico">
            <p>Atributos de Clase Específica:</p>
            
            <?php if ($hallazgo instanceof FormaDeVida): ?>
                Dieta: <input type="text" name="dieta" value="<?php echo $hallazgo->getDieta(); ?>">
            <?php elseif ($hallazgo instanceof MineralRaro): ?>
                Dureza: <input type="number" step="0.1" name="dureza" value="<?php echo $hallazgo->getDureza(); ?>">
            <?php elseif ($hallazgo instanceof Artefacto): ?>
                Antigüedad: <input type="number" name="antiguedad" value="<?php echo $hallazgo->getAntiguedad(); ?>">
            <?php endif; ?>
        </div>

        <button type="submit">/// CONFIRMAR CAMBIOS ///</button>
    </form>
    
    <div style="text-align:center; margin-top:15px;">
        <a href="index.php">VOLVER SIN GUARDAR</a>
    </div>
</body>
</html>
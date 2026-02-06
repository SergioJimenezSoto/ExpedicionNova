<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Galáctico - Listado</title>
    <link rel="stylesheet" href="estyles.css">
</head>
<body>
    <video autoplay muted loop id="video-fondo">
        <source src="fondo.mp4" type="video/mp4">
    </video>
    <div class="capa-oscura"></div>

    <h1>:: SISTEMA DE REGISTRO NOVA ::</h1>
    
    <div style="text-align: right; margin-bottom: 10px;">
        <a href="index.php?accion=crear">[ + REGISTRAR NUEVO ESPÉCIMEN ]</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Reg.</th>
                <th>Nombre</th>
                <th>Origen</th>
                <th>Estabilidad</th>
                <th>Datos Específicos</th>
                <th>Protocolos</th>
            </tr>
        </thead>
        <tbody>
        <?php if(!empty($elementos)): ?>
            <?php foreach($elementos as $item): ?>
                <tr>
                    <td><?php echo $item->getId(); ?></td>
                    <td><strong><?php echo $item->getNombre(); ?></strong></td>
                    <td><?php echo $item->getPlanetaOrigen(); ?></td>
                    <td>Nivel <?php echo $item->getNivelEstabilidad(); ?></td>
                    <td>
                        <?php 
                        if ($item instanceof Artefacto){
                            echo "Antigüedad: " . $item->getAntiguedad() . " ciclos";
                        } elseif ($item instanceof MineralRaro){
                            echo "Dureza: " . $item->getDureza() . " Mohs";
                        } elseif ($item instanceof FormaDeVida){
                            echo "Dieta: " . $item->getDieta();
                        }
                        ?>
                    </td>
                    <td>
                        <a href="index.php?accion=editar&id=<?php echo $item->getId(); ?>">MOD</a> |
                        <a href="index.php?accion=eliminar&id=<?php echo $item->getId(); ?>" style="color:var(--alert);">DEL</a> |
                        <a href="index.php?accion=reaccionar&id=<?php echo $item->getId(); ?>">TEST</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" style="text-align:center;">--- NO HAY REGISTROS EN EL CUADRANTE ---</td></tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div style="text-align: center;">
        <div class="paginacion">
            <?php if ($paginaActual > 1): ?>
                <a href="index.php?accion=index&page=<?php echo $paginaActual - 1; ?>">< ANTERIOR</a>
            <?php endif; ?>

            <span style="margin: 0 15px;"> SECTOR <?php echo $paginaActual; ?> / <?php echo $totalPaginas; ?> </span>

            <?php if ($paginaActual < $totalPaginas): ?>
                <a href="index.php?accion=index&page=<?php echo $paginaActual + 1; ?>">SIGUIENTE ></a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
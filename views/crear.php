<!DOCTYPE html>
<html lang="es">
<head>
    <title>Nuevo Ingreso</title>
    <link rel="stylesheet" href="estyles.css">
</head>
<body>
    <video autoplay muted loop id="video-fondo">
        <source src="fondo.mp4" type="video/mp4">
    </video>
    <div class="capa-oscura"></div>

    <h2>>> INGRESO DE NUEVA ENTIDAD</h2>

    <form method="POST" action="index.php?accion=crear">
        
        <label>Designación / Nombre:</label>
        <input type="text" name="nombre" required placeholder="Ej: Cubo Cósmico">

        <label>Planeta de Hallazgo:</label>
        <input type="text" name="planetaOrigen" required placeholder="Ej: Marte">

        <label>Nivel de Estabilidad (1-10):</label>
        <input type="number" name="nivelEstabilidad" min="1" max="10" required>

        <label>Clasificación Biológica/Material:</label>
        <select name="tipo" id="selectorTipo" required onchange="actualizarFormulario()">
            <option value="" disabled selected>-- Seleccione Tipo --</option>
            <option value="FormaDeVida">Forma de Vida</option>
            <option value="MineralRaro">Mineral Raro</option>
            <option value="Artefacto">Artefacto Arqueológico</option>
        </select>

        <div class="grupo-especifico">
            <small>> Complete el campo específico:</small><br><br>
            
            <div id="campo-FormaDeVida" style="display:none;">
                Dieta (Biológico): <br>
                <input type="text" name="dieta">
            </div>

            <div id="campo-MineralRaro" style="display:none;">
                Dureza (Mineral): <br>
                <input type="number" step="0.1" name="dureza">
            </div>

            <div id="campo-Artefacto" style="display:none;">
                Antigüedad (Artefacto): <br>
                <input type="number" name="antiguedad">
            </div>
        </div>

        <button type="submit">/// REGISTRAR EN LA BASE DE DATOS ///</button>
    </form>
    
    <div style="text-align:center; margin-top:20px;">
        <a href="index.php">CANCELAR OPERACIÓN</a>
    </div>

    <script>
        function actualizarFormulario() {
            var tipoSeleccionado = document.getElementById('selectorTipo').value;
            document.getElementById('campo-FormaDeVida').style.display = 'none';
            document.getElementById('campo-MineralRaro').style.display = 'none';
            document.getElementById('campo-Artefacto').style.display = 'none';
            
            var idAMostrar = 'campo-' + tipoSeleccionado;
            var elemento = document.getElementById(idAMostrar);
            if (elemento) elemento.style.display = 'block';
        }
    </script>
</body>
</html>
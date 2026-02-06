<?php
class Controller {
    private $sistema; 

    public function __construct($gestorDatos){
        $this->sistema = $gestorDatos;
    }

    public function index() {
        $numPagina = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        if ($numPagina < 1) $numPagina = 1;

        $packDatos = $this->sistema->obtenerPorPagina($numPagina, 5);
        
        // Extraemos variables para la vista
        $elementos = $packDatos['items'];
        $totalPaginas = $packDatos['totalPaginas'];
        $paginaActual = $packDatos['paginaActual'];

        include "views/listar.php";
    }

    public function crear(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST'){
            $codigoUnico = uniqid('GAL-'); // Añadido prefijo para que parezca más pro
            $entidad = null;

            $datos = $_POST; // Alias corto

            switch($datos['tipo']){
                case 'Artefacto':
                    $entidad = new Artefacto(
                        $codigoUnico, $datos['nombre'], $datos['planetaOrigen'], 
                        $datos['nivelEstabilidad'], $datos['antiguedad']
                    );
                    break;
                case 'FormaDeVida':
                    $entidad = new FormaDeVida(
                        $codigoUnico, $datos['nombre'], $datos['planetaOrigen'], 
                        $datos['nivelEstabilidad'], $datos['dieta']
                    );
                    break;
                case 'MineralRaro':
                    $entidad = new MineralRaro(
                        $codigoUnico, $datos['nombre'], $datos['planetaOrigen'], 
                        $datos['nivelEstabilidad'], $datos['dureza']
                    );
                    break;
            }

            if ($entidad){
                $this->sistema->registrar($entidad);
            }

            header("Location: index.php");
            exit;
        }
        include "views/crear.php";
    }

    public function editar(){
        $idObjetivo = $_GET['id'] ?? null;
        $hallazgo = $this->sistema->buscar($idObjetivo);

        if (!$hallazgo) {
            die("Error: Hallazgo no identificado en la base de datos.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->sistema->modificar(
                $idObjetivo,
                $_POST['nombre'],
                $_POST['planetaOrigen'],
                $_POST['nivelEstabilidad'],
                $_POST['antiguedad'] ?? null,
                $_POST['dureza'] ?? null,
                $_POST['dieta'] ?? null
            );

            header("Location: index.php");
            exit;
        }
    
        include "views/editar.php";
    }

    public function reaccionar() {
        $id = $_GET['id'] ?? null;
        $item = $this->sistema->buscar($id);
        
        if ($item && $item instanceof iInteractuable) {
            $resultadoReaccion = $item->reaccionar();
            include "views/reaccion.php"; 
        } else {
            echo "ERROR: Objeto inerte o no interactuable.";
        }
    }

    public function eliminar(){
        $id = $_GET['id'] ?? null;
        $this->sistema->borrar($id);
        header("Location: index.php");
        exit;
    }
}
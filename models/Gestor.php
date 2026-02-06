<?php
class Gestor implements iGestor {
    
    public function __construct(){
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['RegistroGalactico'])){
            $_SESSION['RegistroGalactico'] = [];
        }
    }

    public function obtenerTodos(){
        return $_SESSION['RegistroGalactico'];
    }

    public function obtenerPorPagina($pagina, $limite = 5) {
        $todosLosItems = $_SESSION['RegistroGalactico'];
        $totalItems = count($todosLosItems);
        
        $inicio = ($pagina - 1) * $limite;
        $corte = array_slice($todosLosItems, $inicio, $limite);

        return [
            'items' => $corte,
            'totalPaginas' => ceil($totalItems / $limite),
            'paginaActual' => $pagina
        ];
    }

    public function registrar($objeto){
        $_SESSION['RegistroGalactico'][] = $objeto;
    }

    public function buscar($id){
        foreach ($_SESSION['RegistroGalactico'] as $obj){
            if ($obj->getId() == $id){
                return $obj;
            }
        }
        return null;
    }

    public function modificar($id, $nombre, $planeta, $estabilidad, $antiguedad=null, $dureza=null, $dieta=null){
        foreach ($_SESSION['RegistroGalactico'] as $obj){
            if ($obj->getId() == $id){
                $obj->setNombre($nombre);
                $obj->setPlanetaOrigen($planeta);
                $obj->setNivelEstabilidad($estabilidad);

                if ($obj instanceof Artefacto && $antiguedad) {
                    $obj->setAntiguedad($antiguedad);
                } elseif ($obj instanceof MineralRaro && $dureza) {
                    $obj->setDureza($dureza);
                } elseif ($obj instanceof FormaDeVida && $dieta) {
                    $obj->setDieta($dieta);
                }
                return true;
            }
        }
        return false;
    }

    public function borrar($id){
        foreach ($_SESSION['RegistroGalactico'] as $i => $obj){
            if($obj->getId() == $id){
                unset($_SESSION['RegistroGalactico'][$i]);
                $_SESSION['RegistroGalactico'] = array_values($_SESSION['RegistroGalactico']);
                return true;
            }
        }
        return false;
    }
}
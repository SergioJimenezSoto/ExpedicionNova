<?php
interface iGestor {
    public function obtenerTodos();
    public function registrar($elemento);
    public function borrar($id);
}
<?php
class Cliente {
    private $nombreCliente;
    private $nitCliente;
    private $correoCliente;

    public function __construct($nombre = "", $nit = "", $correo = "") {
        $this->nombreCliente = $nombre;
        $this->nitCliente = $nit;
        $this->correoCliente = $correo;
    }

    public function getNombreCliente() {
        return $this->nombreCliente;
    }

    public function getNitCliente() {
        return $this->nitCliente;
    }

    public function getCorreoCliente() {
        return $this->correoCliente;
    }

    public function setNombreCliente($nombre) {
        $this->nombreCliente = $nombre;
    }

    public function setNitCliente($nit) {
        $this->nitCliente = $nit;
    }

    public function setCorreoCliente($correo) {
        $this->correoCliente = $correo;
    }

    public function mostrarCliente() {
        echo "Datos del Cliente:\n";
        echo "Nombre: " . $this->nombreCliente . "\n";
        echo "NIT: " . $this->nitCliente . "\n";
        echo "Correo: " . $this->correoCliente . "\n\n";
    }
}
?>

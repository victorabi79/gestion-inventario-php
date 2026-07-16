<?php
/**
 * ACTIVIDAD: Herencia en Programación Orientada a Objetos
 * * CONCEPTO 1: CLASE BASE (Superclase o Padre)
 * Contiene los atributos y métodos comunes para todos los productos.
 */
class Producto {
    public $id;
    public $nombre;
    public $precio;
    public $stock;

    public function __construct($id, $nombre, $precio, $stock) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function vender($cantidad) {
        if ($cantidad <= $this->stock) {
            $this->stock -= $cantidad;
            echo "<span style='color: green;'>[VENTA]</span> Se vendieron $cantidad unidades de: $this->nombre.<br>";
        } else {
            echo "<span style='color: red;'>[ERROR]</span> Stock insuficiente para: $this->nombre.<br>";
        }
    }

    /**
     * Método base para mostrar información que será reutilizado o sobrescrito.
     */
    public function mostrarInformacion() {
        echo "<strong>ID:</strong> $this->id | <strong>Producto:</strong> $this->nombre | <strong>Stock:</strong> $this->stock unidades | <strong>Precio:</strong> $$this->precio";
    }
}

/**
 * CONCEPTO 2: CLASE DERIVADA 1 (Subclase o Hijo)
 * 'ProductoPerecedero' hereda de 'Producto' usando la palabra 'extends'.
 */
class ProductoPerecedero extends Producto {
    // Atributo exclusivo de esta subclase
    public $fechaCaducidad;

    // Constructor de la subclase
    public function __construct($id, $nombre, $precio, $stock, $fechaCaducidad) {
        // Reutilización de código: Llamamos al constructor del padre
        parent::__construct($id, $nombre, $precio, $stock);
        // Inicializamos el atributo único
        $this->fechaCaducidad = $fechaCaducidad;
    }

    /**
     * CONCEPTO 3: Sobrescritura de Métodos (Polimorfismo)
     * Modificamos el método del padre para adaptarlo a las necesidades del hijo.
     */
    public function mostrarInformacion() {
        // Reutilizamos la salida del padre y le sumamos el dato exclusivo
        parent::mostrarInformacion();
        echo " | <strong style='color: #b45309;'>[CADUCA]:</strong> $this->fechaCaducidad";
    }

    /**
     * Método exclusivo de esta subclase
     */
    public function verificarSiEstaVencido($fechaActual) {
        if (strtotime($fechaActual) > strtotime($this->fechaCaducidad)) {
            echo "<div style='color: #991b1b;'>⚠️ ALERTA: El producto $this->nombre ya caducó. Retirar de anaquel.</div>";
        } else {
            echo "<div style='color: #166534;'>✅ El producto $this->nombre es seguro para la venta.</div>";
        }
    }
}

/**
 * CONCEPTO 4: CLASE DERIVADA 2 (Subclase o Hijo)
 * Otra clase que hereda del mismo padre pero con un comportamiento distinto.
 */
class ProductoElectronico extends Producto {
    // Atributo exclusivo
    public $mesesGarantia;

    public function __construct($id, $nombre, $precio, $stock, $mesesGarantia) {
        parent::__construct($id, $nombre, $precio, $stock);
        $this->mesesGarantia = $mesesGarantia;
    }

    // Sobrescritura del método para incluir la garantía
    public function mostrarInformacion() {
        parent::mostrarInformacion();
        echo " | <strong style='color: #0369a1;'>[GARANTÍA]:</strong> $this->mesesGarantia meses";
    }

    /**
     * Método exclusivo de esta subclase
     */
    public function extenderGarantia($mesesExtras) {
        $this->mesesGarantia += $mesesExtras;
        echo "<div style='color: #0369a1;'>🛠️ SE EXTENDIÓ LA GARANTÍA de $this->nombre por $mesesExtras meses más.</div>";
    }
}

// =========================================================================
// PROGRAMA PRINCIPAL: Comprobación de la Herencia
// =========================================================================

echo "<h2>=== SISTEMA DE INVENTARIO CON HERENCIA ===</h2>";

// Instanciación de las subclases
$leche = new ProductoPerecedero("P701", "Leche Entera 1L", 25.00, 30, "2026-07-15");
$pantalla = new ProductoElectronico("E302", "Smart TV 55", 8999.00, 5, 12);

echo "<h3>Estado Inicial de los Productos (Herencia de Métodos):</h3>";
echo "<div style='background: #f8fafc; padding: 10px; margin-bottom: 10px; border-left: 4px solid #b45309;'>";
$leche->mostrarInformacion();
echo "</div>";

echo "<div style='background: #f8fafc; padding: 10px; margin-bottom: 20px; border-left: 4px solid #0369a1;'>";
$pantalla->mostrarInformacion();
echo "</div>";

echo "<h3>Prueba de Métodos Reutilizados (Vender):</h3>";
$leche->vender(5);     // Funciona porque lo heredó del padre
$pantalla->vender(1);  // Funciona porque lo heredó del padre

echo "<h3>Prueba de Métodos Exclusivos de cada Subclase:</h3>";
// Probamos el método único de comida usando una fecha simulada
$leche->verificarSiEstaVencido("2026-07-20"); 

// Probamos el método único del electrónico
$pantalla->extenderGarantia(12);

echo "<h3>Inventario Final Actualizado:</h3>";
echo "<div style='background: #f8fafc; padding: 10px; border-left: 4px solid #b45309;'>";
$leche->mostrarInformacion(); // El stock bajó de 30 a 25
echo "</div>";
?>

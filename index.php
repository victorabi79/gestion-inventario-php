<?php
/**
 * ACTIVIDAD: Programación Orientada a Objetos en PHP
 * CONCEPTO 1: Definición de una Clase
 * Esta clase sirve como el "molde" para crear productos individuales.
 */
class Producto {
    // ATRIBUTOS: Son las propiedades o datos que guardará cada producto.
    public $id;
    public $nombre;
    public $precio;
    public $stock;

    /**
     * CONCEPTO 2: El Constructor
     * Es un método especial que se ejecuta automáticamente cuando creamos un objeto.
     * Su función es darle los valores iniciales al producto.
     */
    public function __construct($idInicial, $nombreInicial, $precioInicial, $stockInicial) {
        $this->id = $idInicial;
        $this->nombre = $nombreInicial;
        $this->precio = $precioInicial;
        $this->stock = $stockInicial;
    }

    /**
     * CONCEPTO 3: Métodos (Comportamientos)
     * Método para registrar la venta de un producto. Reduce el stock disponible.
     */
    public function vender($cantidad) {
        echo "<div style='margin-bottom: 8px;'>";
        // Validamos si tenemos suficientes unidades para vender
        if ($cantidad <= $this->stock) {
            $this->stock -= $cantidad; // Restamos la cantidad al stock actual
            echo "<strong style='color: green;'>[VENTA EXITOSA]</strong> Se vendieron $cantidad unidades de: <u>$this->nombre</u>.<br>";
        } else {
            // Mensaje de error si no hay suficiente stock
            echo "<strong style='color: red;'>[ERROR]</strong> Stock insuficiente para vender $cantidad unidades de: <u>$this->nombre</u>.<br>";
        }
        echo "</div>";
    }

    /**
     * Método para reabastecer el inventario de un producto.
     */
    public function abastecer($cantidad) {
        if ($cantidad > 0) {
            $this->stock += $cantidad; // Sumamos las nuevas unidades
            echo "<div style='margin-bottom: 8px;'><strong style='color: blue;'>[REABASTECIMIENTO]</strong> Se agregaron $cantidad unidades a: <u>$this->nombre</u>.</div>";
        }
    }

    /**
     * Método para mostrar de forma limpia la información del objeto en la pantalla.
     */
    public function mostrarInformacion() {
        echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0; background-color: #f9f9f9; border-radius: 5px; width: 300px;'>";
        echo "<strong>ID:</strong> " . $this->id . "<br>";
        echo "<strong>Producto:</strong> " . $this->nombre . "<br>";
        echo "<strong>Precio:</strong> $" . number_format($this->precio, 2) . "<br>";
        echo "<strong>Stock Actual:</strong> " . $this->stock . " unidades<br>";
        echo "</div>";
    }
}

// =========================================================================
// PROGRAMA PRINCIPAL: Aquí es donde todo cobra vida.
// =========================================================================

echo "<h2>=== SISTEMA DE GESTIÓN DE INVENTARIO ===</h2>";

// CONCEPTO 4: Instanciación de Objetos
// Aquí usamos el molde (Clase) para crear dos productos reales independientes.
$producto1 = new Producto("P001", "Laptop ASUS", 15499.00, 10);
$producto2 = new Producto("P002", "Mouse Logi", 450.00, 5);

echo "<h3>Inventario Inicial:</h3>";
$producto1->mostrarInformacion();
$producto2->mostrarInformacion();

echo "<h3>Simulando Movimientos de la Aplicación:</h3>";
// Probamos vender una cantidad válida (El stock de la laptop bajará de 10 a 7)
$producto1->vender(3);

// Probamos reabastecer el mouse (El stock del mouse subirá de 5 a 15)
$producto2->abastecer(10);

// Probamos un error: intentar vender más mouses de los que tenemos (Pedimos 20, pero solo hay 15)
$producto2->vender(20);

echo "<h3>Inventario Final Actualizado:</h3>";
// Volvemos a mostrar la información para verificar que los datos cambiaron correctamente
$producto1->mostrarInformacion();
$producto2->mostrarInformacion();
?>

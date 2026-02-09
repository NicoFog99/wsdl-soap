<?php
namespace TiendaWeb;

/**
 * Clase Operaciones
 *
 * Contiene los métodos SOAP expuestos: getPVP y getStock.
 * Los métodos están documentados con PHPDoc y la etiqueta @soap para que php2wsdl los incluya.
 *
 * @package TiendaWeb
 */
class Operaciones
{
    /**
     * Array asociativo con datos de ejemplo de la tienda.
     * Estructura:
     *  "CODIGO" => [
     *      "pvp" => float,
     *      "stock" => [ "T01" => int, "T02" => int ]
     *  ]
     *
     * @var array
     */
    private array $productos = [
        "P001" => ["pvp" => 19.99, "stock" => ["T01" => 10, "T02" => 3]],
        "P002" => ["pvp" => 49.50, "stock" => ["T01" => 0,  "T02" => 7]],
        "P003" => ["pvp" => 5.75,  "stock" => ["T01" => 25, "T02" => 50]],
        // Añade más productos si lo deseas
    ];

    /**
     * Obtener el PVP de un producto.
     *
     * @soap
     * @param string $codigoProducto Código del producto
     * @return float Devuelve el PVP si existe; devuelve -1.0 si no existe el producto
     */
    public function getPVP(string $codigoProducto): float
    {
        $codigoProducto = strtoupper(trim($codigoProducto));
        if (isset($this->productos[$codigoProducto])) {
            return (float) $this->productos[$codigoProducto]['pvp'];
        }
        // Indicador de no encontrado
        return -1.0;
    }

    /**
     * Obtener el stock de un producto en una tienda concreta.
     *
     * @soap
     * @param string $codigoProducto Código del producto
* @param string $codigoTienda Código de la tienda (por ejemplo "T01")
     * @return int Devuelve la cantidad en stock; devuelve -1 si producto o tienda no existen
     */
    public function getStock(string $codigoProducto, string $codigoTienda): int
    {
        $codigoProducto = strtoupper(trim($codigoProducto));
        $codigoTienda   = strtoupper(trim($codigoTienda));

        if (!isset($this->productos[$codigoProducto])) {
            return -1;
        }

        $stockArr = $this->productos[$codigoProducto]['stock'] ?? [];

        if (!isset($stockArr[$codigoTienda])) {
            return -1;
        }

        return (int) $stockArr[$codigoTienda];
    }
}

<?php
declare(strict_types=0);

require_once __DIR__ . '/../vendor/autoload.php';

use TiendaWeb\Operaciones;

$wsdl = __DIR__ . "/servicio.wsdl";

try {
    if (!file_exists($wsdl)) {
        throw new RuntimeException("WSDL no encontrado en: $wsdl. Generarlo con public/generarWsdl.php");
    }

    // Crear el servidor SOAP con WSDL
    $server = new SoapServer($wsdl);

    // Asociar la clase que contiene las operaciones
    $server->setClass(Operaciones::class);

    // Manejar la petición SOAP (si la hay)
    $server->handle();
} catch (Exception $e) {
    // En entorno de desarrollo mostramos el error para depuración.
    // En producción devolver un SOAP Fault apropiado.
    $fault = new SoapFault("Server", "Error en el servidor SOAP: " . $e->getMessage());
    // Si estamos en contexto de petición SOAP, deberíamos enviar el fault.
    // Aquí lo lanzamos para que el cliente lo reciba.
    header("Content-Type: text/xml; charset=utf-8");
    echo $fault->faultstring;
    exit;
}

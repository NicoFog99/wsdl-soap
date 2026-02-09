<?php
require_once __DIR__ . '/../vendor/autoload.php';

use PHP2WSDL\PHPClass2WSDL;
use TiendaWeb\Operaciones;

// La URL pública del servicio (ajusta si tu servidor usa otro host/puerto/contexto)
$serviceURI = "http://localhost/code/public/servicio.php";

// Clase totalmente calificada (PSR-4 autoload)
$className = Operaciones::class;

try {
    $wsdlGenerator = new PHPClass2WSDL($className, $serviceURI);

    // Genera el WSDL. true -> incluye solo métodos con @soap
    $wsdlGenerator->generateWSDL(true);

    // Guardar en public/servicio.wsdl
    $wsdlPath = __DIR__ . '/servicio.wsdl';
    $wsdlGenerator->save($wsdlPath);

    echo "WSDL generado correctamente en: $wsdlPath\n";
} catch (Throwable $e) {
    echo "Error generando WSDL: " . $e->getMessage() . "\n";
}

<?php
// URL del WSDL publicado (ajusta según tu host/puerto/ruta)
$wsdl = "http://localhost/code/public/servicio.wsdl";

try {
    $cliente = new SoapClient($wsdl, [
        'cache_wsdl' => WSDL_CACHE_NONE,
        'trace' => 1,
        'exceptions' => true
    ]);

    // Productos y tiendas de ejemplo
    $productos = ["P001", "P002", "P003", "P999"]; // P999 no existe para probar error
    $tiendas   = ["T01", "T02", "T99"]; // T99 no existe para probar error

} catch (SoapFault $e) {
    die("Error al conectar con el servicio SOAP: " . htmlspecialchars($e->getMessage()));
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cliente SOAP - Tienda Web</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h1 class="mb-4 text-center">Cliente SOAP - Tienda Web</h1>

    <div class="row">
        <?php foreach ($productos as $codigo): ?>
            <div class="col-md-4">
                <div class="card mb-4 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        Producto: <?= htmlspecialchars($codigo) ?>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $pvp = $cliente->getPVP($codigo);
                            if ($pvp !== -1 && $pvp !== -1.0) {
                                echo "<p><strong>PVP:</strong> $" . number_format((float)$pvp, 2) . "</p>";
                            } else {
                                echo "<p><strong>PVP:</strong> <em>No disponible</em></p>";
                            }
                        } catch (SoapFault $e) {
                            echo "<p class='text-danger'><strong>Error PVP:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
                        }

                        foreach ($tiendas as $tienda) {
                            try {
                                $stock = $cliente->getStock($codigo, $tienda);
                                if ($stock !== -1) {
                                    echo "<p><strong>Stock en tienda $tienda:</strong> " . (int)$stock . "</p>";
                                } else {
                                    echo "<p><strong>Stock en tienda $tienda:</strong> <em>No disponible</em></p>";
                                }
                            } catch (SoapFault $e) {
                                echo "<p class='text-danger'><strong>Error Stock:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>

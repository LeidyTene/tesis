<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error de importación</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fff3f3; color: #a33; padding: 2em; }
        .error-box { background: #fff; border: 1px solid #a33; padding: 2em; border-radius: 8px; }
        h1 { color: #a33; }
        pre { background: #f8d7da; padding: 1em; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="error-box">
        <h1>Error al importar el archivo Excel</h1>
        <p><strong>Mensaje:</strong> {{ $error->getMessage() }}</p>
        <p><strong>Archivo:</strong> {{ $error->getFile() }}:{{ $error->getLine() }}</p>
        <details>
            <summary>Ver traza completa</summary>
            <pre>{{ $error->getTraceAsString() }}</pre>
        </details>
        <p>Revisa el mensaje y la traza para identificar el problema. También se ha registrado en el log.</p>
    </div>
</body>
</html>
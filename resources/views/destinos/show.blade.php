<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $destino['titulo'] }} - Detalle</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        .contenedor { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .precio { color: #16a34a; font-weight: bold; font-size: 1.2em; }
        .volver { text-decoration: none; color: #2563eb; display: inline-block; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>{{ $destino['titulo'] }}</h1>
        <p><strong>Departamento:</strong> {{ $destino['departamento'] }}</p>
        <p><strong>Categoría:</strong> {{ $destino['categoria'] }}</p>
        <p class="precio">Entrada: ${{ number_format($destino['precio'], 2) }}</p>
        <p>{{ $destino['descripcion'] }}</p>
        
        <hr>
        <h3>📩 Solicitar más información</h3>
        <form action="#" method="GET">
            <p><input type="text" placeholder="Tu nombre" required></p>
            <p><input type="email" placeholder="Tu correo" required></p>
            <button type="submit">Enviar Consulta</button>
        </form>

        <a href="/" class="volver">← Volver al catálogo</a>
    </div>
</body>
</html>
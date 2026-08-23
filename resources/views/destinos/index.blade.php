<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo Turístico El Salvador</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f4f4f9; }
        h1 { color: #1e3a8a; }
        .tarjeta { background: white; padding: 20px; margin-bottom: 15px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .boton { background: #2563eb; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>
    <h1>🌴 Descubre El Salvador</h1>
    <p>Explora los mejores destinos turísticos de nuestro país:</p>

    @foreach($destinos as $lugar)
        <div class="tarjeta">
            <h2>{{ $lugar['titulo'] }}</h2>
            <p><strong>Departamento:</strong> {{ $lugar['departamento'] }}</p>
            <p><strong>Categoría:</strong> {{ $lugar['categoria'] }}</p>
            <a href="/destinos/{{ $lugar['id'] }}" class="boton">Ver Detalle</a>
        </div>
    @endforeach
</body>
</html>
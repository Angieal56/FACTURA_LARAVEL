<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de factura</title>
    <link rel="stylesheet" href="{{ asset('lib/bootstrap/css/bootstrap.min.css') }}">
</head>
<body>
    <center>
    <h1>Formulario de Factura</h1>

    <form action="{{ url('/factura') }}" method="POST">
        @csrf
        <label>Nombre del Cliente:</label><br>
        <input type="text" name="cliente" required><br><br>

        <label>Nombre del Producto:</label><br>
        <input type="text" name="producto" required><br><br>

        <label>Cantidad:</label><br>
        <input type="number" name="cantidad" required><br><br>

        <label>Precio Unitario:</label><br>
        <input type="number" step="0.01" name="precio" required><br><br>

        <label>IVA (%):</label><br>
        <input type="number" step="0.01" name="iva"><br><br>

        <button type="submit">Calcular</button>
    </form>

    @isset($resultado)
        <h2>Resultado</h2>
        <p><strong>Cliente:</strong> {{ $resultado['cliente'] }}</p>
        <p><strong>Producto:</strong> {{ $resultado['producto'] }}</p>
        <p><strong>Cantidad:</strong> {{ $resultado['cantidad'] }}</p>
        <p><strong>Precio unitario:</strong> ${{ number_format($resultado['precio'], 2) }}</p>
        <p><strong>Subtotal:</strong> ${{ number_format($resultado['subtotal'], 2) }}</p>
        <p><strong>IVA ({{ $resultado['iva'] }}%):</strong> ${{ number_format($resultado['monto_iva'], 2) }}</p>
        <p><strong>Total a pagar:</strong> ${{ number_format($resultado['total'], 2) }}</p>
    @endisset
    </center>
</body>
</html>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda API</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 18px;
        }
        .order-detail {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <h1>Welcome Blade</h1>

    @if(session('success'))
        <div class="alert-success">
            ✅ {{ session('success') }}
            <div class="order-detail">
                <strong>📦 Orden #{{ session('order_id') }}</strong> guardada correctamente en la base de datos.<br>
                <strong>💳 Método de pago:</strong> {{ session('metodo_pago') }}<br>
                <strong>👤 Usuario ID:</strong> {{ session('user_id') }}
            </div>
        </div>
    @endif

</body>
</html>
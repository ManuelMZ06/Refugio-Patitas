<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Refugio Patitas - Solicitud de Adopción</title>
    <style>
        /* Fuente y fondo */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #e6f0ff; /* azul muy suave */
            margin: 0;
            padding: 0;
            min-height: 100vh;
            color: #333;
        }

        /* Contenedor central */
        .container {
            max-width: 800px;
            margin: 40px auto;
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        }

        h1, h2 {
            text-align: center;
            color: #1e3a8a; /* azul medio */
        }

        /* Formulario */
        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #1e40af; /* azul intermedio */
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            background-color: #f0f5ff; /* fondo suave de input */
        }

        button {
            background: #60a5fa; /* azul pastel */
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #3b82f6; /* azul un poco más intenso al hover */
            transform: translateY(-2px);
        }

        /* Mensajes */
        .error {
            color: #f87171; /* rojo suave */
            font-size: 14px;
            margin-top: 5px;
        }

        .success {
            color: #4CAF50;
            font-size: 14px;
            margin-top: 5px;
        }

        /* Tabla */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #60a5fa; /* azul pastel */
            color: white;
        }

        tr:nth-child(even) {
            background-color: #e0ebff; /* azul muy claro */
        }

        tr:hover {
            background-color: #cfe0ff; /* azul claro al pasar el cursor */
        }

        hr {
            border: none;
            border-top: 2px solid #ddd;
            margin: 30px 0;
        }

        /* Encabezado con emoji */
        h1::before {
            content: "🐾 ";
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Refugio Patitas - Solicitud de Adopción</h1>
        
        <form method="POST" action="procesar.php">
            <div class="form-group">
                <label for="nombre_solicitante">Tu Nombre:</label>
                <input type="text" id="nombre_solicitante" name="nombre_solicitante" required>
            </div>
            
            <div class="form-group">
                <label for="nombre_mascota">Nombre de la Mascota:</label>
                <input type="text" id="nombre_mascota" name="nombre_mascota" required>
            </div>
            
            <div class="form-group">
                <label for="correo">Correo Electrónico:</label>
                <input type="email" id="correo" name="correo" required>
            </div>
            
            <button type="submit">Enviar Solicitud</button>
        </form>

        <hr>
        
        <h2>Solicitudes Registradas</h2>
        <?php include 'listar.php'; ?>
    </div>
</body>
</html>

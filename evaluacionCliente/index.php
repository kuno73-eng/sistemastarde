<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Clientes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: inline-block;
            width: 150px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"] {
            width: 300px;
            padding: 5px;
        }
        .cliente-section {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .resultado {
            margin-top: 30px;
            padding: 15px;
            border-radius: 5px;
            display: none;
        }
        h1, h2 {
            color: orange;
        }
        button {
            background-color: blue;
            color:white;
            border: none;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            margin: 10px 2px;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color:blue;
        }
    </style>
</head>
<body>
    <h1>Tabla  de Clientes</h1>
    
    <form method="post" action="">
        <div class="cliente-section">
            <h2>Cliente 1</h2>
            <div class="form-group">
                <label for="nombre1">Nombre del cliente:</label>
                <input type="text" id="nombre1" name="nombre1" required>
            </div>
            <div class="form-group">
                <label for="nit1">NIT:</label>
                <input type="text" id="nit1" name="nit1" required>
            </div>
            <div class="form-group">
                <label for="correo1">Correo electronico:</label>
                <input type="email" id="correo1" name="correo1" required>
            </div>
        </div>

        <div class="cliente-section">
            <h2>Cliente 2</h2>
            <div class="form-group">
                <label for="nombre2">Nombre del cliente:</label>
                <input type="text" id="nombre2" name="nombre2" required>
            </div>
            <div class="form-group">
                <label for="nit2">NIT:</label>
                <input type="text" id="nit2" name="nit2" required>
            </div>
            <div class="form-group">
                <label for="correo2">Correo electronico:</label>
                <input type="email" id="correo2" name="correo2" required>
            </div>
        </div>

        <button type="submit">Mostrar Datos</button>
    </form>

    <?php

    require_once 'Cliente.php';


    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cliente1 = new Cliente();
        $cliente2 = new Cliente();

        function limpiarEntrada($dato) {
            $dato = trim($dato);
            $dato = stripslashes($dato);
            $dato = htmlspecialchars($dato);
            return $dato;
        }

        if (isset($_POST['nombre1'])) $cliente1->setNombreCliente(limpiarEntrada($_POST['nombre1']));
        if (isset($_POST['nit1'])) $cliente1->setNitCliente(limpiarEntrada($_POST['nit1']));
        if (isset($_POST['correo1'])) $cliente1->setCorreoCliente(limpiarEntrada($_POST['correo1']));

        if (isset($_POST['nombre2'])) $cliente2->setNombreCliente(limpiarEntrada($_POST['nombre2']));
        if (isset($_POST['nit2'])) $cliente2->setNitCliente(limpiarEntrada($_POST['nit2']));
        if (isset($_POST['correo2'])) $cliente2->setCorreoCliente(limpiarEntrada($_POST['correo2']));

        echo '<div class="resultado" id="resultado" style="display:block;">';
        echo '<h2>Información de los Clientes</h2>';
        
        echo '<div class="cliente-section">';
        echo '<h3>Cliente 1:</h3>';
        $cliente1->mostrarCliente();
        echo '</div>';
        
        echo '<div class="cliente-section">';
        echo '<h3>Cliente 2:</h3>';
        $cliente2->mostrarCliente();
        echo '</div>';
        
        echo '</div>';
    }
    ?>

    <script>
        document.querySelector('form').addEventListener('submit', function() {
            document.getElementById('resultado').style.display = 'block';
        });
    </script>
</body>
</html>

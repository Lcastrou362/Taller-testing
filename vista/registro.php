<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            min-height: 100vh;
        }

        .form-container {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            margin-top: 50px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.3);
        }
    </style>
</head>

<body>

    <!-- Menú -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Taller de Testing</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="buscar_usuario.php">Buscar Usuario</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Formulario -->
    <div class="container">
        <div class="form-container mx-auto col-md-6">
            <h2 class="text-center mb-4">Registro de Usuario</h2>
            <form action="../controladores/registrar_usuario.php" method="POST">
                <div class="mb-3">
                    <input type="text" class="form-control" name="rut" placeholder="Escribe tu RUT" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="nombre" placeholder="Escribe tu nombre" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="apellido" placeholder="Escribe tu apellido" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="direccion" placeholder="Escribe tu dirección" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="ciudad" placeholder="Escribe tu ciudad" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="telefono" placeholder="Escribe tu teléfono" required>
                </div>
                <div class="mb-3">
                    <input type="email" class="form-control" name="email" placeholder="Escribe tu email" required>
                </div>
                <div class="mb-3">
                    <input type="date" class="form-control" name="fecha_nacimiento" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="estado_civil" placeholder="Escribe tu estado civil" required>
                </div>
                <div class="mb-3">
                    <input type="text" class="form-control" name="comentario" placeholder="Escribe tu comentario">
                </div>
                <button type="submit" class="btn btn-primary w-100">Guardar</button> <br> <br>
                <button type="reset" class="btn btn-primary w-100">Limpiar</button> <br> <br>
                <a href="index.php" class="btn btn-primary w-100">Cerrar</a>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
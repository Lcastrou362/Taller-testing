<?php
require_once "../modelos/conexionBD.php";
$usuario = null;
$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rut = $_POST['rut'];

    $sql = "SELECT * FROM usuario WHERE rut = :rut";
    $stmt = $conexion->prepare($sql);
    $stmt->bindParam(':rut', $rut);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        $mensaje = "No se encontró ningún usuario con RUT: $rut";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Buscar Usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">Taller de Testing</a>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="mb-4">Buscar Usuario por RUT</h2>
        <form method="POST" action="buscar_usuario.php" class="mb-4">
            <div class="mb-3">
                <label for="rut" class="form-label">RUT del usuario:</label>
                <input type="text" class="form-control" name="rut" id="rut" required placeholder="Ej: 12345678-9">
            </div>
            <button type="submit" class="btn btn-primary">Buscar</button>
            <a href="index.php" class="btn btn-secondary ms-2">Volver</a>
        </form>

        <?php if ($usuario): ?>
            <div class="alert alert-success">
                <h5>Resultado:</h5>
                <ul>
                    <li><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></li>
                    <li><strong>Apellido:</strong> <?= htmlspecialchars($usuario['apellidos']) ?></li>
                    <li><strong>Dirección:</strong> <?= htmlspecialchars($usuario['direccion']) ?></li>
                    <li><strong>Ciudad:</strong> <?= htmlspecialchars($usuario['ciudad']) ?></li>
                    <li><strong>Teléfono:</strong> <?= htmlspecialchars($usuario['telefono']) ?></li>
                    <li><strong>Email:</strong> <?= htmlspecialchars($usuario['email']) ?></li>
                    <li><strong>Fecha de nacimiento:</strong> <?= htmlspecialchars($usuario['fecha_nac']) ?></li>
                    <li><strong>Estado civil:</strong> <?= htmlspecialchars($usuario['estado_civil']) ?></li>
                    <li><strong>Comentario:</strong> <?= htmlspecialchars($usuario['comentario']) ?></li>
                </ul>
            </div>
        <?php elseif (!empty($mensaje)): ?>
            <div class="alert alert-warning"><?= $mensaje ?></div>
        <?php endif; ?>
    </div>

</body>

</html>
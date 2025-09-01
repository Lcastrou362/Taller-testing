<?php
require_once "../modelos/conexionBD.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rut = $_POST['rut'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $direccion = $_POST['direccion'];
    $ciudad = $_POST['ciudad'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $fecha_nacimiento = $_POST['fecha_nacimiento'];
    $estado_civil = $_POST['estado_civil'];
    $comentario = $_POST['comentario'];

    $sql_check = "SELECT * FROM usuario WHERE rut = :rut";
    $stmt_check = $conexion->prepare($sql_check);
    $stmt_check->bindParam(':rut', $rut);
    $stmt_check->execute();
    $usuario_existe = $stmt_check->fetch(PDO::FETCH_ASSOC);

    if (!$usuario_existe || (isset($_POST['sobrescribir']) && $_POST['sobrescribir'] == '1')) {
        // Insertar o actualizar según corresponda
        if (!$usuario_existe) {
            $sql = "INSERT INTO usuario(rut, nombre, apellidos, direccion, ciudad, telefono, email, fecha_nac, estado_civil, comentario) 
                    VALUES(:rut, :nombre, :apellido, :direccion, :ciudad, :telefono, :email, :fecha_nacimiento, :estado_civil, :comentario)";
        } else {
            $sql = "UPDATE usuario SET 
                        nombre = :nombre,
                        apellidos = :apellido,
                        direccion = :direccion,
                        ciudad = :ciudad,
                        telefono = :telefono,
                        email = :email,
                        fecha_nac = :fecha_nacimiento,
                        estado_civil = :estado_civil,
                        comentario = :comentario
                    WHERE rut = :rut";
        }

        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':rut', $rut);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':ciudad', $ciudad);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':estado_civil', $estado_civil);
        $stmt->bindParam(':comentario', $comentario);

        try {
            $stmt->execute();
            $mensaje = !$usuario_existe ? 'Usuario registrado' : 'Usuario actualizado';
            echo "<script>
                    alert('$mensaje correctamente.\\nNombre: $nombre\\nEmail: $email');
                    window.location.href = '../vista/index.php';
                  </script>";
        } catch (PDOException $e) {
            echo "<p style='color:red;'>Error al guardar: " . $e->getMessage() . "</p>";
        }
    } else {
        // Mostrar HTML con JavaScript para confirmar sobrescribir
?>
        <form id="resendForm" method="POST" action="registrar_usuario.php">
            <?php
            foreach ($_POST as $key => $value) {
                $value = htmlspecialchars($value, ENT_QUOTES);
                echo "<input type='hidden' name='$key' value='$value'>";
            }
            ?>
            <input type="hidden" name="sobrescribir" value="1">
        </form>

        <script>
            if (confirm("El usuario con RUT: <?php echo $rut; ?> ya existe. ¿Deseas sobrescribir sus datos?")) {
                document.getElementById('resendForm').submit();
            } else {
                alert("Registro cancelado.");
                window.location.href = '../vista/index.php';
            }
        </script>
<?php
    }
}
?>
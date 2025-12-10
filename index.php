<?php
require_once 'conexion.php';

// PROCESAR CREACIÓN
if (isset($_POST['guardar'])) {
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $genero = $_POST['genero'];
    $correo = $_POST['correo'];
    $ciudad = $_POST['ciudad'];
    
    $sql = "INSERT INTO personas (nombre, edad, genero, correo, ciudad) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisss", $nombre, $edad, $genero, $correo, $ciudad);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// PROCESAR ELIMINACIÓN
if (isset($_POST['eliminar_id'])) {
    $id = $_POST['eliminar_id'];
    $sql = "DELETE FROM personas WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// OBTENER TODAS LAS PERSONAS
$sql = "SELECT * FROM personas ORDER BY id ASC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD | Prueba práctica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h2 class="text-center">CRUD de Personas</h2>
    
    <!-- Formulario para crear -->
    <form method="POST" class="container my-5 border rounded p-3 w-50 shadow">
        <div class="container w-50 text-center">  
            <h4>Registrar</h4>
            <div class="mb-2">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
            </div>
            <div class="mb-2">
                <input type="number" name="edad" class="form-control" placeholder="Edad" required>
            </div>
            <div class="mb-2">
                <select name="genero" class="form-control">
                    <option value="">Género</option>
                    <option value="hombre">Hombre</option>
                    <option value="mujer">Mujer</option>
                    <option value="otro">Otro</option>
                </select>
            </div>
            <div class="mb-2">
                <input type="email" name="correo" class="form-control" placeholder="Correo" required>
            </div>
            <div class="mb-2">
                <input type="text" name="ciudad" class="form-control" placeholder="Ciudad">
            </div>
            <div class="mb-2">
                <button type="submit" name="guardar" class="btn btn-primary">Guardar</button>
            </div>
        </div>
    </form>
    
    <!-- Tabla para listar -->
    <h4>Personas registradas en la DB</h4>
    <table class="table table-bordered text-center">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Edad</th>
                <th>Género</th>
                <th>Correo</th>
                <th>Ciudad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo htmlspecialchars($row['nombre']); ?></td>
                <td><?php echo $row['edad']; ?></td>
                <td><?php echo htmlspecialchars($row['genero']); ?></td>
                <td><?php echo htmlspecialchars($row['correo']); ?></td>
                <td><?php echo htmlspecialchars($row['ciudad']); ?></td>
                <td>
                    <!-- Botón Editar -->
                    <a href="editar.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Editar</a>
                    
                    <!-- Botón Eliminar -->
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="eliminar_id" value="<?php echo $row['id']; ?>">
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('¿Eliminar esta persona?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
<?php $conn->close(); ?>
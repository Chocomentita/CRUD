<?php
require_once 'conexion.php';

$id = $_GET['id'];

// OBTENER DATOS ACTUALES
$sql = "SELECT * FROM personas WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$persona = $result->fetch_assoc();

// PROCESAR ACTUALIZACIÓN
if (isset($_POST['actualizar'])) {
    $nombre = $_POST['nombre'];
    $edad = $_POST['edad'];
    $genero = $_POST['genero'];
    $correo = $_POST['correo'];
    $ciudad = $_POST['ciudad'];
    
    $sql = "UPDATE personas SET nombre=?, edad=?, genero=?, correo=?, ciudad=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisssi", $nombre, $edad, $genero, $correo, $ciudad, $id);
    
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD | Editar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4 border rounded p-3 w-50 shadow">
    <h2 class="text-center">Editar persona</h2>
    <form method="POST" class="container w-50 text-center">
        <div class="mb-2">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" 
                   value="<?php echo htmlspecialchars($persona['nombre']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Edad</label>
            <input type="number" name="edad" class="form-control" 
                    value="<?php echo $persona['edad']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Género</label>
            <select name="genero" class="form-control">
                <option value="hombre" <?php echo $persona['genero'] == 'hombre' ? 'selected' : ''; ?>>Hombre</option>
                <option value="mujer" <?php echo $persona['genero'] == 'mujer' ? 'selected' : ''; ?>>Mujer</option>
                <option value="otro" <?php echo $persona['genero'] == 'otro' ? 'selected' : ''; ?>>Otro</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" 
                    value="<?php echo htmlspecialchars($persona['correo']); ?>" required>
        </div>
        
        <div class="mb-3">
            <label>Ciudad</label>
            <input type="text" name="ciudad" class="form-control" 
                    value="<?php echo htmlspecialchars($persona['ciudad']); ?>">
        </div>
        
        <button type="submit" name="actualizar" class="btn btn-primary">Guardar</button>
        <a href="index.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
<?php $conn->close(); ?>
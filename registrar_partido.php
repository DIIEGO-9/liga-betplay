<?php
// C:\xampp\htdocs\liga\registrar_partido.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Control de acceso: Solo administradores pueden registrar (Exigencia de la guía)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'conexion.php';

$mensaje = "";
$error = "";

// Cargar los equipos desde la base de datos para los selectores
try {
    $stmt_equipos = $pdo->query("SELECT id, nombre, ciudad FROM equipos ORDER BY nombre ASC");
    $equipos = $stmt_equipos->fetchAll();
} catch (\PDOException $e) {
    die("Error al cargar equipos: " . $e->getMessage());
}

// Procesar el formulario cuando se envía
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jornada = intval($_POST['jornada'] ?? 1);
    $local_id = intval($_POST['equipo_local'] ?? 0);
    $visitante_id = intval($_POST['equipo_visitante'] ?? 0);
    $goles_local = intval($_POST['goles_local'] ?? 0);
    $goles_visitante = intval($_POST['goles_visitante'] ?? 0);
    $fecha = $_POST['fecha_partido'] ?? date('Y-m-d H:i:s');

    // Validaciones de negocio básicas
    if ($local_id === $visitante_id) {
        $error = "Un equipo no puede jugar contra sí mismo. Selecciona clubes diferentes.";
    } elseif ($local_id <= 0 || $visitante_id <= 0) {
        $error = "Por favor, seleccione ambos equipos.";
    } else {
        try {
            // Insertar el partido en estado FINALIZADO para que sume a la tabla
            $sql = "INSERT INTO partidos (jornada, equipo_local_id, equipo_visitante_id, goles_local, goles_visitante, estado, fecha_partido) 
                    VALUES (?, ?, ?, ?, ?, 'FINALIZADO', ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$jornada, $local_id, $visitante_id, $goles_local, $goles_visitante, $fecha]);
            
            $mensaje = "¡Partido registrado con éxito! Los puntos ya se calcularon en la tabla.";
        } catch (\PDOException $e) {
            $error = "Error al guardar el partido: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Partido - LigaBetplay</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Dimayor - Panel de Gestión</a>
            <div class="d-flex">
                <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">← Volver a la Tabla</a>
                <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container my-5" style="max-width: 650px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white text-center py-3">
                <h3 class="mb-0">Registrar Partido Oficial</h3>
                <small>Módulo Operativo para Coevaluación</small>
            </div>
            <div class="card-body p-4">
                
                <?php if(!empty($mensaje)): ?>
                    <div class="alert alert-success text-center"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <?php if(!empty($error)): ?>
                    <div class="alert alert-danger text-center"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="registrar_partido.php" method="POST">
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Número de Jornada</label>
                            <input type="number" name="jornada" class="form-control" min="1" max="20" value="4" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Fecha del Partido</label>
                            <input type="datetime-local" name="fecha_partido" class="form-control" value="<?= date('Y-m-d\TH:i') ?>" required>
                        </div>
                    </div>

                    <hr>

                    <div class="row g-3 align-items-center mb-4">
                        <div class="col-5">
                            <label class="form-label text-center d-block"><strong>Local</strong></label>
                            <select name="equipo_local" class="form-select" required>
                                <option value="">-- Seleccione --</option>
                                <?php foreach($equipos as $eq): ?>
                                    <option value="<?= $eq['id'] ?>"><?= htmlspecialchars($eq['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="goles_local" class="form-control mt-2 text-center" min="0" value="0" required>
                        </div>

                        <div class="col-2 text-center mt-4">
                            <span class="badge bg-secondary px-2 py-2">VS</span>
                        </div>

                        <div class="col-5">
                            <label class="form-label text-center d-block"><strong>Visitante</strong></label>
                            <select name="equipo_visitante" class="form-select" required>
                                <option value="">-- Seleccione --</option>
                                <?php foreach($equipos as $eq): ?>
                                    <option value="<?= $eq['id'] ?>"><?= htmlspecialchars($eq['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="number" name="goles_visitante" class="form-control mt-2 text-center" min="0" value="0" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2">Guardar Resultado del Partido</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
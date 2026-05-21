<?php
// C:\xampp\htdocs\liga\dashboard.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Validar que el usuario esté logueado (Requisito estricto de la guía)
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
unset($_SESSION['test_mode']);

require_once 'conexion.php';

// CONSULTA AVANZADA: Genera la tabla de posiciones en tiempo real calculando puntos y goles
$sql_posiciones = "
    SELECT 
        e.id,
        e.nombre,
        e.ciudad,
        e.escudo_url,
        COUNT(p.id) AS PJ,
        SUM(CASE 
            WHEN (p.equipo_local_id = e.id AND p.goles_local > p.goles_visitante) OR 
                 (p.equipo_visitante_id = e.id AND p.goles_visitante > p.goles_local) THEN 1 
            ELSE 0 
        END) AS PG,
        SUM(CASE 
            WHEN p.goles_local = p.goles_visitante THEN 1 
            ELSE 0 
        END) AS PE,
        SUM(CASE 
            WHEN (p.equipo_local_id = e.id AND p.goles_local < p.goles_visitante) OR 
                 (p.equipo_visitante_id = e.id AND p.goles_visitante < p.goles_local) THEN 1 
            ELSE 0 
        END) AS PP,
        SUM(CASE WHEN p.equipo_local_id = e.id THEN p.goles_local ELSE p.goles_visitante END) AS GF,
        SUM(CASE WHEN p.equipo_local_id = e.id THEN p.goles_visitante ELSE p.goles_local END) AS GC,
        (SUM(CASE WHEN p.equipo_local_id = e.id THEN p.goles_local ELSE p.goles_visitante END) - 
         SUM(CASE WHEN p.equipo_local_id = e.id THEN p.goles_visitante ELSE p.goles_local END)) AS GD,
        SUM(CASE 
            WHEN (p.equipo_local_id = e.id AND p.goles_local > p.goles_visitante) OR 
                 (p.equipo_visitante_id = e.id AND p.goles_visitante > p.goles_local) THEN 3
            WHEN p.goles_local = p.goles_visitante THEN 1
            ELSE 0 
        END) AS Pts
    FROM equipos e
    LEFT JOIN partidos p ON (e.id = p.equipo_local_id OR e.id = p.equipo_visitante_id) AND p.estado = 'FINALIZADO'
    GROUP BY e.id
    ORDER BY Pts DESC, GD DESC, GF DESC;
";

try {
    $stmt = $pdo->query($sql_posiciones);
    $tabla_posiciones = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Error al procesar la tabla de posiciones: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - LigaBetplayDB</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Dimayor - Panel LigaBetplay</a>
<div class="d-flex align-items-center">
    <span class="text-white me-3">Usuario: <strong><?= htmlspecialchars($_SESSION['username']) ?></strong> (<?= strtoupper($_SESSION['rol']) ?>)</span>
    <a href="registrar_partido.php" class="btn btn-success btn-sm me-2">+ Registrar Partido</a>
    <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
</div>
        </div>
    </nav>

    <div class="container my-5">
        <div class="row mb-4">
            <div class="col">
                <h1 class="h2">Tabla de Posiciones Oficial</h1>
                <p class="text-muted">Calculada automáticamente mediante consultas relacionales multitabla para la coevaluación.</p>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-striped table-hover align-middle mb-0 text-center">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 60px;">Pos</th>
                            <th class="text-start">Equipo</th>
                            <th>PJ</th>
                            <th>PG</th>
                            <th>PE</th>
                            <th>PP</th>
                            <th>GF</th>
                            <th>GC</th>
                            <th>GD</th>
                            <th>Pts</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $pos = 1; foreach($tabla_posiciones as $fila): ?>
                        <tr>
                            <td><strong><?= $pos++ ?></strong></td>
                            <td class="text-start">
                                <?php if(!empty($fila['escudo_url'])): ?>
                                    <img src="<?= htmlspecialchars($fila['escudo_url']) ?>" alt="Escudo" style="width: 25px; height: 25px;" class="me-2" onerror="this.style.display='none';">
                                <?php endif; ?>
                                <?= htmlspecialchars($fila['nombre']) ?> <small class="text-muted">(<?= htmlspecialchars($fila['ciudad']) ?>)</small>
                            </td>
                            <td><?= $fila['PJ'] ?></td>
                            <td><?= $fila['PG'] ?></td>
                            <td><?= $fila['PE'] ?></td>
                            <td><?= $fila['PP'] ?></td>
                            <td><?= $fila['GF'] ?></td>
                            <td><?= $fila['GC'] ?></td>
                            <td class="<?= $fila['GD'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                <?= $fila['GD'] > 0 ? '+'.$fila['GD'] : $fila['GD'] ?>
                            </td>
                            <td><strong><?= $fila['Pts'] ?></strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
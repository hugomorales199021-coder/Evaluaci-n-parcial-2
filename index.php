<?php
require 'conexion.php';

$mensaje = "";

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear_estudiante') {
        $sql = "INSERT INTO Estudiantes (nombre, apellido, fecha_nacimiento, grado) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['nombre'], $_POST['apellido'], $_POST['fecha_nacimiento'], $_POST['grado']]);
        $mensaje = "Estudiante registrado correctamente.";
    } 
    elseif ($accion === 'crear_profesor') {
        $sql = "INSERT INTO Profesores (nombre, apellido, especialidad, email) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['nombre'], $_POST['apellido'], $_POST['especialidad'], $_POST['email']]);
        $mensaje = "Profesor registrado correctamente.";
    } 
    elseif ($accion === 'asignar_clase') {
        $sql = "INSERT INTO Asignaciones (estudiante_id, profesor_id, materia, horario) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$_POST['estudiante_id'], $_POST['profesor_id'], $_POST['materia'], $_POST['horario']]);
        $mensaje = "Clase asignada correctamente.";
    }
}

// Consultar registros para desplegar en listas y tablas
$estudiantes = $pdo->query("SELECT * FROM Estudiantes ORDER BY apellido ASC")->fetchAll(PDO::FETCH_ASSOC);
$profesores = $pdo->query("SELECT * FROM Profesores ORDER BY apellido ASC")->fetchAll(PDO::FETCH_ASSOC);

$sqlAsignaciones = "
    SELECT a.asignacion_id, a.materia, a.horario,
           CONCAT(e.nombre, ' ', e.apellido) AS estudiante, e.grado,
           CONCAT(p.nombre, ' ', p.apellido) AS profesor, p.especialidad
    FROM Asignaciones a
    INNER JOIN Estudiantes e ON a.estudiante_id = e.estudiante_id
    INNER JOIN Profesores p ON a.profesor_id = p.profesor_id
    ORDER BY a.asignacion_id DESC";
$asignaciones = $pdo->query($sqlAsignaciones)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión Escolar</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <h1 class="mb-4 text-center">Sistema de Gestión de Escuelas</h1>

    <?php if ($mensaje): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Formulario Estudiantes -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">Registrar Estudiante</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="accion" value="crear_estudiante">
                        <div class="mb-2">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Grado</label>
                            <input type="text" name="grado" class="form-control" placeholder="Ej: 10mo EGB" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Guardar Estudiante</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulario Profesores -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">Registrar Profesor</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="accion" value="crear_profesor">
                        <div class="mb-2">
                            <label class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Apellido</label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Especialidad</label>
                            <input type="text" name="especialidad" class="form-control" placeholder="Ej: Matemáticas" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Guardar Profesor</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Formulario Asignaciones -->
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white">Asignar Clase</div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="accion" value="asignar_clase">
                        <div class="mb-2">
                            <label class="form-label">Estudiante</label>
                            <select name="estudiante_id" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($estudiantes as $est): ?>
                                    <option value="<?= $est['estudiante_id'] ?>">
                                        <?= htmlspecialchars($est['apellido'] . ' ' . $est['nombre'] . ' (' . $est['grado'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Profesor</label>
                            <select name="profesor_id" class="form-select" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($profesores as $prof): ?>
                                    <option value="<?= $prof['profesor_id'] ?>">
                                        <?= htmlspecialchars($prof['apellido'] . ' ' . $prof['nombre'] . ' - ' . $prof['especialidad']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Materia</label>
                            <input type="text" name="materia" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Horario</label>
                            <input type="text" name="horario" class="form-control" placeholder="Ej: Lun-Mie 08:00" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100">Asignar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de Asignaciones Activas -->
    <div class="card shadow-sm mt-4">
        <div class="card-header bg-secondary text-white">Clases Asignadas</div>
        <div class="card-body table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Estudiante</th>
                        <th>Grado</th>
                        <th>Materia</th>
                        <th>Profesor</th>
                        <th>Horario</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($asignaciones)): ?>
                        <tr><td colspan="6" class="text-center text-muted">No hay clases asignadas aún.</td></tr>
                    <?php else: ?>
                        <?php foreach ($asignaciones as $asig): ?>
                            <tr>
                                <td><?= $asig['asignacion_id'] ?></td>
                                <td><?= htmlspecialchars($asig['estudiante']) ?></td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($asig['grado']) ?></span></td>
                                <td><strong><?= htmlspecialchars($asig['materia']) ?></strong></td>
                                <td><?= htmlspecialchars($asig['profesor']) ?> (<?= htmlspecialchars($asig['especialidad']) ?>)</td>
                                <td><?= htmlspecialchars($asig['horario']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>

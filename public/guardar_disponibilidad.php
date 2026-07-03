<?php
require "../app/config/database.php";
require "../app/config/session.php";
require "../app/helpers/auth.php";

checkAuth();

$id_profesor = $_SESSION['profesor']['id'];
$observacion_general = $_POST['observacion_general'] ?? '';

try {

    $pdo->beginTransaction();

    /* =====================================================
       1. HORARIOS (UPSERT - SIN DELETE)
    ===================================================== */

    $horas = $_POST['horas'] ?? [];

    foreach ($horas as $dia => $rango) {

        // Si no hay datos, no se procesa
        if (empty($rango['inicio']) || empty($rango['fin'])) {
            continue;
        }

        $stmt = $pdo->prepare("
            INSERT INTO disponibilidad (
                id_profesor,
                dia_semana,
                hora_inicio,
                hora_fin
            )
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                hora_inicio = VALUES(hora_inicio),
                hora_fin = VALUES(hora_fin)
        ");

        $stmt->execute([
            $id_profesor,
            $dia,
            $rango['inicio'],
            $rango['fin']
        ]);
    }

    /* =====================================================
       2. CARRERAS (SYNC SIMPLE - sigue usando replace)
    ===================================================== */

    $stmt = $pdo->prepare("DELETE FROM profesor_carrera WHERE id_profesor = ?");
    $stmt->execute([$id_profesor]);

    foreach ($_POST['carreras'] ?? [] as $id_carrera) {

        $stmt = $pdo->prepare("
            INSERT INTO profesor_carrera (id_profesor, id_carrera)
            VALUES (?, ?)
        ");

        $stmt->execute([$id_profesor, $id_carrera]);
    }

    /* =====================================================
       3. CURSOS (SYNC SIMPLE)
    ===================================================== */

    $stmt = $pdo->prepare("DELETE FROM profesor_curso WHERE id_profesor = ?");
    $stmt->execute([$id_profesor]);

    foreach ($_POST['cursos'] ?? [] as $id_curso) {

        $stmt = $pdo->prepare("
            INSERT INTO profesor_curso (id_profesor, id_curso)
            VALUES (?, ?)
        ");

        $stmt->execute([$id_profesor, $id_curso]);
    }

    /* =====================================================
       4. PROFESORES (UN SOLO UPDATE CONSOLIDADO)
    ===================================================== */

    $stmt = $pdo->prepare("
        UPDATE profesores
        SET 
            observacion_general = ?,
            fecha_actualizacion_disponibilidad = NOW()
        WHERE id = ?
    ");

    $stmt->execute([
        $observacion_general,
        $id_profesor
    ]);

    $pdo->commit();

} catch (Exception $e) {

    $pdo->rollBack();
    die("Error al guardar disponibilidad: " . $e->getMessage());
}

header("Location: dashboard.php");
exit;
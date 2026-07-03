<?php

require_once "../../../app/config/database.php";
require_once "../../../app/config/session.php";
require_once "../../../app/helpers/auth.php";

checkAuth();

header('Content-Type: application/json; charset=utf-8');

$idCarrera = $_GET['id_carrera'] ?? 0;

$stmt = $pdo->prepare("
    SELECT
        id,
        nombre_curso
    FROM cursos
    WHERE estado = 1
    AND id_carrera = ?
    ORDER BY nombre_curso
");

$stmt->execute([$idCarrera]);

echo json_encode($stmt->fetchAll());
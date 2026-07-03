<?php
require "../app/config/database.php";

$id_carrera = $_GET['id_carrera'] ?? 0;

$stmt = $pdo->prepare("
    SELECT id, nombre_curso
    FROM cursos
    WHERE id_carrera = ?
    AND estado = 1
");

$stmt->execute([$id_carrera]);

echo json_encode($stmt->fetchAll());
<?php

require_once "../../../app/config/database.php";
require_once "../../../app/config/session.php";
require_once "../../../app/helpers/auth.php";

checkAuth();

header('Content-Type: application/json; charset=utf-8');

$stmt = $pdo->query("
    SELECT
        id,
        nombre_carrera
    FROM carreras
    WHERE estado = 1
    ORDER BY nombre_carrera
");

echo json_encode($stmt->fetchAll());
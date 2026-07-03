<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json; charset=utf-8');

require_once "../../../app/config/database.php";
require_once "../../../app/config/session.php";
require_once "../../../app/helpers/auth.php";

checkAuth();

/*=====================================================
=            DATATABLES
=====================================================*/

$draw   = isset($_POST['draw']) ? (int)$_POST['draw'] : 1;
$start  = isset($_POST['start']) ? (int)$_POST['start'] : 0;
$length = isset($_POST['length']) ? (int)$_POST['length'] : 10;

$busqueda = trim($_POST['busqueda'] ?? '');
$carrera  = (int)($_POST['carrera'] ?? 0);
$curso    = (int)($_POST['curso'] ?? 0);

/*=====================================================
=            WHERE DINÁMICO
=====================================================*/

$where = [];
$params = [];

/* Buscar por código, nombres o apellidos */

if ($busqueda != "") {

    $where[] = "(
        p.codigo_docente LIKE ?
        OR p.nombres LIKE ?
        OR p.apellidos LIKE ?
    )";

    $buscar = "%{$busqueda}%";

    $params[] = $buscar;
    $params[] = $buscar;
    $params[] = $buscar;
}

/* Filtrar por carrera */

if ($carrera > 0) {

    $where[] = "
        EXISTS (
            SELECT 1
            FROM profesor_carrera pc
            WHERE pc.id_profesor = p.id
            AND pc.id_carrera = ?
        )
    ";

    $params[] = $carrera;
}

/* Filtrar por curso */

if ($curso > 0) {

    $where[] = "
        EXISTS (
            SELECT 1
            FROM profesor_curso pc
            WHERE pc.id_profesor = p.id
            AND pc.id_curso = ?
        )
    ";

    $params[] = $curso;
}

$sqlWhere = "";

if (!empty($where)) {

    $sqlWhere = "WHERE " . implode(" AND ", $where);

}

/*=====================================================
=            TOTAL REGISTROS
=====================================================*/

$total = $pdo
    ->query("SELECT COUNT(*) FROM profesores")
    ->fetchColumn();

/*=====================================================
=            TOTAL FILTRADO
=====================================================*/

$sql = "
SELECT COUNT(*)
FROM v_profesor_detalle p
$sqlWhere
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$recordsFiltered = $stmt->fetchColumn();

/*=====================================================
=            DATOS
=====================================================*/

$sql = "
SELECT
    p.*
FROM v_profesor_detalle p

$sqlWhere

ORDER BY
    p.apellidos,
    p.nombres

LIMIT ?, ?
";

/*
    LIMIT también se envía como parámetro
*/

$paramsDatos = $params;

$paramsDatos[] = $start;
$paramsDatos[] = $length;

$stmt = $pdo->prepare($sql);

/*
    Bind manual para que LIMIT sea INTEGER
*/

$pos = 1;

foreach ($params as $valor) {

    $stmt->bindValue($pos++, $valor);

}

$stmt->bindValue($pos++, $start, PDO::PARAM_INT);
$stmt->bindValue($pos++, $length, PDO::PARAM_INT);

$stmt->execute();

$data = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $row["acciones"] = '
        <a href="ver_profesor.php?id=' . $row["id"] . '" class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-brand-950 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition-colors shadow-sm">
            Ver Ficha
            <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
   ';

    $data[] = $row;
}

/*=====================================================
=            RESPUESTA
=====================================================*/

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => (int)$total,
    "recordsFiltered" => (int)$recordsFiltered,
    "data" => $data
]);
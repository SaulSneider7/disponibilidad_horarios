<?php
require "../app/config/database.php";
require "../app/config/session.php";

$tipo_usuario = $_POST['tipo_usuario'] ?? '';

if ($tipo_usuario === '') {
    header("Location: index.php?error=2");
    exit;
}

if ($tipo_usuario === 'profesor') {
    
    $codigo = $_POST['codigo_docente'] ?? '';

    if ($codigo === '') {
        header("Location: index.php?error=2");
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT id, codigo_docente, nombres, apellidos
        FROM profesores
        WHERE codigo_docente = ?
        AND estado = 1
        LIMIT 1
    ");

    $stmt->execute([$codigo]);
    $profesor = $stmt->fetch();

    if (!$profesor) {
        header("Location: index.php?error=1");
        exit;
    }

    $_SESSION['role'] = 'profesor';
    $_SESSION['profesor'] = $profesor;

    header("Location: dashboard.php");
    exit;

} elseif ($tipo_usuario === 'admin') {

    // Sembrar administrador por defecto si la tabla está vacía
    $stmt = $pdo->query("SELECT COUNT(*) FROM administradores");
    if ($stmt->fetchColumn() == 0) {
        $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $insertStmt = $pdo->prepare("
            INSERT INTO administradores (usuario, password, nombres, apellidos)
            VALUES ('admin', ?, 'Coordinador', 'Académico')
        ");
        $insertStmt->execute([$hashedPassword]);
    }

    $usuario = $_POST['usuario'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($usuario === '' || $password === '') {
        header("Location: index.php?error=2");
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT id, usuario, password, nombres, apellidos
        FROM administradores
        WHERE usuario = ?
        AND estado = 1
        LIMIT 1
    ");

    $stmt->execute([$usuario]);
    $admin = $stmt->fetch();

    if (!$admin || !password_verify($password, $admin['password'])) {
        header("Location: index.php?error=1");
        exit;
    }

    $_SESSION['role'] = 'admin';
    $_SESSION['admin'] = $admin;

    // Redirigir al inicio del panel de administración
    header("Location: admin/profesores.php");
    exit;

} else {
    header("Location: index.php?error=2");
    exit;
}
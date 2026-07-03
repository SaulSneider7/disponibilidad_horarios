<?php
$bp = $base_path ?? './';
$current_page = basename($_SERVER['SCRIPT_NAME']);
$is_admin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;

$role = $_SESSION['role'] ?? '';
$nombre_usuario = 'Docente Invitado';
$iniciales = 'D';
$subtitulo = 'Docente';

if ($role === 'profesor' && isset($_SESSION['profesor'])) {
    $profesor = $_SESSION['profesor'];
    $nombre_usuario = $profesor['nombres'] . ' ' . $profesor['apellidos'];
    $iniciales = mb_substr($profesor['nombres'], 0, 1) . mb_substr($profesor['apellidos'], 0, 1);
    $subtitulo = 'Docente Activo';
} elseif ($role === 'admin' && isset($_SESSION['admin'])) {
    $admin = $_SESSION['admin'];
    $nombre_usuario = $admin['nombres'] . ' ' . $admin['apellidos'];
    $iniciales = mb_substr($admin['nombres'], 0, 1) . mb_substr($admin['apellidos'], 0, 1);
    $subtitulo = 'Administrador';
}
?>

<!-- HEADER MÓVIL (Visible solo en pantallas pequeñas) -->
<header class="flex md:hidden items-center justify-between bg-brand-950 text-white px-5 py-4 border-b border-brand-900 shadow-md z-30">
    <div class="flex items-center gap-3">
        <div class="h-9 w-9 rounded-lg bg-white flex items-center justify-center text-brand-950 font-bold shadow-inner">
            <span class="text-xs tracking-wider">S</span>
        </div>
        <div>
            <h1 class="font-bold tracking-tight text-sm">Disponibilidad</h1>
            <p class="text-[10px] text-brand-300 font-medium tracking-wide">PORTAL DOCENTE</p>
        </div>
    </div>
    <button id="toggleMobileSidebar" class="p-2 rounded-lg bg-brand-900 text-white hover:bg-brand-800 transition-colors focus:outline-none">
        <i class="fa-solid fa-bars text-lg"></i>
    </button>
</header>

<!-- BACKDROP MÓVIL -->
<div id="mobileSidebarBackdrop" class="fixed inset-0 bg-slate-950/50 backdrop-blur-sm z-40 hidden transition-opacity duration-300 ease-in-out md:hidden"></div>

<!-- ASIDE / BARRA LATERAL (Responsive) -->
<aside id="sidebarMenu" class="fixed inset-y-0 left-0 w-72 bg-brand-950 text-white flex flex-col justify-between border-r border-brand-900 shadow-2xl z-50 transform -translate-x-full md:translate-x-0 md:static md:h-screen md:w-72 md:flex-shrink-0 transition-transform duration-300 ease-in-out">
    
    <!-- Contenido Superior -->
    <div class="flex flex-col flex-1 overflow-y-auto">
        
        <!-- Logo e Información del Sistema -->
        <div class="px-6 py-6 border-b border-brand-900 hidden md:block">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-white flex items-center justify-center text-brand-950 font-extrabold shadow-md">
                    <span class="text-base tracking-widest">S</span>
                </div>
                <div>
                    <h2 class="font-extrabold text-base tracking-tight leading-tight">SENATI</h2>
                    <p class="text-xs text-brand-300 font-semibold tracking-wider">Disponibilidad Horaria</p>
                </div>
            </div>
        </div>

        <!-- Perfil de Usuario en Sidebar -->
        <div class="p-5 border-b border-brand-900 bg-brand-900/20">
            <div class="flex items-center gap-3">
                <div class="h-11 w-11 rounded-full bg-gradient-to-tr from-accent-500 to-amber-400 text-white flex items-center justify-center font-bold text-sm shadow-md border-2 border-brand-900 flex-shrink-0">
                    <?= htmlspecialchars($iniciales) ?>
                </div>
                <div class="overflow-hidden">
                    <p class="text-xs text-brand-300 font-medium"><?= htmlspecialchars($subtitulo) ?></p>
                    <h3 class="font-bold text-sm text-slate-100 truncate hover:text-white transition-colors" title="<?= htmlspecialchars($nombre_usuario) ?>">
                        <?= htmlspecialchars($nombre_usuario) ?>
                    </h3>
                </div>
            </div>
        </div>

        <!-- Menú de Navegación -->
        <nav class="flex-1 px-4 py-6 space-y-7">
            <!-- Sección Profesor (Docente) -->
            <?php if ($role === 'profesor'): ?>
            <div>
                <p class="px-3 text-[10px] font-bold tracking-wider text-brand-400 uppercase mb-3">Docente</p>
                <div class="space-y-1">
                    <a href="<?= $bp ?>dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 <?= ($current_page == 'dashboard.php' && !$is_admin) ? 'bg-accent-950 text-white shadow-md' : 'text-brand-200 hover:bg-brand-900 hover:text-white' ?>">
                        <span class="w-5 text-center"><i class="fa-solid fa-house text-sm"></i></span>
                        Inicio
                    </a>
                    <a href="<?= $bp ?>disponibilidad.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 <?= ($current_page == 'disponibilidad.php') ? 'bg-accent-950 text-white shadow-md' : 'text-brand-200 hover:bg-brand-900 hover:text-white' ?>">
                        <span class="w-5 text-center"><i class="fa-solid fa-calendar-plus text-sm"></i></span>
                        Registrar Horas
                    </a>
                    <a href="<?= $bp ?>ver_disponibilidad.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 <?= ($current_page == 'ver_disponibilidad.php' && !$is_admin) ? 'bg-accent-950 text-white shadow-md' : 'text-brand-200 hover:bg-brand-900 hover:text-white' ?>">
                        <span class="w-5 text-center"><i class="fa-solid fa-calendar-days text-sm"></i></span>
                        Mi Disponibilidad
                    </a>
                </div>
            </div>
            <?php endif; ?>

            <!-- Sección Administrador -->
            <?php if ($role === 'admin'): ?>
            <div>
                <p class="px-3 text-[10px] font-bold tracking-wider text-brand-400 uppercase mb-3">Administración</p>
                <div class="space-y-1">
                    <a href="<?= $bp ?>admin/profesores.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 <?= ($current_page == 'profesores.php') ? 'bg-accent-950 text-white shadow-md' : 'text-brand-200 hover:bg-brand-900 hover:text-white' ?>">
                        <span class="w-5 text-center"><i class="fa-solid fa-users-gear text-sm"></i></span>
                        Ver Profesores
                    </a>
                    <a href="<?= $bp ?>admin/dashboard.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-semibold transition-all duration-150 <?= ($current_page == 'dashboard.php' && $is_admin) ? 'bg-accent-950 text-white shadow-md' : 'text-brand-200 hover:bg-brand-900 hover:text-white' ?>">
                        <span class="w-5 text-center"><i class="fa-solid fa-magnifying-glass text-sm"></i></span>
                        Buscar por Curso
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </nav>
    </div>

    <!-- Botón Cerrar Sesión (Inferior) -->
    <div class="p-4 border-t border-brand-900 bg-brand-950">
        <a href="<?= $bp ?>logout.php" class="flex items-center gap-3 px-3 py-3 rounded-lg text-sm font-semibold text-rose-300 hover:bg-rose-950/30 hover:text-rose-100 transition-all duration-150">
            <span class="w-5 text-center"><i class="fa-solid fa-right-from-bracket text-sm"></i></span>
            Cerrar Sesión
        </a>
    </div>
</aside>

<!-- CONTENEDOR PRINCIPAL (Se cierra en footer.php) -->
<main class="flex-1 flex flex-col h-screen overflow-hidden">

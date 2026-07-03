<?php
require "../app/config/session.php";
require "../app/helpers/auth.php";

checkAuth();

$profesor = $_SESSION['profesor'];
$pageTitle = "Panel Principal";
$base_path = "./";

// Cargar la cabecera común y la barra lateral
require "components/navbar.php";
require "components/sidebar.php";
?>

<!-- CABECERA DE LA PÁGINA -->
<div class="bg-white border-b border-slate-200 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 flex-shrink-0">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Panel Principal</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Bienvenido al sistema de horarios de la institución.</p>
    </div>
    <div class="flex items-center gap-2 text-xs font-semibold text-slate-600 bg-slate-100 px-3.5 py-2 rounded-xl border border-slate-200 self-start sm:self-auto shadow-sm">
        <i class="fa-solid fa-clock text-slate-500"></i>
        <span>Acceso actual: <?= date('d/m/Y') ?></span>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL SCROLLABLE -->
<div class="flex-1 overflow-y-auto p-6 space-y-6">

    <!-- TARJETA DE BIENVENIDA CON GRADIENTE -->
    <div class="relative bg-gradient-to-r from-brand-950 to-brand-800 rounded-3xl p-6 md:p-8 text-white shadow-xl overflow-hidden">
        <!-- Fondo Decorativo -->
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-accent-500/10 rounded-full blur-3xl"></div>
        <div class="absolute right-10 top-5 text-brand-900/20 text-9xl font-extrabold select-none"><i class="fa-solid fa-graduation-cap"></i></div>
        
        <div class="max-w-xl z-10 relative">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-accent-950 text-white shadow-md mb-4 border border-accent-700/50">
                <i class="fa-solid fa-star"></i> SENATI Activo
            </span>
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                ¡Hola, <?= htmlspecialchars($profesor['nombres']) ?>!
            </h3>
            <p class="mt-2 text-sm text-brand-100 leading-relaxed font-medium">
                Desde este portal puedes gestionar y actualizar tu disponibilidad de horarios, carreras y cursos asignados para el próximo periodo académico. Asegúrate de registrar tus horas disponibles a tiempo.
            </p>
        </div>
    </div>

    <!-- REJILLA DE ACCESOS DIRECTOS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Tarjeta 1: Registrar disponibilidad -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-brand-200 transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="h-12 w-12 rounded-xl bg-blue-50 text-brand-600 flex items-center justify-center text-xl font-bold mb-5 shadow-inner group-hover:bg-brand-950 group-hover:text-white transition-colors duration-200">
                    <i class="fa-solid fa-calendar-plus"></i>
                </div>
                <h4 class="text-base font-bold text-slate-800 group-hover:text-brand-950 transition-colors">
                    Registrar Disponibilidad
                </h4>
                <p class="text-xs text-slate-500 font-medium mt-2 leading-relaxed">
                    Selecciona las carreras y cursos que tienes asignados, define tu rango de horas disponibles para cada día de la semana (Lunes a Sábado), e ingresa observaciones adicionales.
                </p>
            </div>
            <div class="mt-6 pt-5 border-t border-slate-100">
                <a href="disponibilidad.php" class="inline-flex items-center gap-2 text-xs font-bold text-brand-600 hover:text-brand-800 group-hover:translate-x-1 transition-transform">
                    Comenzar registro
                    <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>
        </div>

        <!-- Tarjeta 2: Ver disponibilidad -->
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-brand-200 transition-all duration-200 flex flex-col justify-between group">
            <div>
                <div class="h-12 w-12 rounded-xl bg-orange-50 text-accent-700 flex items-center justify-center text-xl font-bold mb-5 shadow-inner group-hover:bg-accent-950 group-hover:text-white transition-colors duration-200">
                    <i class="fa-solid fa-calendar-days"></i>
                </div>
                <h4 class="text-base font-bold text-slate-800 group-hover:text-accent-950 transition-colors">
                    Ver Mi Disponibilidad
                </h4>
                <p class="text-xs text-slate-500 font-medium mt-2 leading-relaxed">
                    Visualiza y repasa los horarios que ya has registrado en el sistema, detallando tus especialidades por carrera y curso. Puedes revisarlo cuando lo necesites.
                </p>
            </div>
            <div class="mt-6 pt-5 border-t border-slate-100">
                <a href="ver_disponibilidad.php" class="inline-flex items-center gap-2 text-xs font-bold text-accent-700 hover:text-accent-800 group-hover:translate-x-1 transition-transform">
                    Ver mi horario
                    <i class="fa-solid fa-arrow-right-long"></i>
                </a>
            </div>
        </div>

    </div>

    <!-- TARJETA INFORMATIVA / SOPORTE -->
    <div class="bg-slate-100/50 border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start gap-4">
        <div class="p-3 bg-white rounded-xl text-slate-600 border border-slate-200 shadow-sm flex-shrink-0">
            <i class="fa-solid fa-circle-question text-lg"></i>
        </div>
        <div>
            <h4 class="text-xs font-bold text-slate-800">¿Necesitas ayuda?</h4>
            <p class="text-xs text-slate-500 font-medium mt-1 leading-relaxed">
                Si detectas que falta alguna carrera o curso en las opciones disponibles, o si experimentas problemas al guardar tus horarios, comunícate con la coordinación académica o escribe a soporte institucional de SENATI.
            </p>
        </div>
    </div>

</div>

<?php
// Cargar el pie de página
require "components/footer.php";
?>
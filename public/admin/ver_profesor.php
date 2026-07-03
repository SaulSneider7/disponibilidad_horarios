<?php
require "../../app/config/database.php";
require "../../app/config/session.php";
require "../../app/helpers/auth.php";

checkAuth();

$id_profesor = $_GET['id'] ?? 0;

/* =========================
   PROFESOR DETALLE
========================= */
$stmt = $pdo->prepare("
    SELECT * FROM profesores WHERE id = ? LIMIT 1
");
$stmt->execute([$id_profesor]);
$profesorDetalle = $stmt->fetch();

if (!$profesorDetalle) {
    die("Docente no encontrado.");
}

$observacion_general = $profesorDetalle['observacion_general'] ?? null;

/* =========================
   CARRERAS
========================= */
$stmt = $pdo->prepare("
    SELECT c.nombre_carrera
    FROM profesor_carrera pc
    INNER JOIN carreras c ON c.id = pc.id_carrera
    WHERE pc.id_profesor = ?
");
$stmt->execute([$id_profesor]);
$carreras = $stmt->fetchAll();

/* =========================
   CURSOS
========================= */
$stmt = $pdo->prepare("
    SELECT cu.nombre_curso
    FROM profesor_curso pc
    INNER JOIN cursos cu ON cu.id = pc.id_curso
    WHERE pc.id_profesor = ?
");
$stmt->execute([$id_profesor]);
$cursos = $stmt->fetchAll();

/* =========================
   HORARIOS
========================= */
$stmt = $pdo->prepare("
    SELECT dia_semana, hora_inicio, hora_fin
    FROM disponibilidad
    WHERE id_profesor = ?
    ORDER BY FIELD(dia_semana,'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado')
");
$stmt->execute([$id_profesor]);
$horariosRaw = $stmt->fetchAll();

// Mapear horarios a estructura de días de la semana
$diasSemanales = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
$horariosMap = [];
foreach ($horariosRaw as $h) {
    $horariosMap[$h['dia_semana']] = [
        'inicio' => date("H:i", strtotime($h['hora_inicio'])),
        'fin' => date("H:i", strtotime($h['hora_fin']))
    ];
}

$pageTitle = "Ficha de Docente";
$base_path = "../";

// Cargar la cabecera común y la barra lateral de admin
require "../components/navbar.php";
require "../components/sidebar.php";
?>

<!-- CABECERA DE LA PÁGINA -->
<div class="bg-white border-b border-slate-200 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 flex-shrink-0">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Ficha del Docente</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Consulta la especialidad y disponibilidad horaria del profesor.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="profesores.php" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 bg-white hover:bg-slate-50 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left text-slate-500"></i>
            Volver
        </a>
        <button onclick="window.print();" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-brand-950 hover:bg-brand-900 transition-colors shadow-sm cursor-pointer">
            <i class="fa-solid fa-print"></i>
            Imprimir Ficha
        </button>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL SCROLLABLE -->
<div class="flex-1 overflow-y-auto p-6 space-y-6 print:p-0 print:bg-white print:overflow-visible">
    
    <!-- FICHA DE CONTACTO DOCENTE -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6 print:border-none print:shadow-none print:p-0">
        <div class="flex items-center gap-4">
            <div class="h-16 w-16 rounded-full bg-brand-50 text-brand-950 flex items-center justify-center font-black text-xl border border-brand-100 flex-shrink-0 shadow-inner">
                <?= mb_substr($profesorDetalle['nombres'], 0, 1) . mb_substr($profesorDetalle['apellidos'], 0, 1) ?>
            </div>
            <div>
                <h3 class="text-lg font-extrabold text-slate-800">
                    <?= htmlspecialchars($profesorDetalle['nombres'] . ' ' . $profesorDetalle['apellidos']) ?>
                </h3>
                <p class="text-xs text-brand-600 font-bold tracking-wide mt-0.5">Código Docente: <?= htmlspecialchars($profesorDetalle['codigo_docente']) ?></p>
            </div>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 md:gap-8 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-8 flex-1">
            <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Correo Institucional</span>
                <span class="text-xs font-semibold text-slate-700 block mt-0.5 break-all">
                    <?= htmlspecialchars($profesorDetalle['correo_institucional']) ?>
                </span>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Celular</span>
                <span class="text-xs font-semibold text-slate-700 block mt-0.5">
                    <?= htmlspecialchars($profesorDetalle['celular']) ?: 'No registrado' ?>
                </span>
            </div>
            <div>
                <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Última Actualización</span>
                <span class="text-xs font-semibold text-slate-700 block mt-0.5">
                    <?= $profesorDetalle['fecha_actualizacion_disponibilidad'] ? date("d/m/Y H:i", strtotime($profesorDetalle['fecha_actualizacion_disponibilidad'])) : 'Pendiente' ?>
                </span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 print:grid-cols-1">
        
        <!-- COLUMNA IZQUIERDA: ACADÉMICO -->
        <div class="lg:col-span-2 space-y-6 print:col-span-1">
            
            <!-- Carreras -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-5">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="h-9 w-9 rounded-xl bg-blue-50 text-brand-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Carreras Habilitadas</h3>
                </div>

                <?php if (empty($carreras)): ?>
                    <div class="text-slate-400 text-xs text-center py-6 font-medium italic">
                        El docente no tiene carreras registradas.
                    </div>
                <?php else: ?>
                    <div class="flex flex-wrap gap-2.5">
                        <?php foreach ($carreras as $c): ?>
                            <span class="inline-flex items-center px-3.5 py-1.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 shadow-sm">
                                <?= htmlspecialchars($c['nombre_carrera']) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cursos -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-5">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="h-9 w-9 rounded-xl bg-orange-50 text-accent-700 flex items-center justify-center text-base">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Cursos Habilitados</h3>
                </div>

                <?php if (empty($cursos)): ?>
                    <div class="text-slate-400 text-xs text-center py-6 font-medium italic">
                        El docente no tiene cursos registrados.
                    </div>
                <?php else: ?>
                    <div class="flex flex-wrap gap-2">
                        <?php foreach ($cursos as $c): ?>
                            <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-slate-50/50 border border-slate-200 text-xs font-medium text-slate-700 shadow-sm">
                                <?= htmlspecialchars($c['nombre_curso']) ?>
                            </span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- OBSERVACIONES -->
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4 mb-4">
                    <div class="h-9 w-9 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-comment-dots"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Observaciones Generales</h3>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 text-xs font-medium text-slate-600 leading-relaxed italic relative">
                    <span class="absolute right-4 bottom-2 text-slate-200 text-3xl font-black select-none pointer-events-none">”</span>
                    <?= $observacion_general ? nl2br(htmlspecialchars($observacion_general)) : "Sin observaciones registradas para este periodo académico." ?>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA: DISPONIBILIDAD HORARIA -->
        <div class="space-y-6 print:col-span-1">
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm space-y-4">
                <div class="flex items-center gap-3 border-b border-slate-100 pb-4">
                    <div class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Disponibilidad de Horario</h3>
                </div>

                <div class="space-y-3">
                    <?php foreach ($diasSemanales as $dia): 
                        $tieneHorario = isset($horariosMap[$dia]);
                    ?>
                        <div class="flex items-center justify-between p-3.5 border rounded-2xl transition-colors <?= $tieneHorario ? 'bg-emerald-50/20 border-emerald-100' : 'bg-slate-50/40 border-slate-100' ?>">
                            <div class="flex items-center gap-3">
                                <div class="h-8 w-8 rounded-lg flex items-center justify-center text-xs font-bold <?= $tieneHorario ? 'bg-emerald-100 text-emerald-800 shadow-sm' : 'bg-slate-100 text-slate-400' ?>">
                                    <?= mb_substr($dia, 0, 2) ?>
                                </div>
                                <span class="text-xs font-bold <?= $tieneHorario ? 'text-slate-800' : 'text-slate-400' ?>">
                                    <?= $dia ?>
                                </span>
                            </div>
                            <div>
                                <?php if ($tieneHorario): ?>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-100 text-[10px] font-bold text-emerald-800 shadow-inner">
                                        <i class="fa-solid fa-clock text-[9px]"></i>
                                        <?= $horariosMap[$dia]['inicio'] ?> - <?= $horariosMap[$dia]['fin'] ?>
                                    </span>
                                <?php else: ?>
                                    <span class="inline-flex items-center px-3 py-1 rounded-xl bg-slate-100 text-[10px] font-bold text-slate-400 shadow-inner uppercase tracking-wider">
                                        No disponible
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>

</div>

<?php
require "../components/footer.php";
?>
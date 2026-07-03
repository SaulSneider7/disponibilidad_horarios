<?php
require_once "../../app/config/database.php";
require_once "../../app/config/session.php";
require_once "../../app/helpers/auth.php";

checkAuth();

/* =========================
   CURSOS
========================= */
$stmt = $pdo->query("SELECT id, nombre_curso FROM cursos ORDER BY nombre_curso");
$cursos = $stmt->fetchAll();

/* =========================
   CURSO SELECCIONADO
========================= */
$id_curso = $_GET['curso'] ?? null;

/* =========================
   PROFESORES DEL CURSO
========================= */
$profesores = [];

if ($id_curso) {
    $stmt = $pdo->prepare("
        SELECT p.id, p.nombres, p.apellidos, p.codigo_docente, p.correo_institucional
        FROM profesores p
        INNER JOIN profesor_curso pc ON pc.id_profesor = p.id
        WHERE pc.id_curso = ?
    ");

    $stmt->execute([$id_curso]);
    $profesores = $stmt->fetchAll();
}

$pageTitle = "Buscar por Curso";
$base_path = "../";

// Cargar cabecera y sidebar
require "../components/navbar.php";
require "../components/sidebar.php";
?>

<!-- CABECERA DE LA PÁGINA -->
<div class="bg-white border-b border-slate-200 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 flex-shrink-0">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Buscador por Curso</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Encuentra rápidamente qué docentes tienen disponibilidad y especialidad para dictar un curso.</p>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL SCROLLABLE -->
<div class="flex-1 overflow-y-auto p-6 space-y-6">
    
    <!-- CARD DE FILTRO -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm max-w-3xl">
        <div class="flex items-center gap-3 mb-5">
            <div class="h-9 w-9 rounded-xl bg-orange-50 text-accent-700 flex items-center justify-center text-base">
                <i class="fa-solid fa-filter"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">Filtro de Asignación</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Elige un curso de la lista para ver la disponibilidad docente.</p>
            </div>
        </div>

        <form method="GET" class="space-y-4">
            <div>
                <label for="curso" class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Selecciona un Curso</label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-book"></i>
                    </div>
                    <select name="curso" id="curso" onchange="this.form.submit()"
                        class="block w-full pl-10 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-xs font-semibold appearance-none cursor-pointer transition-all">
                        <option value="">-- Selecciona un curso --</option>
                        <?php foreach ($cursos as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $id_curso == $c['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($c['nombre_curso']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- SECCIÓN DE RESULTADOS -->
    <div class="space-y-4">
        <?php if ($id_curso): ?>
            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">
                    Docentes Disponibles para este Curso (<?= count($profesores) ?>)
                </h3>
            </div>

            <?php if (count($profesores) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($profesores as $p): 
                        $iniciales = mb_substr($p['nombres'], 0, 1) . mb_substr($p['apellidos'], 0, 1);
                    ?>
                        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md hover:border-brand-200 transition-all duration-200 flex flex-col justify-between group">
                            <div class="flex items-start gap-4">
                                <div class="h-11 w-11 rounded-full bg-brand-50 text-brand-950 border border-brand-100 flex items-center justify-center font-bold text-sm shadow-inner flex-shrink-0 group-hover:bg-brand-950 group-hover:text-white transition-colors duration-200">
                                    <?= htmlspecialchars($iniciales) ?>
                                </div>
                                <div class="overflow-hidden">
                                    <h4 class="font-bold text-sm text-slate-800 truncate" title="<?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos']) ?>">
                                        <?= htmlspecialchars($p['nombres'] . ' ' . $p['apellidos']) ?>
                                    </h4>
                                    <span class="inline-block text-[10px] font-bold text-slate-400 tracking-wider mt-0.5">CÓDIGO: <?= htmlspecialchars($p['codigo_docente']) ?></span>
                                    <span class="block text-xs text-slate-500 font-semibold truncate mt-1.5" title="<?= htmlspecialchars($p['correo_institucional']) ?>">
                                        <?= htmlspecialchars($p['correo_institucional']) ?>
                                    </span>
                                </div>
                            </div>
                            <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
                                <a href="ver_profesor.php?id=<?= $p['id'] ?>" class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-brand-950 hover:text-white rounded-xl text-xs font-bold text-slate-700 transition-colors shadow-sm">
                                    Ver Ficha
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- SIN RESULTADOS -->
                <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center max-w-xl mx-auto shadow-sm space-y-4">
                    <div class="h-12 w-12 rounded-full bg-rose-50 text-rose-600 flex items-center justify-center text-lg mx-auto shadow-inner">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="space-y-1.5">
                        <h4 class="text-sm font-bold text-slate-800">No hay docentes asignados</h4>
                        <p class="text-xs text-slate-500 font-medium max-w-sm mx-auto leading-relaxed">
                            Ningún profesor ha seleccionado este curso dentro de sus especialidades académicas todavía.
                        </p>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <!-- ESTADO INICIAL -->
            <div class="bg-slate-100/50 border border-dashed border-slate-300 rounded-3xl p-12 text-center max-w-xl mx-auto space-y-4">
                <div class="h-12 w-12 rounded-full bg-white text-slate-400 flex items-center justify-center text-lg mx-auto shadow-sm border border-slate-200">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <div class="space-y-1.5">
                    <h4 class="text-sm font-bold text-slate-700">Esperando selección de curso</h4>
                    <p class="text-xs text-slate-500 font-medium max-w-sm mx-auto leading-relaxed">
                        Selecciona un curso en la tarjeta superior para consultar la disponibilidad académica y horaria de los docentes.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php
require "../components/footer.php";
?>
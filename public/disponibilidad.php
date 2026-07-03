<?php
require "../app/config/database.php";
require "../app/config/session.php";
require "../app/helpers/auth.php";

checkAuth();

$id_profesor = $_SESSION['profesor']['id'];

/* =========================
   CARRERAS
========================= */
$stmt = $pdo->query("SELECT * FROM carreras WHERE estado = 1");
$carreras = $stmt->fetchAll();

/* =========================
   CARRERAS SELECCIONADAS
========================= */
$stmt = $pdo->prepare("SELECT id_carrera FROM profesor_carrera WHERE id_profesor = ?");
$stmt->execute([$id_profesor]);
$carrerasSeleccionadas = array_column($stmt->fetchAll(), 'id_carrera');

/* =========================
   CURSOS SELECCIONADOS
========================= */
$stmt = $pdo->prepare("SELECT id_curso FROM profesor_curso WHERE id_profesor = ?");
$stmt->execute([$id_profesor]);
$cursosSeleccionados = array_column($stmt->fetchAll(), 'id_curso');

/* =========================
   OBSERVACION
========================= */
$stmt = $pdo->prepare("SELECT observacion_general FROM profesores WHERE id = ?");
$stmt->execute([$id_profesor]);
$observacion_general = $stmt->fetchColumn();

/* =========================
   HORARIOS
========================= */
$stmt = $pdo->prepare("SELECT * FROM disponibilidad WHERE id_profesor = ?");
$stmt->execute([$id_profesor]);

$horarios = [];
foreach ($stmt->fetchAll() as $h) {
    $horarios[$h['dia_semana']] = [
        'inicio' => $h['hora_inicio'],
        'fin' => $h['hora_fin']
    ];
}

$pageTitle = "Registrar Disponibilidad";
$base_path = "./";

require "components/navbar.php";
require "components/sidebar.php";
?>

<!-- CABECERA DE LA PÁGINA -->
<div class="bg-white border-b border-slate-200 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 flex-shrink-0">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Registrar Disponibilidad</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Completa las carreras, cursos y horarios para actualizar tu ficha académica.</p>
    </div>
    <div class="flex items-center gap-2">
        <a href="dashboard.php" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 bg-white hover:bg-slate-50 transition-colors shadow-sm">
            <i class="fa-solid fa-arrow-left text-slate-500"></i>
            Volver
        </a>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL SCROLLABLE -->
<div class="flex-1 overflow-y-auto p-6">
    <form method="POST" action="guardar_disponibilidad.php" class="max-w-5xl space-y-6">

        <!-- CARD 1: SELECCIÓN DE CARRERAS -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-10 w-10 rounded-xl bg-blue-50 text-brand-600 flex items-center justify-center text-lg font-bold">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">1. Carreras de Especialidad</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Selecciona las carreras técnicas en las que dictas clases.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                <?php foreach ($carreras as $c): ?>
                <label class="relative flex items-start p-4 border border-slate-200 rounded-2xl cursor-pointer hover:bg-slate-50 transition-colors focus-within:ring-2 focus-within:ring-brand-500 bg-slate-50/20">
                    <input type="checkbox" name="carreras[]" value="<?= $c['id'] ?>"
                        <?= in_array($c['id'], $carrerasSeleccionadas) ? 'checked' : '' ?>
                        class="h-4 w-4 mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500 transition-colors mr-3 flex-shrink-0">
                    <span class="text-xs font-semibold text-slate-700 leading-tight">
                        <?= htmlspecialchars($c['nombre_carrera']) ?>
                    </span>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CARD 2: SELECCIÓN DE CURSOS (DINÁMICO) -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-10 w-10 rounded-xl bg-orange-50 text-accent-700 flex items-center justify-center text-lg font-bold">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">2. Cursos Asignados</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Activa los cursos específicos que puedes dictar dentro de las carreras elegidas.</p>
                </div>
            </div>

            <div id="contenedor_cursos" class="space-y-4">
                <div class="text-xs text-slate-400 py-6 text-center font-medium italic">
                    Selecciona al menos una carrera para cargar los cursos asociados.
                </div>
            </div>
        </div>

        <!-- CARD 3: HORARIOS DE DISPONIBILIDAD -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-6">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg font-bold">
                    <i class="fa-solid fa-clock"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">3. Disponibilidad Horaria</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Define los rangos de horas de ingreso y salida en los que puedes dictar cada día.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php
                $dias = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado"];
                foreach ($dias as $dia):
                    $inicio = $horarios[$dia]['inicio'] ?? '';
                    $fin = $horarios[$dia]['fin'] ?? '';
                ?>
                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 hover:bg-white hover:shadow-md transition-all duration-200">
                    <h4 class="text-sm font-bold text-slate-800 flex items-center gap-2 mb-4">
                        <i class="fa-regular fa-calendar-check text-brand-600"></i>
                        <?= $dia ?>
                    </h4>
                    <div class="space-y-3.5">
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Hora Inicio</label>
                            <input type="time" name="horas[<?= $dia ?>][inicio]" value="<?= $inicio ?>"
                                class="block w-full py-2 px-3 border border-slate-200 rounded-xl bg-white text-slate-700 text-xs font-semibold focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-1">Hora Fin</label>
                            <input type="time" name="horas[<?= $dia ?>][fin]" value="<?= $fin ?>"
                                class="block w-full py-2 px-3 border border-slate-200 rounded-xl bg-white text-slate-700 text-xs font-semibold focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:outline-none transition-all">
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- CARD 4: OBSERVACIONES -->
        <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center gap-3 mb-5">
                <div class="h-10 w-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center text-lg font-bold">
                    <i class="fa-solid fa-comment-dots"></i>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-800">4. Observación General</h3>
                    <p class="text-xs text-slate-500 font-medium mt-0.5">Ingresa cualquier detalle relevante como sedes preferidas, limitaciones u observaciones de horarios.</p>
                </div>
            </div>

            <textarea name="observacion_general" rows="4" 
                placeholder="Escribe tus observaciones aquí (ej. Sede Independencia, solo por la mañana, etc.)..."
                class="block w-full p-4 border border-slate-200 rounded-2xl bg-white text-slate-700 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:outline-none transition-all shadow-inner"><?= htmlspecialchars($observacion_general) ?></textarea>
        </div>

        <!-- ACCIONES DEL FORMULARIO -->
        <div class="flex items-center justify-end gap-4 border-t border-slate-200 pt-6">
            <a href="dashboard.php" class="px-5 py-3 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-100 transition-colors bg-white shadow-sm">
                Cancelar
            </a>
            <button type="submit" class="px-6 py-3 bg-brand-950 hover:bg-brand-900 text-white rounded-xl font-bold text-xs shadow-lg shadow-brand-950/15 flex items-center gap-2 active:scale-[0.98] transition-all">
                <i class="fa-solid fa-floppy-disk text-sm"></i>
                Guardar Disponibilidad
            </button>
        </div>

    </form>
</div>

<script>
let cursosSeleccionados = new Set(<?= json_encode($cursosSeleccionados) ?>);
const carrerasMap = <?= json_encode(array_column($carreras, 'nombre_carrera', 'id')) ?>;

document.addEventListener("DOMContentLoaded", () => {
    const checkCarreras = document.querySelectorAll("input[name='carreras[]']");
    const contenedor = document.getElementById("contenedor_cursos");

    async function cargarCursos() {
        let seleccionadas = [];

        checkCarreras.forEach(c => {
            if (c.checked) seleccionadas.push(c.value);
        });

        contenedor.innerHTML = "";

        if (seleccionadas.length === 0) {
            contenedor.innerHTML = `
                <div class="text-xs text-slate-400 py-6 text-center font-medium italic">
                    Selecciona al menos una carrera para cargar los cursos asociados.
                </div>
            `;
            return;
        }

        for (let id of seleccionadas) {
            let res = await fetch("get_cursos.php?id_carrera=" + id);
            let cursos = await res.json();
            let nombreCarrera = carrerasMap[id] || ("Carrera " + id);

            let html = `
                <div class="border border-slate-100 rounded-2xl p-4 bg-slate-50/40">
                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3 pb-2 border-b border-slate-100 flex items-center gap-2">
                        <i class="fa-solid fa-bookmark text-brand-500"></i>
                        ${nombreCarrera}
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            `;

            cursos.forEach(curso => {
                let checked = cursosSeleccionados.has(Number(curso.id)) ? "checked" : "";

                html += `
                    <label class="flex items-start p-3 bg-white border border-slate-200 rounded-xl cursor-pointer hover:bg-slate-50 transition-colors">
                        <input type="checkbox"
                            name="cursos[]"
                            value="${curso.id}"
                            ${checked}
                            onchange="toggleCurso(${curso.id}, this.checked)"
                            class="h-4 w-4 mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500 mr-3 flex-shrink-0">
                        <span class="text-xs font-semibold text-slate-700 leading-snug">
                            ${curso.nombre_curso}
                        </span>
                    </label>
                `;
            });

            html += `
                    </div>
                </div>
            `;

            contenedor.innerHTML += html;
        }
    }

    checkCarreras.forEach(cb => {
        cb.addEventListener("change", cargarCursos);
    });

    cargarCursos(); // inicial
});

function toggleCurso(id, checked) {
    id = Number(id);

    if (checked) {
        cursosSeleccionados.add(id);
    } else {
        cursosSeleccionados.delete(id);
    }
}
</script>

<?php
require "components/footer.php";
?>
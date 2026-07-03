<?php
require "../../app/config/database.php";
require "../../app/config/session.php";
require "../../app/helpers/auth.php";

checkAuth();

$pageTitle = "Gestión de Profesores";
$base_path = "../";

// Cargar la cabecera común y la barra lateral
require "../components/navbar.php";
require "../components/sidebar.php";
?>

<!-- DataTables CSS Overrides y Estilo Global -->
<style>
/* Reset DataTables basic styles to blend with Tailwind */
.dataTables_wrapper .dataTables_length, 
.dataTables_wrapper .dataTables_filter, 
.dataTables_wrapper .dataTables_info, 
.dataTables_wrapper .dataTables_processing, 
.dataTables_wrapper .dataTables_paginate {
    font-size: 0.75rem !important;
    color: #64748b !important;
    font-family: 'Plus Jakarta Sans', sans-serif !important;
    padding-top: 1.25rem !important;
    padding-bottom: 0.5rem !important;
}

.dataTables_wrapper .dataTables_length select {
    border: 1px solid #e2e8f0 !important;
    border-radius: 0.5rem !important;
    padding: 0.25rem 1.5rem 0.25rem 0.5rem !important;
    background-color: #f8fafc !important;
    outline: none !important;
    cursor: pointer !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 0.75rem !important;
    border: 1px solid #e2e8f0 !important;
    background: #ffffff !important;
    color: #475569 !important;
    font-weight: 700 !important;
    padding: 0.5rem 0.85rem !important;
    margin-left: 0.25rem !important;
    transition: all 0.2s ease !important;
    cursor: pointer !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current, 
.dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
    background: #002A61 !important;
    color: #ffffff !important;
    border-color: #002A61 !important;
    box-shadow: 0 4px 6px -1px rgba(0, 42, 97, 0.2) !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover:not(.current) {
    background: #f1f5f9 !important;
    color: #002A61 !important;
    border-color: #cbd5e1 !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    color: #94a3b8 !important;
    border-color: #f1f5f9 !important;
    background: #f8fafc !important;
    cursor: not-allowed !important;
}

table.dataTable {
    border-collapse: collapse !important;
    border-spacing: 0 !important;
    width: 100% !important;
    margin: 1.5rem 0 !important;
    border: none !important;
}

table.dataTable thead th {
    padding: 0.85rem 1rem !important;
    border-bottom: 2px solid #f1f5f9 !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    font-size: 0.65rem !important;
    letter-spacing: 0.05em !important;
    color: #64748b !important;
    background-color: #f8fafc !important;
}

table.dataTable tbody tr {
    background-color: transparent !important;
    transition: background-color 0.15s ease !important;
}

table.dataTable tbody tr:hover {
    background-color: #f8fafc/50 !important;
}

table.dataTable tbody td {
    padding: 1rem 1rem !important;
    border-bottom: 1px solid #f1f5f9 !important;
    vertical-align: middle !important;
}
</style>

<!-- CABECERA DE LA PÁGINA -->
<div class="bg-white border-b border-slate-200 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 flex-shrink-0">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Gestión de Profesores</h2>
        <p class="text-xs text-slate-500 font-medium mt-0.5">Administra y consulta la disponibilidad general de todos los docentes registrados.</p>
    </div>
</div>

<!-- CONTENIDO PRINCIPAL SCROLLABLE -->
<div class="flex-1 overflow-y-auto p-6 space-y-6">

    <!-- PANEL DE FILTROS -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
        <div class="flex items-center gap-3 mb-5">
            <div class="h-9 w-9 rounded-xl bg-blue-50 text-brand-600 flex items-center justify-center text-base">
                <i class="fa-solid fa-sliders"></i>
            </div>
            <div>
                <h3 class="text-sm font-bold text-slate-800">Filtros de Búsqueda</h3>
                <p class="text-xs text-slate-500 font-medium mt-0.5">Refina la lista de profesores por especialidad académica o datos personales.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <!-- Búsqueda texto -->
            <div>
                <label for="busqueda" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Término de búsqueda</label>
                <div class="relative rounded-xl shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input type="text" id="busqueda" placeholder="Buscar por código, nombre..." 
                        class="block w-full pl-9 pr-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-xs font-semibold transition-all">
                </div>
            </div>

            <!-- Filtro carrera -->
            <div>
                <label for="filtro_carrera" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Carrera</label>
                <div class="relative rounded-xl shadow-sm">
                    <select id="filtro_carrera" 
                        class="block w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-xs font-semibold appearance-none cursor-pointer transition-all">
                        <option value="">Todas las carreras</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </div>
                </div>
            </div>

            <!-- Filtro curso -->
            <div>
                <label for="filtro_curso" class="block text-[10px] font-bold text-slate-500 uppercase tracking-wider mb-2">Curso</label>
                <div class="relative rounded-xl shadow-sm">
                    <select id="filtro_curso" 
                        class="block w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-xs font-semibold appearance-none cursor-pointer transition-all">
                        <option value="">Todos los cursos</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                        <i class="fa-solid fa-chevron-down text-[10px]"></i>
                    </div>
                </div>
            </div>

            <!-- Botón Buscar -->
            <div>
                <button id="btnBuscar" class="w-full py-3 px-4 bg-brand-950 hover:bg-brand-900 text-white rounded-xl font-bold text-xs shadow-lg shadow-brand-950/15 flex items-center justify-center gap-2 active:scale-[0.98] transition-all">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Filtrar Profesores
                </button>
            </div>
        </div>
    </div>

    <!-- TABLA DE PROFESORES -->
    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="tablaProfesores" class="w-full text-slate-800 border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-left text-[10px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="py-3 px-4">Código</th>
                        <th class="py-3 px-4">Profesor</th>
                        <th class="py-3 px-4">Carreras</th>
                        <th class="py-3 px-4">Cursos</th>
                        <th class="py-3 px-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-xs divide-y divide-slate-100">
                    <!-- Dinámico -->
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Cargar dependencias de Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<!-- JS Lógica -->
<script src="js/profesores.js"></script>

<?php
require "../components/footer.php";
?>
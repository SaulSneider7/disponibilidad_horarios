<?php
$error_msg = null;
if (isset($_GET['error'])) {
    if ($_GET['error'] == '1') {
        $error_msg = "Código docente o credenciales incorrectas.";
    } elseif ($_GET['error'] == '2') {
        $error_msg = "Por favor, complete todos los campos obligatorios.";
    } else {
        $error_msg = htmlspecialchars($_GET['error']);
    }
}
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingreso al Sistema - SENATI</title>
    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome v6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f4fe',
                            100: '#e1eafd',
                            200: '#c8dbfb',
                            300: '#a2c2f8',
                            400: '#759ff3',
                            500: '#507beb',
                            600: '#385ce0',
                            700: '#2d49cd',
                            800: '#2a3da7',
                            900: '#273884',
                            950: '#002A61', // SENATI Navy Blue
                        },
                        accent: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            950: '#FF6B00', // SENATI Orange accent
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }
    </style>
</head>
<body class="h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 bg-gradient-to-br from-brand-950 via-brand-900 to-slate-950 overflow-hidden relative">
    
    <!-- Elementos Decorativos de Fondo -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-brand-500/10 rounded-full blur-3xl -translate-y-1/2 -translate-x-1/2"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-accent-500/5 rounded-full blur-3xl translate-y-1/2 translate-x-1/2"></div>

    <div class="sm:mx-auto sm:w-full sm:max-w-md z-10">
        <!-- Logo simulado de SENATI -->
        <div class="mx-auto h-16 w-16 rounded-2xl bg-white flex items-center justify-center text-brand-950 font-extrabold text-2xl shadow-xl border border-brand-100">
            <span class="tracking-widest">S</span>
        </div>
        <h2 class="mt-6 text-center text-3xl font-extrabold tracking-tight text-white">
            SENATI
        </h2>
        <p class="mt-2 text-center text-sm text-brand-200">
            Portal de Disponibilidad Horaria
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md z-10 px-4 sm:px-0">
        <div class="bg-white/95 backdrop-blur-md py-8 px-6 shadow-2xl rounded-2xl border border-white/20 sm:px-10">
            
            <!-- ALERTA DE ERROR -->
            <?php if ($error_msg): ?>
            <div class="mb-5 p-4 rounded-xl bg-rose-50 border border-rose-100 flex gap-3 text-rose-800">
                <div class="text-rose-500 mt-0.5">
                    <i class="fa-solid fa-circle-exclamation"></i>
                </div>
                <div class="text-xs font-semibold">
                    <?= $error_msg ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- TABS PARA SELECCIÓN DE ROL -->
            <div class="flex border-b border-slate-100 mb-6 bg-slate-50 p-1.5 rounded-xl">
                <button type="button" id="tabProfesor" onclick="switchTab('profesor')" class="w-1/2 py-2.5 text-center text-xs font-bold rounded-lg transition-all cursor-pointer bg-white text-slate-800 shadow-sm border border-slate-200">
                    <i class="fa-solid fa-chalkboard-user mr-1.5"></i> Docente
                </button>
                <button type="button" id="tabAdmin" onclick="switchTab('admin')" class="w-1/2 py-2.5 text-center text-xs font-bold rounded-lg transition-all cursor-pointer text-slate-500 hover:text-slate-700">
                    <i class="fa-solid fa-user-shield mr-1.5"></i> Administrador
                </button>
            </div>

            <!-- FORMULARIO DE ACCESO -->
            <form class="space-y-6" method="POST" action="login.php">
                <input type="hidden" name="tipo_usuario" id="tipo_usuario" value="profesor">

                <!-- CAMPOS DE DOCENTE (Visible por defecto) -->
                <div id="camposProfesor">
                    <label for="codigo_docente" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                        Código de Docente
                    </label>
                    <div class="mt-1 relative rounded-xl shadow-sm">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <i class="fa-solid fa-id-card text-base"></i>
                        </div>
                        <input id="codigo_docente" name="codigo_docente" type="text" required autofocus
                            placeholder="Ej. 1074329" 
                            class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-sm font-medium transition-all duration-150">
                    </div>
                </div>

                <!-- CAMPOS DE ADMINISTRACIÓN (Ocultos por defecto) -->
                <div id="camposAdmin" class="hidden space-y-4">
                    <div>
                        <label for="usuario" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Usuario Administrativo
                        </label>
                        <div class="mt-1 relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-user text-base"></i>
                            </div>
                            <input id="usuario" name="usuario" type="text"
                                placeholder="Nombre de usuario" 
                                class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-sm font-medium transition-all duration-150">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-2">
                            Contraseña
                        </label>
                        <div class="mt-1 relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <i class="fa-solid fa-lock text-base"></i>
                            </div>
                            <input id="password" name="password" type="password"
                                placeholder="••••••••" 
                                class="block w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:border-brand-500 focus:bg-white text-sm font-medium transition-all duration-150">
                        </div>
                    </div>
                </div>

                <div>
                    <button type="submit" 
                        class="w-full flex justify-center items-center gap-2 py-3 px-4 border border-transparent rounded-xl text-sm font-bold text-white bg-brand-950 hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-500 transition-all duration-150 shadow-lg shadow-brand-950/20 active:scale-[0.98]">
                        Ingresar al Portal
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>
            </form>

            <!-- PANEL DE NOTA DE DESARROLLO -->
            <div id="notePanel" class="mt-6 border-t border-slate-100 pt-6">
                <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                    <div class="flex gap-3">
                        <div class="text-blue-500 mt-0.5">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold text-blue-800">Nota de desarrollo</h4>
                            <p id="noteText" class="mt-1 text-xs text-blue-700 leading-relaxed font-medium">
                                Para ingresar en el entorno de desarrollo local, utiliza el código docente de prueba: <strong class="underline">1074329</strong>.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <p class="mt-8 text-center text-xs text-slate-400">
            &copy; <?= date('Y') ?> SENATI. Todos los derechos reservados.
        </p>
    </div>

    <!-- SCRIPT DE NAVEGACIÓN ENTRE TABS -->
    <script>
    function switchTab(type) {
        const tabProf = document.getElementById('tabProfesor');
        const tabAdmin = document.getElementById('tabAdmin');
        const fieldsProf = document.getElementById('camposProfesor');
        const fieldsAdmin = document.getElementById('camposAdmin');
        const tipoUsuario = document.getElementById('tipo_usuario');
        const noteText = document.getElementById('noteText');

        if (type === 'profesor') {
            tabProf.className = "w-1/2 py-2.5 text-center text-xs font-bold rounded-lg transition-all cursor-pointer bg-white text-slate-800 shadow-sm border border-slate-200";
            tabAdmin.className = "w-1/2 py-2.5 text-center text-xs font-bold rounded-lg transition-all cursor-pointer text-slate-500 hover:text-slate-700";
            fieldsProf.classList.remove('hidden');
            fieldsAdmin.classList.add('hidden');
            tipoUsuario.value = 'profesor';
            
            // Requeridos dinámicos
            document.getElementById('codigo_docente').required = true;
            document.getElementById('usuario').required = false;
            document.getElementById('password').required = false;

            noteText.innerHTML = 'Para ingresar en el entorno de desarrollo local, utiliza el código docente de prueba: <strong class="underline">1074329</strong>.';
        } else {
            tabProf.className = "w-1/2 py-2.5 text-center text-xs font-bold rounded-lg transition-all cursor-pointer text-slate-500 hover:text-slate-700";
            tabAdmin.className = "w-1/2 py-2.5 text-center text-xs font-bold rounded-lg transition-all cursor-pointer bg-white text-slate-800 shadow-sm border border-slate-200";
            fieldsProf.classList.add('hidden');
            fieldsAdmin.classList.remove('hidden');
            tipoUsuario.value = 'admin';

            // Requeridos dinámicos
            document.getElementById('codigo_docente').required = false;
            document.getElementById('usuario').required = true;
            document.getElementById('password').required = true;

            noteText.innerHTML = 'Para ingresar como administrador en desarrollo local, utiliza:<br>Usuario: <strong class="underline">admin</strong><br>Contraseña: <strong class="underline">admin123</strong>';
        }
    }
    </script>
</body>
</html>
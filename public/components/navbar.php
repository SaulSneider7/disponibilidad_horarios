<?php
// Determinar la base de la URL para enlaces correctos
$bp = $base_path ?? './';
$current_page = basename($_SERVER['SCRIPT_NAME']);
$is_admin = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
?>
<!DOCTYPE html>
<html lang="es" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Portal Docente' ?> - SENATI</title>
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
<body class="h-full text-slate-800 antialiased flex flex-col md:flex-row overflow-hidden">

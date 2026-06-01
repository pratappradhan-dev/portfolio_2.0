<?php include_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Portfolio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        darkBg: '#0f172a',
                        darkCard: '#1e293b'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-darkBg dark:text-slate-100 transition-colors duration-300">

    <div id="scroll-progress" class="fixed top-0 left-0 h-1 bg-gradient-to-r from-blue-500 to-indigo-600 z-50 transition-all duration-100" style="width: 0%"></div>

    <nav id="navbar" class="fixed top-0 w-full z-40 backdrop-blur-md bg-white/70 dark:bg-darkBg/70 border-b border-slate-200 dark:border-slate-800 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex-shrink-0">
                    <a href="index.php" class="text-xl font-bold bg-gradient-to-r from-blue-500 to-indigo-600 bg-clip-text text-transparent">Pratap.Dev</a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="index.php#home" class="hover:text-blue-500 font-medium transition-colors">Home</a>
                    <a href="index.php#about" class="hover:text-blue-500 font-medium transition-colors">About</a>
                    <a href="index.php#skills" class="hover:text-blue-500 font-medium transition-colors">Skills</a>
                    <a href="index.php#projects" class="hover:text-blue-500 font-medium transition-colors">Projects</a>
                    <a href="index.php#services" class="hover:text-blue-500 font-medium transition-colors">Services</a>
                    <a href="index.php#contact" class="hover:text-blue-500 font-medium transition-colors">Contact</a>
                    <?php if(is_admin()): ?>
                        <a href="admin/dashboard.php" class="text-indigo-500 font-bold">Dashboard</a>
                    <?php endif; ?>
                    
                    <button id="theme-toggle" class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-800 transition">
                        <i id="theme-icon" class="fas fa-moon text-lg"></i>
                    </button>
                </div>
                
                <div class="md:hidden flex items-center gap-4">
                    <button id="theme-toggle-mobile" class="p-2 rounded-full hover:bg-slate-200 dark:hover:bg-slate-800 transition">
                        <i id="theme-icon-mobile" class="fas fa-moon text-lg"></i>
                    </button>
                    <button id="menu-btn" class="text-slate-700 dark:text-slate-300 focus:outline-none">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-menu" class="hidden md:hidden bg-white dark:bg-darkBg border-b border-slate-200 dark:border-slate-800 px-4 pt-2 pb-4 space-y-2 shadow-lg">
            <a href="index.php#home" class="block py-2 rounded hover:bg-slate-100 dark:hover:bg-slate-800 px-3">Home</a>
            <a href="index.php#about" class="block py-2 rounded hover:bg-slate-100 dark:hover:bg-slate-800 px-3">About</a>
            <a href="index.php#skills" class="block py-2 rounded hover:bg-slate-100 dark:hover:bg-slate-800 px-3">Skills</a>
            <a href="index.php#projects" class="block py-2 rounded hover:bg-slate-100 dark:hover:bg-slate-800 px-3">Projects</a>
            <a href="index.php#services" class="block py-2 rounded hover:bg-slate-100 dark:hover:bg-slate-800 px-3">Services</a>
            <a href="index.php#contact" class="block py-2 rounded hover:bg-slate-100 dark:hover:bg-slate-800 px-3">Contact</a>
        </div>
    </nav>
    <div class="pt-16"></div> 


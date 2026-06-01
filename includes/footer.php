<!-- FOOTER SECTION -->
    <footer class="bg-white dark:bg-slate-950 border-t border-slate-200 dark:border-slate-900 py-8 transition-colors duration-300 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4">
            
            <!-- 1. कॉपीराइट टेक्स्ट -->
            <p class="text-sm text-slate-500 dark:text-slate-400">
                &copy; <?php echo date('Y'); ?> DevPortfolio. All rights reserved.
            </p>
            
            <!-- 2. क्विक नेविगेशन लिंक्स -->
            <div class="flex space-x-6 items-center">
                <a href="login.php" class="text-sm text-slate-400 hover:text-indigo-500 transition-colors flex items-center gap-1">
                    <i class="fas fa-lock text-xs"></i> Admin Login
                </a>
            </div>
            
        </div>
    </footer>

    <!-- BACK TO TOP BUTTON (नीचे से ऊपर जाने का बटन) -->
    <button id="back-to-top" class="fixed bottom-6 right-6 p-3 rounded-full bg-blue-600 text-white shadow-lg hidden opacity-0 transition-all duration-300 hover:bg-blue-700 z-50 focus:outline-none">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- मुख्य जावास्क्रिप्ट इंजन लिंक -->
    <script src="assets/js/main.js"></script>
</body>
</html>
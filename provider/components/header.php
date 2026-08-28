<header class="bg-white shadow-lg border-b border-gray-100">
    <div class="container mx-auto px-6 py-4">
        <div class="flex justify-between items-center">
            <div class="flex items-center">
                <div class="text-3xl font-bold relative group">
                    <span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 bg-clip-text text-transparent hover:from-blue-500 hover:via-indigo-500 hover:to-purple-500 transition-all duration-300">
                        <i class="fas fa-cube mr-2 transform group-hover:rotate-12 transition-transform duration-300"></i>Jasain
                    </span>
                    <div class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-blue-600 to-purple-600 group-hover:w-full transition-all duration-300"></div>
                </div>
            </div>
            <div class="flex items-center space-x-8">
                <div class="relative group">
                    <div class="flex items-center cursor-pointer hover:scale-105 transition-transform duration-200">
                        <i class="fas fa-bell text-gray-500 group-hover:text-blue-500 text-xl transition-colors duration-300"></i>
                        <span class="absolute -right-2 -top-2 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center animate-pulse">2</span>
                    </div>
                </div>
                <div class="flex items-center space-x-4 bg-gradient-to-r from-gray-50 to-white py-2.5 px-5 rounded-full shadow-md hover:shadow-lg transition-all duration-300">
                    <div class="w-9 h-9 bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-500 rounded-full flex items-center justify-center transform hover:rotate-12 transition-transform duration-300 shadow-lg">
                        <span class="text-white font-semibold"><?php echo substr($_SESSION['username'], 0, 1); ?></span>
                    </div>
                    <span class="text-gray-700 font-medium bg-gradient-to-r from-gray-700 to-gray-900 bg-clip-text text-transparent">
                        Welcome, <?php echo $_SESSION['username']; ?>
                    </span>
                    <a href="../user/logout.php" class="flex items-center px-4 py-1.5 rounded-full bg-gradient-to-r from-red-500 to-pink-500 text-white hover:from-red-600 hover:to-pink-600 transition-all duration-300 shadow-md hover:shadow-lg">
                        <i class="fas fa-sign-out-alt mr-2"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<header class="bg-white shadow-lg border-b border-gray-200/50 sticky top-0 z-40">
    <div class="flex justify-between items-center px-8 py-4 max-w-7xl mx-auto">
        <div class="flex items-center space-x-4">
            <button id="sidebarToggle" class="text-gray-500 hover:text-gray-900 lg:hidden transform hover:scale-110 transition-all duration-300 focus:outline-none">
                <i class="fas fa-bars text-xl"></i>
            </button>
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-user-circle text-white text-xl"></i>
                </div>
                <h1 class="text-xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 text-transparent bg-clip-text">
                    Customer Dashboard
                </h1>
            </div>
        </div>
        <div class="flex items-center space-x-6">
            <div class="relative group">
                <button class="flex items-center space-x-3 bg-gray-50 hover:bg-gray-100 rounded-xl px-4 py-2 transition-all duration-300 group-hover:shadow-md">
                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['full_name']); ?>&background=0D8ABC&color=fff" 
                         alt="<?php echo htmlspecialchars($_SESSION['full_name']); ?>" 
                         class="w-9 h-9 rounded-lg shadow-md group-hover:scale-105 transition-transform duration-300">
                    <div class="text-left">
                        <span class="hidden md:block text-sm text-gray-500">Welcome back,</span>
                        <span class="hidden md:block font-semibold text-gray-800"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                    </div>
                    <i class="fas fa-chevron-down text-xs text-gray-400 group-hover:text-gray-600 transition-colors duration-300"></i>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform origin-top scale-95 group-hover:scale-100">
                    <div class="py-2">
                        <a href="profile.php" class="flex items-center space-x-3 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                            <i class="fas fa-user-circle w-5 text-gray-400"></i>
                            <span>Profile</span>
                        </a>
                        <a href="../user/logout.php" class="flex items-center space-x-3 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-sign-out-alt w-5 text-red-400"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
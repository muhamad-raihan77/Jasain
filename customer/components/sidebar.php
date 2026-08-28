<aside id="sidebar" class="fixed left-0 top-0 w-64 h-screen bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white transition-all duration-300 ease-in-out z-50 shadow-[0_0_40px_rgba(0,0,0,0.3)] backdrop-blur-lg">
    <div class="p-6 border-b border-white/10 bg-gradient-to-r from-gray-900 via-blue-900/20 to-gray-900">
        <div class="flex items-center space-x-3 group">
            <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 via-indigo-400 to-purple-400 text-transparent bg-clip-text hover:scale-105 transition-transform duration-300">Jasain Customer</span>
        </div>
    </div>
    
    <nav class="p-4">
        <ul class="space-y-3">
            <li>
                <a href="dashboard.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 hover:scale-105 hover:shadow-[0_0_20px_rgba(59,130,246,0.2)] backdrop-blur-sm transition-all duration-300 group <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-white/10 shadow-lg' : ''; ?>">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gradient-to-br from-blue-500/20 to-blue-600/20 group-hover:from-blue-500/30 group-hover:to-blue-600/30 transition-all duration-300 shadow-inner">
                        <i class="fas fa-home text-blue-400 group-hover:text-blue-300 transition-colors"></i>
                    </div>
                    <span class="font-medium group-hover:text-blue-300 transition-all duration-300">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="services.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 hover:scale-105 hover:shadow-[0_0_20px_rgba(168,85,247,0.2)] backdrop-blur-sm transition-all duration-300 group <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'bg-white/10 shadow-lg' : ''; ?>">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-gradient-to-br from-purple-500/20 to-purple-600/20 group-hover:from-purple-500/30 group-hover:to-purple-600/30 transition-all duration-300 shadow-inner">
                        <i class="fas fa-list text-purple-400 group-hover:text-purple-300 transition-colors"></i>
                    </div>
                    <span class="font-medium group-hover:text-purple-300 transition-all duration-300">Services</span>
                </a>
            </li>
            <li>
                <a href="orders.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 backdrop-blur-sm transition-all duration-300 group <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-white/10 shadow-lg' : ''; ?>">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-green-500/10 group-hover:bg-green-500/20 transition-colors">
                        <i class="fas fa-shopping-cart text-green-400 group-hover:text-green-300 transition-colors"></i>
                    </div>
                    <span class="font-medium group-hover:text-green-300 transition-colors">My Orders</span>
                </a>
            </li>
            <li>
                <a href="profile.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-white/10 backdrop-blur-sm transition-all duration-300 group <?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'bg-white/10 shadow-lg' : ''; ?>">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-yellow-500/10 group-hover:bg-yellow-500/20 transition-colors">
                        <i class="fas fa-user text-yellow-400 group-hover:text-yellow-300 transition-colors"></i>
                    </div>
                    <span class="font-medium group-hover:text-yellow-300 transition-colors">Profile</span>
                </a>
            </li>
            <li class="pt-4">
                <a href="../user/logout.php" class="flex items-center space-x-3 p-3 rounded-xl hover:bg-red-500/20 transition-all duration-300 group">
                    <div class="w-8 h-8 flex items-center justify-center rounded-lg bg-red-500/10 group-hover:bg-red-500/30 transition-colors">
                        <i class="fas fa-sign-out-alt text-red-400 group-hover:text-red-300 transition-colors"></i>
                    </div>
                    <span class="font-medium text-red-400 group-hover:text-red-300 transition-colors">Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

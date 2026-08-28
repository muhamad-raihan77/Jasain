<aside class="bg-gradient-to-br from-gray-900 via-gray-800 to-indigo-900 text-white w-64 min-h-screen fixed shadow-[0_0_40px_rgba(0,0,0,0.3)] backdrop-blur-lg">
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-8 flex items-center gap-3">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400">
                <i class="fas fa-cube transform rotate-12 hover:rotate-0 transition-all duration-500 hover:scale-110"></i>
            </span>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-400 hover:from-blue-300 hover:to-indigo-300 transition-colors duration-300">
                Jasain Admin
            </span>
        </h1>
        <nav>
            <ul class="space-y-3">
                <li>
                    <a href="dashboard.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 hover:shadow-[0_0_20px_rgba(59,130,246,0.2)] backdrop-blur-sm transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-lg' : ''; ?>">
                        <span class="bg-gradient-to-br from-white/10 to-white/5 p-2 rounded-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-inner">
                            <i class="fas fa-home text-blue-400 group-hover:text-blue-300"></i>
                        </span>
                        <span class="font-medium group-hover:translate-x-1 transition-transform duration-300">Dashboard</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform -skew-x-45 transition-transform duration-500 opacity-0 group-hover:opacity-100"></div>
                    </a>
                </li>
                <li>
                    <a href="users.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-700/50 transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'bg-blue-600 hover:bg-blue-700' : ''; ?>">
                        <span class="bg-white/10 p-2 rounded-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-users text-purple-400 group-hover:text-purple-300"></i>
                        </span>
                        <span class="font-medium">User Management</span>
                    </a>
                </li>
                
                <li>
                    <a href="services.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-700/50 transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'bg-blue-600 hover:bg-blue-700' : ''; ?>">
                        <span class="bg-white/10 p-2 rounded-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-cogs text-green-400 group-hover:text-green-300"></i>
                        </span>
                        <span class="font-medium">Services</span>
                    </a>
                </li>
                <li>
                    <a href="orders.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-700/50 transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'bg-blue-600 hover:bg-blue-700' : ''; ?>">
                        <span class="bg-white/10 p-2 rounded-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-shopping-cart text-yellow-400 group-hover:text-yellow-300"></i>
                        </span>
                        <span class="font-medium">Orders</span>
                    </a>
                </li>
                <li>
                    <a href="settings.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-700/50 transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'bg-blue-600 hover:bg-blue-700' : ''; ?>">
                        <span class="bg-white/10 p-2 rounded-lg group-hover:scale-110 transition-transform duration-300">
                            <i class="fas fa-cog text-gray-400 group-hover:text-gray-300"></i>
                        </span>
                        <span class="font-medium">Settings</span>
                    </a>
                </li>

                <!-- Add Payroll Menu Item -->
                <li>
                    <a href="payroll.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 hover:shadow-[0_0_20px_rgba(59,130,246,0.2)] backdrop-blur-sm transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'payroll.php' ? 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-lg' : ''; ?>">
                        <span class="bg-gradient-to-br from-white/10 to-white/5 p-2 rounded-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-inner">
                            <i class="fas fa-money-bill-wave text-emerald-400 group-hover:text-emerald-300"></i>
                        </span>
                        <span class="font-medium group-hover:translate-x-1 transition-transform duration-300">Payroll</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform -skew-x-45 transition-transform duration-500 opacity-0 group-hover:opacity-100"></div>
                    </a>
                </li>

                <!-- Add Financial Report Menu Item -->
                <li>
                    <a href="financial_report.php" class="flex items-center gap-3 p-3 rounded-xl hover:bg-white/10 hover:shadow-[0_0_20px_rgba(59,130,246,0.2)] backdrop-blur-sm transition-all duration-300 group relative overflow-hidden <?php echo basename($_SERVER['PHP_SELF']) == 'financial_report.php' ? 'bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 shadow-lg' : ''; ?>">
                        <span class="bg-gradient-to-br from-white/10 to-white/5 p-2 rounded-lg group-hover:scale-110 group-hover:rotate-3 transition-all duration-300 shadow-inner">
                            <i class="fas fa-chart-line text-blue-400 group-hover:text-blue-300"></i>
                        </span>
                        <span class="font-medium group-hover:translate-x-1 transition-transform duration-300">Financial Report</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/5 to-white/0 transform -skew-x-45 transition-transform duration-500 opacity-0 group-hover:opacity-100"></div>
                    </a>
                </li>

                <li class="pt-6">
                    <a href="../user/logout.php" class="flex items-center gap-3 p-3 rounded-xl bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 transition-all duration-300 group shadow-lg hover:shadow-red-500/30">
                        <span class="bg-white/10 p-2 rounded-lg group-hover:rotate-12 group-hover:scale-110 transition-all duration-300">
                            <i class="fas fa-sign-out-alt text-white"></i>
                        </span>
                        <span class="font-medium group-hover:translate-x-1 transition-transform duration-300">Logout</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
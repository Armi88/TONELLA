<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png'); ?>" />
    <style>
        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .gradient-bg {
            background: linear-gradient(270deg, #1e3a8a, #3b82f6, #60a5fa);
            background-size: 600% 600%;
            animation: gradientShift 15s ease infinite;
        }

        .admin-badge {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="gradient-bg min-h-screen flex items-center justify-center p-4">
    
    <!-- Background Decorations -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-72 h-72 bg-blue-500/20 rounded-full blur-3xl floating"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl floating" style="animation-delay: 1s;"></div>
    </div>

    <!-- Login Container -->
    <div class="relative w-full max-w-md">
        
        <!-- Admin Badge -->
        <div class="text-center mb-6">
            <div class="inline-block bg-red-600 text-white px-6 py-2 rounded-full text-sm font-bold shadow-2xl admin-badge">
                <i data-feather="shield" class="inline w-4 h-4 mr-1"></i>
                ADMINISTRATOR ACCESS
            </div>
        </div>

        <!-- Card -->
        <div class="bg-gray-900/90 backdrop-blur-xl rounded-2xl shadow-2xl border border-gray-700 overflow-hidden">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 p-8 text-center">
                <div class="w-20 h-20 bg-white/20 rounded-full mx-auto mb-4 flex items-center justify-center backdrop-blur-sm">
                    <img src="<?= base_url('assets/images/logo pasti.png'); ?>" alt="Logo" class="w-16 h-16 object-contain">
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Admin Portal</h1>
                <p class="text-blue-100 text-sm">Secure Administrative Access</p>
            </div>

            <!-- Form -->
            <div class="p-8">
                <?php if($this->session->flashdata('error')): ?>
                    <div class="mb-6 p-4 rounded-lg bg-red-900/50 border border-red-500 text-red-200 text-sm flex items-start">
                        <i data-feather="alert-circle" class="w-5 h-5 mr-2 flex-shrink-0 mt-0.5"></i>
                        <span><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('auth/login'); ?>" method="POST" class="space-y-6">
                    
                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i data-feather="user" class="inline w-4 h-4 mr-1"></i>
                            Admin Username
                        </label>
                        <input type="text" 
                               name="username" 
                               required
                               placeholder="Enter your admin username"
                               class="w-full px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">
                            <i data-feather="lock" class="inline w-4 h-4 mr-1"></i>
                            Admin Password
                        </label>
                        <input type="password" 
                               name="password" 
                               required
                               placeholder="Enter your admin password"
                               class="w-full px-4 py-3 bg-gray-800 border border-gray-600 rounded-lg text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center text-sm text-gray-300 cursor-pointer">
                            <input type="checkbox" class="w-4 h-4 rounded border-gray-600 bg-gray-800 text-blue-600 focus:ring-blue-500 focus:ring-offset-gray-900">
                            <span class="ml-2">Remember me</span>
                        </label>
                        <a href="<?= site_url('auth/forgot_password'); ?>" class="text-sm text-blue-400 hover:text-blue-300 transition-colors">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white font-semibold py-3 rounded-lg transition-all duration-300 transform hover:scale-[1.02] shadow-lg hover:shadow-xl flex items-center justify-center space-x-2">
                        <i data-feather="log-in" class="w-5 h-5"></i>
                        <span>Sign In as Admin</span>
                    </button>

                </form>

                <!-- Footer Info -->
                <div class="mt-8 pt-6 border-t border-gray-700 text-center">
                    <p class="text-sm text-gray-400">
                        <i data-feather="info" class="inline w-4 h-4 mr-1"></i>
                        This is a restricted area for administrators only
                    </p>
                    <a href="<?= site_url('auth'); ?>" class="text-sm text-blue-400 hover:text-blue-300 mt-2 inline-block">
                        ← Back to regular login
                    </a>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="text-center mt-6 text-sm text-gray-300">
            <p>© <?= date('Y'); ?> IT-Non Pulic Service - CGK</p>
        </div>
    </div>

    <!-- Feather Icons -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
        feather.replace();
    </script>
</body>
</html>
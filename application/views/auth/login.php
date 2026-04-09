<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png'); ?>" />

    <style>
        /* ✨ GOOGLE FONT IMPORT - DITAMBAHKAN */
        @import url('https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Dancing+Script:wght@400..700&family=Pacifico&display=swap');

        /* Login Page Styling - DARK THEME dengan Background PNG */
        body {
            background: #111827;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        /* ✨ BACKGROUND PNG LAYER */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('<?= base_url('assets/images/WhatsApp Image 2025-10-26 at 09.30.37.jpeg'); ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            opacity: 2.15; /* Transparansi agar tidak terlalu dominan */
            z-index: 0;
        }

        /* Dark overlay untuk kontras yang lebih baik */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.63);
            z-index: 1;
        }

        /* Pastikan konten di atas background */
        .content-wrapper {
            position: relative;
            z-index: 10;
        }

        /* ✨ CLASS FONT BARU - DITAMBAHKAN */
        .font-cursive {
            font-family: 'Bricolage Grotesque', cursive;
        }

        /* Glass effect untuk card login */
        .glass-effect {
            background: rgba(31, 41, 55, 0.85);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Button gradient */
        .btn-gradient {
            background: linear-gradient(135deg, #595ea0ff 0%, #764ba2 100%);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(124, 141, 223, 0.3);
        }

        /* Floating animation */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        /* Input styling - TRANSPARAN dengan text putih */
        .input-focus {
            transition: all 0.3s ease;
            background: rgba(55, 65, 81, 0.5) !important;
            color: white;
        }

        .input-focus:focus {
            background: rgba(55, 65, 81, 0.7) !important;
            color: white;
        }

        .input-focus::placeholder {
            color: rgba(156, 163, 175, 0.7);
        }

        /* Alert slide animation */
        .alert-slide {
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Link hover effect */
        .link-hover {
            transition: all 0.2s ease;
        }

        .link-hover:hover {
            transform: translateX(5px);
        }

        /* Logo glow effect */
        .logo-glow {
            filter: drop-shadow(0 0 20px rgba(124, 141, 223, 0.5));
            border-radius: 1rem; /* sudut melengkung */
            border: 1px solid rgba(255, 255, 255, 0.1); /* garis halus */
            padding: 4px; /* jarak kecil di sekitar logo */
            background: rgba(255, 255, 255, 0.05); /* efek kaca lembut */
        }
    </style>
</head>
<body>
    <!-- Content Wrapper untuk z-index -->
    <div class="content-wrapper min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            
            <!-- Logo & Title -->
            <div class="text-center mb-8 floating">
                <img src="<?= base_url('assets/images/logo pasti.png'); ?>" 
                    alt="Logo" 
                    class="w-24 h-24 mx-auto mb-4 logo-glow rounded-2xl shadow-lg border border-gray-600/30">
                <h1 class="text-5xl font-bold text-white mb-2 font-cursive">Tonella</h1>
                <p class="text-gray-400">Toner Online Logging and Analytics Application</p>
            </div>


            <!-- Login Card -->
            <div class="glass-effect rounded-2xl shadow-2xl p-8">
                
                <?php if($this->session->flashdata('success')): ?>
                    <div class="alert-slide bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-xl mb-6 flex items-center space-x-3">
                        <i data-feather="check-circle" class="w-5 h-5"></i>
                        <span class="text-sm"><?= $this->session->flashdata('success'); ?></span>
                    </div>
                <?php endif; ?>

                <?php if($this->session->flashdata('error')): ?>
                    <div class="alert-slide bg-red-500/20 border border-red-500/50 text-red-300 px-4 py-3 rounded-xl mb-6 flex items-center space-x-3">
                        <i data-feather="alert-circle" class="w-5 h-5"></i>
                        <span class="text-sm"><?= $this->session->flashdata('error'); ?></span>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('auth/login'); ?>" method="POST" id="loginForm" class="space-y-5">
                    
                    <!-- Username Input -->
                    <div class="relative">
                        <label class="block text-sm font-medium mb-2 text-gray-300">
                            <i data-feather="user" class="w-4 h-4 inline mr-1"></i>
                            Username
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i data-feather="user" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   placeholder="Masukkan username" 
                                   class="input-focus w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required 
                                   autofocus>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="relative">
                        <label class="block text-sm font-medium mb-2 text-gray-300">
                            <i data-feather="lock" class="w-4 h-4 inline mr-1"></i>
                            Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i data-feather="lock" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Masukkan password" 
                                   class="input-focus w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required>
                            <button type="button" 
                                    id="togglePassword" 
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <i data-feather="eye-off" id="eyeIcon" class="w-5 h-5 text-gray-400 hover:text-gray-300"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Forgot Password Link 
                    <div class="flex justify-end">
                        <a href="<?= site_url('auth/forgot_password'); ?>" 
                           class="link-hover text-sm text-blue-400 hover:text-blue-300 font-medium inline-flex items-center space-x-1">
                            <span>Lupa Password?</span>
                            <i data-feather="arrow-right" class="w-3 h-3"></i>
                        </a>
                    </div>-->

                    <!-- Login Button -->
                    <button type="submit" id="submitBtn" class="btn-gradient w-full py-3.5 rounded-xl font-semibold text-white shadow-xl">
                        <div id="btnContent" class="flex items-center justify-center space-x-2">
                            <span>Sign In</span>
                            <i data-feather="log-in" class="w-5 h-5"></i>
                        </div>
                    </button>
                </form>

                <!-- Register Link -->
                <div class="mt-6 text-center text-sm text-gray-400">
                    Belum punya akun? 
                    <a href="<?= site_url('auth/register'); ?>" class="link-hover text-blue-400 hover:text-blue-300 font-medium">
                        Daftar Sekarang
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-gray-500 text-xs">&copy; <?= date('Y') ?> IT-Non Public Service - CGK</p>
            </div>

        </div>
    </div>

<!-- Feather Icons -->
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
    feather.replace();
</script>

<!-- Custom Scripts -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // Toggle password visibility
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if(togglePassword) {
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Update icon
            const eyeIcon = document.getElementById('eyeIcon');
            
            // LOGIKA BENAR:
            // Password TERSEMBUNYI (type=password) → icon eye-off (mata tercoret)
            // Password TERLIHAT (type=text) → icon eye (mata terbuka)
            if(type === 'password') {
                eyeIcon.setAttribute('data-feather', 'eye-off');  // Hidden = eye-off
            } else {
                eyeIcon.setAttribute('data-feather', 'eye');  // Visible = eye
            }
            
            feather.replace();
        });
    }

    // Form submission with loading state
    const loginForm = document.getElementById('loginForm');
    const submitBtn = document.getElementById('submitBtn');
    const btnContent = document.getElementById('btnContent');
    
    if(loginForm) {
        loginForm.addEventListener('submit', function(e) {
            submitBtn.disabled = true;
            btnContent.innerHTML = `
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Signing In...</span>
            `;
        });
    }

    // Input focus effects
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.classList.add('ring-2', 'ring-blue-500/50');
        });
        
        input.addEventListener('blur', function() {
            this.classList.remove('ring-2', 'ring-blue-500/50');
        });
    });

    // Auto-hide flash messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-slide');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);
});
</script>
</body>
</html>
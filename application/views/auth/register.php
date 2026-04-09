<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png'); ?>" />

    <style>
        /* Register Page Styling - DARK THEME dengan Background PNG */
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
            opacity: 2.15;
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

        /* Glass effect untuk card register */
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

        /* Button untuk Admin */
        .btn-admin {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            transition: all 0.3s ease;
        }

        .btn-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(220, 38, 38, 0.3);
        }

        /* Button untuk Super Admin */
        .btn-super-admin {
            background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
            transition: all 0.3s ease;
        }

        .btn-super-admin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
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
            border-radius: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 4px;
            background: rgba(255, 255, 255, 0.05);
        }

        /* Password strength indicator */
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        /* Grid layout untuk form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
        }

        @media (min-width: 640px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .full-width {
                grid-column: span 2;
            }
        }

        /* Info box styling */
        .info-box {
            background: rgba(59, 130, 246, 0.1);
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        /* Super Admin glow effect */
        .super-admin-glow {
            animation: superAdminGlow 2s ease-in-out infinite alternate;
        }

        @keyframes superAdminGlow {
            from {
                box-shadow: 0 0 20px rgba(124, 58, 237, 0.5);
            }
            to {
                box-shadow: 0 0 30px rgba(124, 58, 237, 0.8);
            }
        }
    </style>
</head>
<body>
    <!-- Content Wrapper untuk z-index -->
    <div class="content-wrapper min-h-screen flex items-center justify-center p-6 py-12">
        <div class="w-full max-w-2xl">
            
            <!-- Logo & Title -->
            <div class="text-center mb-8 floating">
                <img src="<?= base_url('assets/images/logo pasti.png'); ?>" 
                    alt="Logo" 
                    class="w-24 h-24 mx-auto mb-4 logo-glow rounded-2xl shadow-lg border border-gray-600/30">
                <h1 class="text-3xl font-bold text-white mb-2">Create Account</h1>
                <p class="text-gray-400">Join TONELLA today</p>
            </div>

            <!-- Register Card -->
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

                <!-- Info Box -->
                <div class="info-box rounded-xl p-4 mb-6">
                    <div class="flex items-start gap-3">
                        <i data-feather="info" class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5"></i>
                        <div class="text-sm text-gray-300">
                            <p class="font-semibold mb-2">Perbedaan Role:</p>
                            <ul class="space-y-1 text-gray-400">
                                <li><span class="text-red-400 font-medium">Admin:</span> Username harus menggunakan <code class="bg-gray-700 px-1 rounded">.cgk</code> (contoh: admin.cgk)</li>
                                <li><span class="text-purple-400 font-medium">Super Admin:</span> Username harus menggunakan <code class="bg-gray-700 px-1 rounded">.IT</code> (contoh: superuser.IT)</li>
                                <li><span class="text-blue-400 font-medium">User:</span> Username biasa tanpa suffix (contoh: username123)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <form action="<?= site_url('auth/register'); ?>" method="POST" id="registerForm" class="form-grid">
                    
                    <!-- Full Name Input -->
                    <div class="full-width relative">
                        <label class="block text-sm font-medium mb-2 text-gray-300">
                            <i data-feather="user" class="w-4 h-4 inline mr-1"></i>
                            Full Name
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i data-feather="user" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   placeholder="Enter your full name" 
                                   value="<?= set_value('name'); ?>"
                                   class="input-focus w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required 
                                   autofocus>
                        </div>
                    </div>

                    <!-- Username Input -->
                    <div class="relative">
                        <label class="block text-sm font-medium mb-2 text-gray-300">
                            <i data-feather="at-sign" class="w-4 h-4 inline mr-1"></i>
                            Username
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i data-feather="at-sign" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="text" 
                                   id="username" 
                                   name="username" 
                                   placeholder="Choose username" 
                                   value="<?= set_value('username'); ?>"
                                   class="input-focus w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required>
                        </div>
                        <p class="text-xs mt-1" id="roleHint">
                            <span class="text-gray-400">Role: </span>
                            <span id="roleText" class="font-medium text-blue-400">User</span>
                        </p>
                    </div>

                    <!-- Email Input -->
                    <div class="relative">
                        <label class="block text-sm font-medium mb-2 text-gray-300">
                            <i data-feather="mail" class="w-4 h-4 inline mr-1"></i>
                            Email Address
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i data-feather="mail" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   placeholder="your.email@example.com" 
                                   value="<?= set_value('email'); ?>"
                                   class="input-focus w-full pl-12 pr-4 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required>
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
                                   placeholder="Min. 6 characters" 
                                   class="input-focus w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required 
                                   minlength="6">
                            <button type="button" 
                                    id="togglePassword" 
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <i data-feather="eye-off" id="eyeIcon" class="w-5 h-5 text-gray-400 hover:text-gray-300"></i>
                            </button>
                        </div>
                        <!-- Password Strength Indicator -->
                        <div class="mt-2 flex gap-1">
                            <div class="strength-bar flex-1 bg-gray-600" id="strength1"></div>
                            <div class="strength-bar flex-1 bg-gray-600" id="strength2"></div>
                            <div class="strength-bar flex-1 bg-gray-600" id="strength3"></div>
                            <div class="strength-bar flex-1 bg-gray-600" id="strength4"></div>
                        </div>
                        <p class="text-xs text-gray-400 mt-1" id="strengthText">Enter a password</p>
                    </div>

                    <!-- Confirm Password Input -->
                    <div class="relative">
                        <label class="block text-sm font-medium mb-2 text-gray-300">
                            <i data-feather="lock" class="w-4 h-4 inline mr-1"></i>
                            Confirm Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i data-feather="lock" class="w-5 h-5 text-gray-400"></i>
                            </div>
                            <input type="password" 
                                   id="password_confirm" 
                                   name="password_confirm" 
                                   placeholder="Confirm your password" 
                                   class="input-focus w-full pl-12 pr-12 py-3.5 rounded-xl border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500/50" 
                                   required>
                            <button type="button" 
                                    id="togglePasswordConfirm" 
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center">
                                <i data-feather="eye-off" id="eyeIconConfirm" class="w-5 h-5 text-gray-400 hover:text-gray-300"></i>
                            </button>
                        </div>
                        <p class="text-xs mt-1" id="matchText"></p>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="full-width">
                        <label class="flex items-start space-x-3 cursor-pointer group">
                            <input type="checkbox" 
                                   id="terms" 
                                   name="terms" 
                                   class="mt-1 w-5 h-5 rounded border-gray-600 bg-gray-700 text-blue-500 focus:ring-2 focus:ring-blue-500/50" 
                                   required>
                            <span class="text-sm text-gray-300 group-hover:text-white transition">
                                I agree to the 
                                <a href="#" class="text-blue-400 hover:text-blue-300 font-medium">Terms & Conditions</a> 
                                and 
                                <a href="#" class="text-blue-400 hover:text-blue-300 font-medium">Privacy Policy</a>
                            </span>
                        </label>
                    </div>

                    <!-- Register Button -->
                    <div class="full-width">
                        <button type="submit" id="submitBtn" class="btn-gradient w-full py-3.5 rounded-xl font-semibold text-white shadow-xl">
                            <div id="btnContent" class="flex items-center justify-center space-x-2">
                                <span>Create Account as User</span>
                                <i data-feather="user-plus" class="w-5 h-5"></i>
                            </div>
                        </button>
                    </div>
                </form>

                <!-- Login Link -->
                <div class="mt-6 text-center text-sm text-gray-400">
                    Already have an account? 
                    <a href="<?= site_url('auth'); ?>" class="link-hover text-blue-400 hover:text-blue-300 font-medium">
                        Sign In
                    </a>
                </div>
            </div>

            <!-- Footer -->
            <div class="mt-8 text-center">
                <p class="text-gray-500 text-xs">&copy; <?= date('Y') ?> IT-Non Public Services - CGK</p>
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
    function setupPasswordToggle(toggleId, inputId, iconId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        
        if(toggle && input && eyeIcon) {
            toggle.addEventListener('click', function() {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                
                // Password TERSEMBUNYI (type=password) → icon eye-off
                // Password TERLIHAT (type=text) → icon eye
                if(type === 'password') {
                    eyeIcon.setAttribute('data-feather', 'eye-off');
                } else {
                    eyeIcon.setAttribute('data-feather', 'eye');
                }
                
                feather.replace();
            });
        }
    }
    
    setupPasswordToggle('togglePassword', 'password', 'eyeIcon');
    setupPasswordToggle('togglePasswordConfirm', 'password_confirm', 'eyeIconConfirm');

    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthBars = [
        document.getElementById('strength1'),
        document.getElementById('strength2'),
        document.getElementById('strength3'),
        document.getElementById('strength4')
    ];
    const strengthText = document.getElementById('strengthText');
    
    if(passwordInput) {
        passwordInput.addEventListener('input', function() {
            const value = this.value;
            let strength = 0;
            
            if(value.length >= 6) strength++;
            if(value.length >= 10) strength++;
            if(/[a-z]/.test(value) && /[A-Z]/.test(value)) strength++;
            if(/[0-9]/.test(value) && /[^a-zA-Z0-9]/.test(value)) strength++;
            
            // Reset all bars
            strengthBars.forEach(bar => {
                bar.style.backgroundColor = '#4B5563';
            });
            
            // Update bars based on strength
            const colors = ['#EF4444', '#F59E0B', '#10B981', '#10B981'];
            const texts = ['Weak password', 'Fair password', 'Good password', 'Strong password'];
            
            if(strength > 0) {
                for(let i = 0; i < strength; i++) {
                    strengthBars[i].style.backgroundColor = colors[strength - 1];
                }
                strengthText.textContent = texts[strength - 1];
                strengthText.style.color = colors[strength - 1];
            } else {
                strengthText.textContent = 'Enter a password';
                strengthText.style.color = '#9CA3AF';
            }
        });
    }

    // Password match checker
    const passwordConfirm = document.getElementById('password_confirm');
    const matchText = document.getElementById('matchText');
    
    function checkPasswordMatch() {
        if(passwordConfirm.value === '') {
            matchText.textContent = '';
            return;
        }
        
        if(passwordInput.value === passwordConfirm.value) {
            matchText.textContent = '✓ Passwords match';
            matchText.style.color = '#10B981';
        } else {
            matchText.textContent = '✗ Passwords do not match';
            matchText.style.color = '#EF4444';
        }
    }
    
    if(passwordConfirm) {
        passwordConfirm.addEventListener('input', checkPasswordMatch);
        passwordInput.addEventListener('input', checkPasswordMatch);
    }

    // Real-time detection role berdasarkan username
    const usernameInput = document.getElementById('username');
    const roleText = document.getElementById('roleText');
    const submitBtn = document.getElementById('submitBtn');
    const btnContent = document.getElementById('btnContent');
    
    usernameInput.addEventListener('input', function() {
        const username = this.value.trim();
        
        // Deteksi untuk Super Admin (.IT)
        if (username.endsWith('.IT')) {
            // Super Admin
            roleText.textContent = 'Super Administrator';
            roleText.classList.remove('text-blue-400', 'text-red-400');
            roleText.classList.add('text-purple-400');
            
            // Update button dengan efek glow
            submitBtn.classList.remove('btn-gradient', 'btn-admin');
            submitBtn.classList.add('btn-super-admin', 'super-admin-glow');
            btnContent.innerHTML = `
                <span>Create Account as Super Admin</span>
                <i data-feather="shield" class="w-5 h-5"></i>
            `;
            feather.replace();
        } 
        // Deteksi untuk Admin (.cgk)
        else if (username.endsWith('.cgk')) {
            // Admin
            roleText.textContent = 'Administrator';
            roleText.classList.remove('text-blue-400', 'text-purple-400');
            roleText.classList.add('text-red-400');
            
            // Update button
            submitBtn.classList.remove('btn-gradient', 'btn-super-admin', 'super-admin-glow');
            submitBtn.classList.add('btn-admin');
            btnContent.innerHTML = `
                <span>Create Account as Admin</span>
                <i data-feather="user-plus" class="w-5 h-5"></i>
            `;
            feather.replace();
        } 
        // Default User
        else {
            // User
            roleText.textContent = 'User';
            roleText.classList.remove('text-red-400', 'text-purple-400');
            roleText.classList.add('text-blue-400');
            
            // Update button
            submitBtn.classList.remove('btn-admin', 'btn-super-admin', 'super-admin-glow');
            submitBtn.classList.add('btn-gradient');
            btnContent.innerHTML = `
                <span>Create Account as User</span>
                <i data-feather="user-plus" class="w-5 h-5"></i>
            `;
            feather.replace();
        }
    });

    // Form submission with loading state
    const registerForm = document.getElementById('registerForm');
    
    if(registerForm) {
        registerForm.addEventListener('submit', function(e) {
            // Check password match
            if(passwordInput.value !== passwordConfirm.value) {
                e.preventDefault();
                alert('Passwords do not match!');
                return;
            }
            
            const username = usernameInput.value.trim();
            let roleType = 'User';
            
            if (username.endsWith('.IT')) {
                roleType = 'Super Admin';
            } else if (username.endsWith('.cgk')) {
                roleType = 'Admin';
            }
            
            submitBtn.disabled = true;
            btnContent.innerHTML = `
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Creating ${roleType} Account...</span>
            `;
        });
    }

    // Input focus effects
    const inputs = document.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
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
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Profile' ?></title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
<!-- Font Awesome for eye icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    .profile-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .profile-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);
    }
    .input-group {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        pointer-events: none;
    }
    .has-icon {
        padding-left: 40px;
    }
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    .alert-slide {
        animation: slideIn 0.3s ease-out;
    }
    /* Style untuk toggle password button */
    .toggle-password-btn {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .toggle-password-btn:hover {
        color: #60a5fa;
    }
    .toggle-password-btn.disabled {
        cursor: not-allowed;
        opacity: 0.5;
    }
    /* Style untuk field yang tidak bisa diubah */
    .readonly-field {
        background-color: #374151 !important;
        color: #9CA3AF !important;
        cursor: not-allowed;
        opacity: 0.7;
    }
</style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<!-- Sidebar -->
<?php $this->load->view('partials/menu'); ?>

<!-- Main Content -->
<div class="flex-1 flex flex-col">
    <div class="p-6 flex-grow">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                    <i data-feather="user" class="w-8 h-8 inline mr-2 text-blue-600"></i>
                    My Profile
                </h1>
                <p class="text-sm text-gray-400 mt-2">Manage your account settings and preferences</p>
            </div>
            <a href="<?= base_url('dashboard') ?>" 
               class="bg-gray-700 hover:bg-gray-600 px-4 py-2 rounded-lg transition flex items-center space-x-2">
                <i data-feather="arrow-left" class="w-4 h-4"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert-slide mb-6 bg-green-600 text-white px-6 py-4 rounded-xl shadow-lg flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <i data-feather="check-circle" class="w-6 h-6"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium"><?= $this->session->flashdata('success') ?></p>
                </div>
                <button onclick="this.parentElement.remove()" class="flex-shrink-0 hover:bg-green-700 p-1 rounded">
                    <i data-feather="x" class="w-5 h-5"></i>
                </button>
            </div>
        <?php endif; ?>

        <?php if($this->session->flashdata('error')): ?>
            <div class="alert-slide mb-6 bg-red-600 text-white px-6 py-4 rounded-xl shadow-lg flex items-center space-x-3">
                <div class="flex-shrink-0">
                    <i data-feather="alert-circle" class="w-6 h-6"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium"><?= $this->session->flashdata('error') ?></p>
                </div>
                <button onclick="this.parentElement.remove()" class="flex-shrink-0 hover:bg-red-700 p-1 rounded">
                    <i data-feather="x" class="w-5 h-5"></i>
                </button>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Profile Info Card -->
            <div class="lg:col-span-1">
                <div class="profile-card bg-gray-800 rounded-xl shadow-lg p-6">
                    <!-- Avatar -->
                    <div class="flex flex-col items-center mb-6">
                        <div class="relative">
                            <?php if(!empty($user->avatar) && file_exists('./assets/images/profile/' . $user->avatar)): ?>
                                <img src="<?= base_url('assets/images/profile/' . $user->avatar) ?>" alt="Avatar" class="w-32 h-32 rounded-full object-cover shadow-xl border-4 border-gray-800">
                            <?php else: ?>
                                <div class="w-32 h-32 bg-gradient-to-br from-blue-600 to-purple-600 rounded-full flex items-center justify-center shadow-xl border-4 border-gray-800">
                                    <span class="text-4xl font-bold text-white">
                                        <?= strtoupper(substr($user->username ?? 'U', 0, 1)) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            <div class="absolute bottom-0 right-0 w-10 h-10 bg-green-500 rounded-full border-4 border-gray-800 flex items-center justify-center shadow-lg">
                                <i data-feather="check" class="w-5 h-5 text-white"></i>
                            </div>
                        </div>
                        <h2 class="mt-4 text-xl font-bold text-white"><?= htmlspecialchars($user->username ?? 'User') ?></h2>
                        <p class="text-sm text-gray-400"><?= htmlspecialchars($user->role ?? 'User') ?></p>
                    </div>

                    <!-- Quick Info -->
                    <div class="space-y-3">
                        <div class="bg-gray-700 rounded-lg p-3 flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <i data-feather="mail" class="w-5 h-5 text-blue-400"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs text-gray-400">Email</p>
                                <p class="text-sm text-white truncate"><?= htmlspecialchars($user->email ?? 'No email') ?></p>
                            </div>
                        </div>

                        <div class="bg-gray-700 rounded-lg p-3 flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <i data-feather="shield" class="w-5 h-5 text-green-400"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-400">Role</p>
                                <p class="text-sm text-white capitalize"><?= htmlspecialchars($user->role ?? 'User') ?></p>
                            </div>
                        </div>

                        <div class="bg-gray-700 rounded-lg p-3 flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <i data-feather="calendar" class="w-5 h-5 text-purple-400"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-xs text-gray-400">Member Since</p>
                                <p class="text-sm text-white"><?= date('F Y') ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Security Info -->
                    <div class="mt-6 p-4 bg-blue-900 bg-opacity-30 rounded-lg border border-blue-700">
                        <div class="flex items-start space-x-3">
                            <i data-feather="info" class="w-5 h-5 text-blue-400 flex-shrink-0 mt-0.5"></i>
                            <div>
                                <h3 class="text-sm font-semibold text-blue-400 mb-1">Security Tips</h3>
                                <ul class="text-xs text-gray-300 space-y-1">
                                    <li>• Use a strong password</li>
                                    <li>• Change password regularly</li>
                                    <li>• Don't share your credentials</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="lg:col-span-2">
                <div class="profile-card bg-gray-800 rounded-xl shadow-lg p-8">
                    <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-gray-700">
                        <div class="p-2 bg-blue-600 rounded-lg">
                            <i data-feather="edit-3" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-white">Edit Profile</h2>
                            <p class="text-sm text-gray-400">Update your account information</p>
                        </div>
                    </div>

                    <form action="<?= site_url('profile/update') ?>" method="post" id="profileForm" class="space-y-6" enctype="multipart/form-data">
                        
                        <!-- Avatar Upload Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i data-feather="image" class="w-4 h-4 inline mr-1"></i>
                                Profile Avatar
                            </label>
                            <label class="block cursor-pointer">
                                <div class="w-full flex justify-between items-center bg-gray-700 border border-gray-600 hover:border-blue-500 rounded-lg px-4 py-3 text-white transition overflow-hidden">
                                    <span id="avatarFileName" class="text-gray-400 text-sm truncate">Choose an image file... (Max 2MB)</span>
                                    <div class="bg-blue-600 px-3 py-1 rounded text-xs font-semibold ml-2 flex-shrink-0">Browse</div>
                                </div>
                                <input type="file" name="avatar" id="avatarInput" class="hidden" accept=".jpg,.jpeg,.png,.gif">
                            </label>
                            <p class="mt-1 text-xs text-gray-400">Allowed types: JPG, PNG, GIF</p>
                        </div>

                        <!-- Username Field - TIDAK BISA DIUBAH -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i data-feather="user" class="w-4 h-4 inline mr-1"></i>
                                Username
                            </label>
                            <div class="input-group">
                                <i data-feather="user" class="w-5 h-5 text-gray-400 input-icon"></i>
                                <input type="text" 
                                       name="username" 
                                       value="<?= htmlspecialchars($user->username ?? '') ?>"
                                       class="has-icon w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 readonly-field"
                                       placeholder="Enter your username"
                                       readonly
                                       disabled>
                            </div>
                            <p class="mt-1 text-xs text-gray-400 flex items-center">
                                <i data-feather="info" class="w-3 h-3 mr-1"></i>
                                Username cannot be changed
                            </p>
                        </div>

                        <!-- Email Field (jika ada) -->
                        <?php if(isset($user->email)): ?>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i data-feather="mail" class="w-4 h-4 inline mr-1"></i>
                                Email
                            </label>
                            <div class="input-group">
                                <i data-feather="mail" class="w-5 h-5 text-gray-400 input-icon"></i>
                                <input type="email" 
                                       name="email" 
                                       value="<?= htmlspecialchars($user->email ?? '') ?>"
                                       class="has-icon w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                       placeholder="Enter your email"
                                       required>
                            </div>
                            <p class="mt-1 text-xs text-gray-400">Your email address</p>
                        </div>
                        <?php endif; ?>

                        <!-- Current Password Info -->
                        <div class="bg-gray-700 bg-opacity-50 rounded-lg p-4 border border-gray-600">
                            <div class="flex items-start space-x-3">
                                <i data-feather="lock" class="w-5 h-5 text-yellow-400 flex-shrink-0 mt-0.5"></i>
                                <div class="flex-1">
                                    <h3 class="text-sm font-semibold text-yellow-400 mb-1">Change Password</h3>
                                    <p class="text-xs text-gray-300">Leave blank if you don't want to change your password</p>
                                </div>
                            </div>
                        </div>

                        <!-- New Password Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i data-feather="key" class="w-4 h-4 inline mr-1"></i>
                                New Password
                            </label>
                            <div class="input-group relative">
                                <i data-feather="lock" class="w-5 h-5 text-gray-400 input-icon"></i>
                                <input type="password" 
                                       id="password"
                                       name="password" 
                                       class="has-icon w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 pr-12 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                       placeholder="Enter new password (min. 6 characters)">
                                <button type="button" 
                                        id="togglePassword"
                                        class="toggle-password-btn disabled absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-200 focus:outline-none">
                                    <i class="fas fa-eye-slash text-lg"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <div class="flex items-center space-x-2">
                                    <div class="flex-1 h-1.5 bg-gray-700 rounded-full overflow-hidden">
                                        <div id="passwordStrength" class="h-full transition-all duration-300"></div>
                                    </div>
                                    <span id="strengthText" class="text-xs text-gray-400"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                <i data-feather="check-circle" class="w-4 h-4 inline mr-1"></i>
                                Confirm Password
                            </label>
                            <div class="input-group relative">
                                <i data-feather="lock" class="w-5 h-5 text-gray-400 input-icon"></i>
                                <input type="password" 
                                       id="password_confirm"
                                       name="password_confirm" 
                                       class="has-icon w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 pr-12 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                       placeholder="Confirm your new password">
                                <button type="button" 
                                        id="togglePasswordConfirm"
                                        class="toggle-password-btn disabled absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-200 focus:outline-none">
                                    <i class="fas fa-eye-slash text-lg"></i>
                                </button>
                            </div>
                            <p id="passwordMatch" class="mt-1 text-xs"></p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-6 border-t border-gray-700">
                            <button type="submit" 
                                    class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-medium py-3 px-6 rounded-lg transition flex items-center justify-center space-x-2 shadow-lg">
                                <i data-feather="save" class="w-5 h-5"></i>
                                <span>Save Changes</span>
                            </button>
                            <a href="<?= base_url('dashboard') ?>" 
                               class="flex-1 bg-gray-700 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition flex items-center justify-center space-x-2">
                                <i data-feather="x" class="w-5 h-5"></i>
                                <span>Cancel</span>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Activity Card -->
                <div class="profile-card bg-gray-800 rounded-xl shadow-lg p-6 mt-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="p-2 bg-green-600 rounded-lg">
                            <i data-feather="activity" class="w-5 h-5"></i>
                        </div>
                        <h3 class="text-lg font-bold">Recent Activity</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-center space-x-3 p-3 bg-gray-700 rounded-lg">
                            <i data-feather="log-in" class="w-5 h-5 text-green-400"></i>
                            <div class="flex-1">
                                <p class="text-sm text-white">Last login</p>
                                <p class="text-xs text-gray-400"><?= date('F d, Y H:i') ?></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-3 p-3 bg-gray-700 rounded-lg">
                            <i data-feather="clock" class="w-5 h-5 text-blue-400"></i>
                            <div class="flex-1">
                                <p class="text-sm text-white">Session active</p>
                                <p class="text-xs text-gray-400">Currently online</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<script src="https://unpkg.com/feather-icons"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    feather.replace();

    // Auto hide flash messages
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert-slide');
        alerts.forEach(alert => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(100%)';
            setTimeout(() => alert.remove(), 300);
        });
    }, 5000);

    // Password visibility toggle dengan logic baru
    function setupPasswordToggle(toggleId, inputId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        
        if (toggle && input) {
            const icon = toggle.querySelector('i');
            
            // Function untuk update icon
            function updateIcon(hasValue, isVisible) {
                if (!hasValue) {
                    // Jika tidak ada value, tampilkan eye-slash (tercoret)
                    icon.className = 'fas fa-eye-slash text-lg';
                    toggle.classList.add('disabled');
                } else {
                    // Jika ada value
                    toggle.classList.remove('disabled');
                    if (isVisible) {
                        // Password terlihat, tampilkan eye (tidak tercoret)
                        icon.className = 'fas fa-eye text-lg';
                    } else {
                        // Password tersembunyi, tampilkan eye-slash (tercoret)
                        icon.className = 'fas fa-eye-slash text-lg';
                    }
                }
            }
            
            // Initial state
            updateIcon(input.value.length > 0, false);
            
            // Event ketika input berubah
            input.addEventListener('input', function() {
                const hasValue = this.value.length > 0;
                const isVisible = this.type === 'text';
                updateIcon(hasValue, isVisible);
            });
            
            // Event ketika tombol diklik
            toggle.addEventListener('click', function() {
                // Jika input kosong, jangan lakukan apa-apa
                if (input.value.length === 0) {
                    return;
                }
                
                // Toggle visibility
                const isCurrentlyPassword = input.type === 'password';
                input.type = isCurrentlyPassword ? 'text' : 'password';
                
                // Update icon
                updateIcon(true, isCurrentlyPassword);
            });
        }
    }

    setupPasswordToggle('togglePassword', 'password');
    setupPasswordToggle('togglePasswordConfirm', 'password_confirm');

    // Password strength checker
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('passwordStrength');
    const strengthText = document.getElementById('strengthText');

    if (passwordInput && strengthBar && strengthText) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let message = '';
            let color = '';
            let width = '0%';

            if (password.length === 0) {
                strengthBar.style.width = '0%';
                strengthText.textContent = '';
                return;
            }

            // Calculate strength
            if (password.length >= 6) strength++;
            if (password.length >= 10) strength++;
            if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^a-zA-Z0-9]/.test(password)) strength++;

            // Set color and message based on strength
            if (strength <= 2) {
                color = 'bg-red-500';
                message = 'Weak';
                width = '33%';
            } else if (strength <= 3) {
                color = 'bg-yellow-500';
                message = 'Medium';
                width = '66%';
            } else {
                color = 'bg-green-500';
                message = 'Strong';
                width = '100%';
            }

            strengthBar.className = `h-full transition-all duration-300 ${color}`;
            strengthBar.style.width = width;
            strengthText.textContent = message;
            strengthText.className = `text-xs ${color.replace('bg-', 'text-')}`;
        });
    }

    // Password match checker
    const passwordConfirm = document.getElementById('password_confirm');
    const matchText = document.getElementById('passwordMatch');

    if (passwordInput && passwordConfirm && matchText) {
        function checkPasswordMatch() {
            if (passwordConfirm.value === '') {
                matchText.textContent = '';
                matchText.className = 'mt-1 text-xs';
                return;
            }

            if (passwordInput.value === passwordConfirm.value) {
                matchText.textContent = '✓ Passwords match';
                matchText.className = 'mt-1 text-xs text-green-500';
            } else {
                matchText.textContent = '✗ Passwords do not match';
                matchText.className = 'mt-1 text-xs text-red-500';
            }
        }

        passwordInput.addEventListener('input', checkPasswordMatch);
        passwordConfirm.addEventListener('input', checkPasswordMatch);
    }

    // Form validation
    const form = document.getElementById('profileForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const password = passwordInput.value;
            const confirm = passwordConfirm.value;

            // If password fields are filled, validate them
            if (password || confirm) {
                if (password.length < 6) {
                    e.preventDefault();
                    alert('Password must be at least 6 characters long');
                    passwordInput.focus();
                    return false;
                }

                if (password !== confirm) {
                    e.preventDefault();
                    alert('Passwords do not match');
                    passwordConfirm.focus();
                    return false;
                }
            }
        });
    }

    // Animate cards on load
    const cards = document.querySelectorAll('.profile-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        setTimeout(() => {
            card.style.transition = 'all 0.5s ease-out';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });

    // Avatar file input listener
    const avatarInput = document.getElementById('avatarInput');
    const avatarFileName = document.getElementById('avatarFileName');
    
    if (avatarInput && avatarFileName) {
        avatarInput.addEventListener('change', function(e) {
            if (this.files && this.files.length > 0) {
                avatarFileName.textContent = this.files[0].name;
                avatarFileName.classList.remove('text-gray-400');
                avatarFileName.classList.add('text-white');
            } else {
                avatarFileName.textContent = 'Choose an image file... (Max 2MB)';
                avatarFileName.classList.remove('text-white');
                avatarFileName.classList.add('text-gray-400');
            }
        });
    }
});
</script>
</body>
</html>
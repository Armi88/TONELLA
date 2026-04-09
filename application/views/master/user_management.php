<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png'); ?>" />
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            --info-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            --dark-gradient: linear-gradient(135deg, #1f2937 0%, #374151 100%);
            --super-admin-gradient: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }

        .glass-effect {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border-color: rgba(255, 255, 255, 0.15);
        }

        .btn-primary {
            background: var(--primary-gradient);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.6s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-danger {
            background: var(--danger-gradient);
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(239, 68, 68, 0.4);
        }

        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            justify-content: center;
            align-items: center;
            z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .modal-overlay.active { 
            display: flex;
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content {
            background: rgba(30, 41, 59, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            max-width: 500px;
            width: 90%;
            color: #fff;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.5);
            animation: slideInUp 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            max-height: 90vh;
            overflow-y: auto;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideInUp {
            from { 
                transform: translateY(30px) scale(0.95); 
                opacity: 0; 
            }
            to { 
                transform: translateY(0) scale(1); 
                opacity: 1; 
            }
        }

        .search-box {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .search-box:focus-within {
            border-color: rgba(102, 126, 234, 0.6);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .user-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        }

        .role-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .role-badge.super_admin {
            background: var(--super-admin-gradient);
            color: white;
        }

        .role-badge.admin {
            background: var(--danger-gradient);
            color: white;
        }

        .role-badge.user {
            background: var(--info-gradient);
            color: white;
        }

        .role-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .action-btn {
            transition: all 0.3s ease;
            border-radius: 12px;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }

        .stats-card {
            background: var(--dark-gradient);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.6s;
        }

        .stats-card:hover::before {
            left: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.5);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-gradient);
            border-radius: 10px;
            border: 2px solid rgba(30, 41, 59, 0.5);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }

        .slide-in-left {
            animation: slideInLeft 0.6s ease-out forwards;
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Gaya khusus untuk Total Users Card */
        .total-users-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .total-users-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            z-index: 1;
        }

        .total-users-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            transition: transform 0.6s ease;
        }

        .total-users-card:hover::after {
            transform: rotate(30deg) translateX(10px) translateY(10px);
        }

        .total-users-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.4);
        }

        .total-users-card .content {
            position: relative;
            z-index: 2;
        }

        .total-users-card .icon-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .total-users-card .trend-indicator {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(255, 255, 255, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        .counter {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(to bottom, #ffffff, #e2e8f0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Gaya khusus untuk Super Admin Card */
        .super-admin-card {
            background: linear-gradient(135deg, #7c3aed 0%, #5b21b6 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .super-admin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            z-index: 1;
        }

        .super-admin-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            transition: transform 0.6s ease;
        }

        .super-admin-card:hover::after {
            transform: rotate(30deg) translateX(10px) translateY(10px);
        }

        .super-admin-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(124, 58, 237, 0.4);
        }

        .super-admin-card .content {
            position: relative;
            z-index: 2;
        }

        .super-admin-card .icon-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .super-admin-card .trend-indicator {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Gaya khusus untuk Administrator Card */
        .admin-card {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .admin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            z-index: 1;
        }

        .admin-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            transition: transform 0.6s ease;
        }

        .admin-card:hover::after {
            transform: rotate(30deg) translateX(10px) translateY(10px);
        }

        .admin-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(239, 68, 68, 0.4);
        }

        .admin-card .content {
            position: relative;
            z-index: 2;
        }

        .admin-card .icon-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .admin-card .trend-indicator {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Gaya khusus untuk Regular Users Card */
        .regular-users-card {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .regular-users-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0.05) 100%);
            z-index: 1;
        }

        .regular-users-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            transition: transform 0.6s ease;
        }

        .regular-users-card:hover::after {
            transform: rotate(30deg) translateX(10px) translateY(10px);
        }

        .regular-users-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.4);
        }

        .regular-users-card .content {
            position: relative;
            z-index: 2;
        }

        .regular-users-card .icon-container {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        }

        .regular-users-card .trend-indicator {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* PERBAIKAN DROPDOWN ROLE */
        .role-select {
            background: transparent;
            border: none;
            outline: none;
            color: #e2e8f0 !important;
            width: 100%;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 2rem;
            font-size: 1rem;
        }

        .role-select option {
            background: rgba(30, 41, 59, 0.95);
            color: #e2e8f0;
            padding: 12px;
            border: none;
        }

        .role-select:focus {
            box-shadow: none;
        }

        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #cbd5e1;
            pointer-events: none;
            font-size: 0.875rem;
        }
    </style>
</head>
<body class="text-gray-100 min-h-screen flex">

    <!-- Sidebar -->
    <?php $this->load->view('partials/menu'); ?>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-x-hidden">
        <div class="p-6 flex-grow">

            <!-- Header -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 fade-in">
                <div class="mb-4 lg:mb-0">
                    <h1 class="text-4xl font-bold text-gradient mb-2 floating">User & Admin Management</h1>
                    <p class="text-gray-400 text-lg">Manage system users and permissions with advanced controls</p>
                </div>
                <button onclick="openAddModal()" class="btn-primary px-6 py-3 rounded-xl text-white shadow-2xl transition-all flex items-center space-x-3">
                    <i class="fas fa-user-plus text-lg"></i>
                    <span class="font-semibold">Add New User</span>
                </button>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <!-- Total Users Card - Diperbarui -->
                <div class="total-users-card rounded-2xl p-6 text-white relative overflow-hidden">
                    <div class="content">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-white/90 text-sm font-medium mb-1">Total Users</p>
                                <h3 class="counter"><?= count($users) ?></h3>
                            </div>
                            <div class="icon-container w-14 h-14 rounded-2xl flex items-center justify-center pulse-animation">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-white/80">
                                <i class="fas fa-chart-line mr-2"></i>
                                <span>All system users</span>
                            </div>
                            <div class="trend-indicator px-3 py-1 rounded-full text-xs font-medium text-white">
                                <i class="fas fa-arrow-up mr-1"></i>
                                Active
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Super Admin Card - Baru -->
                <div class="super-admin-card rounded-2xl p-6 text-white relative overflow-hidden">
                    <div class="content">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-white/90 text-sm font-medium mb-1">Super Admins</p>
                                <h3 class="counter">
                                    <?= count(array_filter($users, function($user) { return $user->role === 'super_admin'; })) ?>
                                </h3>
                            </div>
                            <div class="icon-container w-14 h-14 rounded-2xl flex items-center justify-center pulse-animation">
                                <i class="fas fa-crown text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-white/80">
                                <i class="fas fa-user-shield mr-2"></i>
                                <span>Full system access</span>
                            </div>
                            <div class="trend-indicator px-3 py-1 rounded-full text-xs font-medium text-white">
                                <i class="fas fa-shield mr-1"></i>
                                Secure
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Administrator Card - Diperbarui -->
                <div class="admin-card rounded-2xl p-6 text-white relative overflow-hidden">
                    <div class="content">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-white/90 text-sm font-medium mb-1">Administrators</p>
                                <h3 class="counter">
                                    <?= count(array_filter($users, function($user) { return $user->role === 'admin'; })) ?>
                                </h3>
                            </div>
                            <div class="icon-container w-14 h-14 rounded-2xl flex items-center justify-center pulse-animation">
                                <i class="fas fa-shield-alt text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-white/80">
                                <i class="fas fa-user-shield mr-2"></i>
                                <span>Admin privileges</span>
                            </div>
                            <div class="trend-indicator px-3 py-1 rounded-full text-xs font-medium text-white">
                                <i class="fas fa-shield mr-1"></i>
                                Secure
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Regular Users Card - Diperbarui -->
                <div class="regular-users-card rounded-2xl p-6 text-white relative overflow-hidden">
                    <div class="content">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-white/90 text-sm font-medium mb-1">Regular Users</p>
                                <h3 class="counter">
                                    <?= count(array_filter($users, function($user) { return $user->role === 'user'; })) ?>
                                </h3>
                            </div>
                            <div class="icon-container w-14 h-14 rounded-2xl flex items-center justify-center pulse-animation">
                                <i class="fas fa-user text-white text-xl"></i>
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center text-xs text-white/80">
                                <i class="fas fa-user-check mr-2"></i>
                                <span>Standard access</span>
                            </div>
                            <div class="trend-indicator px-3 py-1 rounded-full text-xs font-medium text-white">
                                <i class="fas fa-check mr-1"></i>
                                Active
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Flash Messages -->
            <?php if($this->session->flashdata('success')): ?>
                <div class="mb-6 p-4 rounded-2xl bg-green-900/50 border border-green-500 text-green-200 text-sm flex items-center glass-effect fade-in">
                    <i class="fas fa-check-circle text-green-400 text-lg mr-3"></i>
                    <span class="font-medium"><?= htmlspecialchars($this->session->flashdata('success')) ?></span>
                </div>
            <?php endif; ?>
            <?php if($this->session->flashdata('error')): ?>
                <div class="mb-6 p-4 rounded-2xl bg-red-900/50 border border-red-500 text-red-200 text-sm flex items-center glass-effect fade-in">
                    <i class="fas fa-exclamation-triangle text-red-400 text-lg mr-3"></i>
                    <span class="font-medium"><?= htmlspecialchars($this->session->flashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <!-- Users Table -->
            <div class="glass-effect rounded-2xl shadow-2xl overflow-hidden fade-in">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-700/80">
                            <tr>
                                <th class="px-8 py-6 text-left text-sm font-semibold text-gray-300 uppercase tracking-wider">User Profile</th>
                                <th class="px-8 py-6 text-left text-sm font-semibold text-gray-300 uppercase tracking-wider">Contact Info</th>
                                <th class="px-8 py-6 text-left text-sm font-semibold text-gray-300 uppercase tracking-wider">Role & Status</th>
                                <th class="px-8 py-6 text-left text-sm font-semibold text-gray-300 uppercase tracking-wider">Account Created</th>
                                <th class="px-8 py-6 text-center text-sm font-semibold text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            <?php if(!empty($users)): ?>
                                <?php foreach($users as $user): ?>
                                    <tr class="hover:bg-gray-700/30 transition-all duration-300 slide-in-left">
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="user-avatar w-12 h-12 rounded-2xl flex items-center justify-center font-bold text-white text-lg mr-4">
                                                    <?= strtoupper(substr($user->username, 0, 1)) ?>
                                                </div>
                                                <div>
                                                <div class="text-lg font-semibold text-white">
                                                    <?= htmlspecialchars(!empty($user->name) ? $user->name : $user->username) ?>
                                                </div>
                                                <div class="text-sm text-gray-400">
                                                    <i class="fas fa-at mr-1"></i><?= htmlspecialchars($user->username) ?>
                                                </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="text-sm text-gray-300">
                                                <div class="flex items-center">
                                                    <i class="fas fa-envelope text-blue-400 mr-2 w-4"></i>
                                                    <?= htmlspecialchars($user->email ?? 'No email') ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="space-y-2">
                                                <span class="role-badge <?= $user->role ?> inline-flex items-center">
                                                    <?php if($user->role === 'super_admin'): ?>
                                                        <i class="fas fa-crown mr-2 text-xs"></i>
                                                        Super Admin
                                                    <?php elseif($user->role === 'admin'): ?>
                                                        <i class="fas fa-shield-alt mr-2 text-xs"></i>
                                                        Administrator
                                                    <?php else: ?>
                                                        <i class="fas fa-user mr-2 text-xs"></i>
                                                        User
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="text-sm text-gray-300">
                                                <div class="font-medium"><?= date('d M Y', strtotime($user->created_at)) ?></div>
                                                <div class="text-xs text-gray-400"><?= date('H:i', strtotime($user->created_at)) ?></div>
                                            </div>
                                        </td>
                                        <td class="px-8 py-6 whitespace-nowrap">
                                            <div class="flex justify-center items-center gap-3">
                                                <!-- Edit Button -->
                                                <button onclick="openEditModal(<?= $user->id ?>, '<?= htmlspecialchars($user->username) ?>', '<?= htmlspecialchars($user->email ?? '') ?>', '<?= $user->role ?>')" 
                                                        class="action-btn p-3 bg-blue-500/20 text-blue-400 hover:text-blue-300 hover:bg-blue-500/30 rounded-xl transition-all" 
                                                        title="Edit User">
                                                    <i class="fas fa-edit text-lg"></i>
                                                </button>
                                                <!-- Delete Button -->
                                                <?php if($user->id != $this->session->userdata('user_id')): ?>
                                                    <button onclick="confirmDelete(<?= $user->id ?>, '<?= htmlspecialchars($user->username) ?>')" 
                                                            class="action-btn p-3 bg-red-500/20 text-red-400 hover:text-red-300 hover:bg-red-500/30 rounded-xl transition-all" 
                                                            title="Delete User">
                                                        <i class="fas fa-trash-alt text-lg"></i>
                                                    </button>
                                                <?php else: ?>
                                                    <button class="action-btn p-3 bg-gray-500/20 text-gray-400 rounded-xl cursor-not-allowed" 
                                                            title="Cannot delete your own account">
                                                        <i class="fas fa-lock text-lg"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="px-8 py-12 text-center text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-users text-6xl mb-4 text-gray-600 opacity-50"></i>
                                            <h3 class="text-xl font-semibold mb-2">No Users Found</h3>
                                            <p class="text-gray-500 max-w-md">Get started by adding the first user to your system.</p>
                                            <button onclick="openAddModal()" class="btn-primary mt-4 px-6 py-3 rounded-xl text-white">
                                                <i class="fas fa-user-plus mr-2"></i> Add First User
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Add User -->
    <div id="addModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gradient">Create New User</h2>
                <button onclick="closeAddModal()" class="text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form action="<?= site_url('user_management/add'); ?>" method="POST" class="space-y-6" id="addUserForm">
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">Full Name</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-user text-blue-400 mr-3"></i>
                        <input type="text" name="name" required 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400"
                               placeholder="Enter full name">
                    </div>
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">Username</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-at text-purple-400 mr-3"></i>
                        <input type="text" name="username" id="usernameInput" required 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400"
                               placeholder="Enter username">
                    </div>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">User Role</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center select-wrapper">
                        <i class="fas fa-shield-alt text-yellow-400 mr-3"></i>
                        <select name="role" id="roleSelect" required class="role-select">
                            <option value="user">Regular User</option>
                            <option value="admin">Administrator</option>
                            <option value="super_admin">Super Administrator</option>
                        </select>
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">Email Address</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-envelope text-green-400 mr-3"></i>
                        <input type="email" name="email" required 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400"
                               placeholder="user@example.com">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">Password</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-lock text-red-400 mr-3"></i>
                        <input type="password" name="password" required minlength="6"
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400"
                               placeholder="Minimum 6 characters">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4 pt-4">
                    <button type="submit" id="addUserBtn"
                            class="flex-1 btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all">
                        <i class="fas fa-user-plus mr-2"></i>
                        <span id="addButtonText">Add User</span>
                    </button>
                    <button type="button" onclick="closeAddModal()" 
                            class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit User -->
    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gradient">Edit User</h2>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form action="<?= site_url('user_management/edit'); ?>" method="POST" class="space-y-6">
                <input type="hidden" name="user_id" id="edit_user_id">
                
                <!-- Username -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">Username</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-at text-purple-400 mr-3"></i>
                        <input type="text" name="username" id="edit_username" required 
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">Email Address</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-envelope text-green-400 mr-3"></i>
                        <input type="email" name="email" id="edit_email" required 
                               class="w-full bg-transparent border-none outline-none text-gray-200">
                    </div>
                </div>

                <!-- Role -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">User Role</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center select-wrapper">
                        <i class="fas fa-shield-alt text-yellow-400 mr-3"></i>
                        <select name="role" id="edit_role" required class="role-select">
                            <option value="user">Regular User</option>
                            <option value="admin">Administrator</option>
                            <option value="super_admin">Super Administrator</option>
                        </select>
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold mb-3 text-gray-300">New Password</label>
                    <div class="search-box rounded-xl px-4 py-3 flex items-center">
                        <i class="fas fa-lock text-red-400 mr-3"></i>
                        <input type="password" name="password" id="edit_password" 
                               class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400"
                               placeholder="Leave blank to keep current password">
                    </div>
                    <p class="text-xs text-gray-400 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Only fill if you want to change the password
                    </p>
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4 pt-4">
                    <button type="submit" 
                            class="flex-1 btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all">
                        <i class="fas fa-save mr-2"></i>
                        Update User
                    </button>
                    <button type="button" onclick="closeEditModal()" 
                            class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                        <i class="fas fa-times mr-2"></i>
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Add User
        function openAddModal() {
            document.getElementById('addModal').classList.add('active');
        }
        
        function closeAddModal() {
            document.getElementById('addModal').classList.remove('active');
        }

        // Modal Edit User
        function openEditModal(userId, username, email, role) {
            document.getElementById('edit_user_id').value = userId;
            document.getElementById('edit_username').value = username;
            document.getElementById('edit_email').value = email;
            document.getElementById('edit_role').value = role;
            document.getElementById('edit_password').value = '';
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        // Delete Confirmation dengan Sweet Alert style
        function confirmDelete(userId, username) {
            const modal = document.createElement('div');
            modal.className = 'modal-overlay active';
            modal.innerHTML = `
                <div class="modal-content">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-red-500/20 flex items-center justify-center">
                            <i class="fas fa-exclamation-triangle text-red-400 text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold mb-2">Confirm Deletion</h3>
                        <p class="text-gray-300 mb-6">Are you sure you want to delete user <strong>"${username}"</strong>? This action cannot be undone.</p>
                        <div class="flex space-x-4">
                            <button onclick="proceedDelete(${userId})" class="flex-1 btn-danger px-6 py-3 rounded-xl text-white font-semibold">
                                <i class="fas fa-trash mr-2"></i> Delete User
                            </button>
                            <button onclick="closeDeleteModal()" class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl font-semibold">
                                <i class="fas fa-times mr-2"></i> Cancel
                            </button>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function proceedDelete(userId) {
            window.location.href = '<?= site_url('user_management/delete/') ?>' + userId;
        }

        function closeDeleteModal() {
            const modal = document.querySelector('.modal-overlay:last-child');
            if (modal) modal.remove();
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addModal');
            const editModal = document.getElementById('editModal');
            
            if (event.target == addModal) {
                closeAddModal();
            }
            if (event.target == editModal) {
                closeEditModal();
            }
            if (event.target.classList.contains('modal-overlay') && !event.target.id) {
                closeDeleteModal();
            }
        }

        // Add animation to table rows
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.1}s`;
            });
        });

        // ========================================
        // AUTO-SUFFIX USERNAME BERDASARKAN ROLE
        // ========================================
        document.addEventListener('DOMContentLoaded', function() {
            const usernameInput = document.getElementById('usernameInput');
            const roleSelect = document.getElementById('roleSelect');
            
            if (!usernameInput || !roleSelect) return;

            // Fungsi untuk mendapatkan base username (tanpa suffix)
            function getBaseUsername(username) {
                // Hapus suffix .cgk atau .IT jika ada
                return username.replace(/\.(cgk|IT)$/i, '');
            }

            // Fungsi untuk menambahkan suffix berdasarkan role
            function applySuffix(baseUsername, role) {
                if (!baseUsername) return '';
                
                switch(role) {
                    case 'admin':
                        return baseUsername + '.cgk';
                    case 'super_admin':
                        return baseUsername + '.IT';
                    case 'user':
                    default:
                        return baseUsername; // Tidak ada suffix untuk user biasa
                }
            }

            // Event listener saat role berubah
            roleSelect.addEventListener('change', function() {
                const currentUsername = usernameInput.value.trim();
                if (!currentUsername) return; // Jika username kosong, tidak perlu update
                
                const baseUsername = getBaseUsername(currentUsername);
                const newUsername = applySuffix(baseUsername, this.value);
                
                // Update username dengan animasi smooth
                usernameInput.style.transition = 'all 0.3s ease';
                usernameInput.style.backgroundColor = 'rgba(59, 130, 246, 0.1)';
                
                setTimeout(() => {
                    usernameInput.value = newUsername;
                    setTimeout(() => {
                        usernameInput.style.backgroundColor = '';
                    }, 300);
                }, 100);
            });

            // Event listener saat username berubah (untuk validasi)
            usernameInput.addEventListener('blur', function() {
                const currentUsername = this.value.trim();
                if (!currentUsername) return;
                
                const selectedRole = roleSelect.value;
                const baseUsername = getBaseUsername(currentUsername);
                const correctUsername = applySuffix(baseUsername, selectedRole);
                
                // Auto-correct jika user salah ketik suffix
                if (currentUsername !== correctUsername) {
                    this.value = correctUsername;
                    
                    // Tampilkan notifikasi kecil
                    const notification = document.createElement('div');
                    notification.className = 'fixed top-4 right-4 bg-blue-500 text-white px-6 py-3 rounded-lg shadow-lg z-50';
                    notification.innerHTML = '<i class="fas fa-check-circle mr-2"></i>Username auto-corrected based on role';
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.style.transition = 'opacity 0.5s';
                        notification.style.opacity = '0';
                        setTimeout(() => notification.remove(), 500);
                    }, 2000);
                }
            });

            // Validasi sebelum submit form
            const addUserForm = document.getElementById('addUserForm');
            if (addUserForm) {
                addUserForm.addEventListener('submit', function(e) {
                    const username = usernameInput.value.trim();
                    const role = roleSelect.value;
                    const baseUsername = getBaseUsername(username);
                    const correctUsername = applySuffix(baseUsername, role);
                    
                    // Pastikan username sesuai dengan role sebelum submit
                    if (username !== correctUsername) {
                        e.preventDefault();
                        usernameInput.value = correctUsername;
                        
                        // Tampilkan peringatan
                        alert(`Username has been corrected to "${correctUsername}" based on selected role.`);
                        
                        // Submit form setelah correction
                        setTimeout(() => {
                            this.submit();
                        }, 500);
                    }
                });
            }

            // Tambahkan helper text di bawah username input
            const usernameDiv = usernameInput.closest('div').parentElement;
            const helperText = document.createElement('p');
            helperText.id = 'username-helper';
            helperText.className = 'text-xs text-gray-400 mt-2 ml-1';
            helperText.innerHTML = '<i class="fas fa-info-circle mr-1"></i>Suffix will be added automatically based on role';
            usernameDiv.appendChild(helperText);

            // Update helper text saat role berubah
            roleSelect.addEventListener('change', function() {
                const helperText = document.getElementById('username-helper');
                if (!helperText) return;
                
                let suffixText = '';
                switch(this.value) {
                    case 'admin':
                        suffixText = '<i class="fas fa-info-circle mr-1"></i>Suffix <strong>.cgk</strong> will be added for Admin';
                        helperText.className = 'text-xs text-blue-400 mt-2 ml-1';
                        break;
                    case 'super_admin':
                        suffixText = '<i class="fas fa-info-circle mr-1"></i>Suffix <strong>.IT</strong> will be added for Super Admin';
                        helperText.className = 'text-xs text-purple-400 mt-2 ml-1';
                        break;
                    case 'user':
                        suffixText = '<i class="fas fa-info-circle mr-1"></i>No suffix for Regular User';
                        helperText.className = 'text-xs text-gray-400 mt-2 ml-1';
                        break;
                }
                helperText.innerHTML = suffixText;
            });
        });
    </script>

</body>
</html>
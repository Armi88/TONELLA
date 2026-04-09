<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Printer Management</title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    <link rel="icon" type="image/png" sizes="32x32" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --warning-gradient: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            --danger-gradient: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            --info-gradient: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            --dark-gradient: linear-gradient(135deg, #475569 0%, #334155 100%);
            --printer-gradient: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .glass-effect {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            border-radius: 16px;
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .btn-primary {
            background: var(--primary-gradient);
            transition: all 0.3s ease;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-success {
            background: var(--success-gradient);
            transition: all 0.3s ease;
            border: none;
            color: white;
        }

        .btn-warning {
            background: var(--warning-gradient);
            transition: all 0.3s ease;
            border: none;
            color: white;
        }

        .btn-danger {
            background: var(--danger-gradient);
            transition: all 0.3s ease;
            border: none;
            color: white;
        }

        .btn-info {
            background: var(--info-gradient);
            transition: all 0.3s ease;
            border: none;
            color: white;
        }

        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4);
        }

        .btn-dark {
            background: var(--dark-gradient);
            transition: all 0.3s ease;
            border: none;
            color: white;
        }

        /* Enhanced Modal Styling */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            display: none;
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

        .modal-landscape {
            max-width: 800px !important;
            width: 95% !important;
            height: auto;
            max-height: 85vh;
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

        /* Enhanced Form Elements */
        .form-input-enhanced {
            background: rgba(15, 23, 42, 0.9) !important;
            border: 2px solid rgba(59, 130, 246, 0.4) !important;
            color: #f8fafc !important;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
            border-radius: 12px;
            padding: 12px 16px;
            width: 100%;
        }

        .form-input-enhanced:focus {
            background: rgba(15, 23, 42, 0.95) !important;
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
            color: #ffffff !important;
            outline: none;
        }

        .form-label-enhanced {
            color: #e2e8f0 !important;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            display: block;
        }

        .search-box {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            border-radius: 12px;
            padding: 12px 16px;
        }

        .search-box:focus-within {
            border-color: rgba(102, 126, 234, 0.6);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        /* Ikon printer berwarna biru, location merah */
        .icon-printer {
            color: #3b82f6 !important;
        }

        .icon-location {
            color: #ef4444 !important;
        }

        .floating-action-btn {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--printer-gradient);
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 10px 25px rgba(139, 92, 246, 0.4);
            cursor: pointer;
            z-index: 100;
            transition: all 0.3s ease;
        }

        .floating-action-btn:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.5);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in {
            animation: fadeIn 0.5s ease forwards;
        }

        .stagger-item {
            opacity: 0;
        }

        .stagger-item:nth-child(1) { animation-delay: 0.1s; }
        .stagger-item:nth-child(2) { animation-delay: 0.2s; }
        .stagger-item:nth-child(3) { animation-delay: 0.3s; }
        .stagger-item:nth-child(4) { animation-delay: 0.4s; }
        .stagger-item:nth-child(5) { animation-delay: 0.5s; }
        .stagger-item:nth-child(6) { animation-delay: 0.6s; }

        .printer-card {
            position: relative;
            overflow: hidden;
        }

        /* ENHANCED TABLE WITH HORIZONTAL SCROLL */
        .enhanced-table-container {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            background: rgba(30, 41, 59, 0.7);
            position: relative;
            margin-bottom: 1rem;
        }

        .enhanced-table-wrapper {
            overflow-x: auto;
            overflow-y: hidden;
            border-radius: 16px;
            position: relative;
        }

        .enhanced-table-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        .enhanced-table-wrapper::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.5);
            border-radius: 4px;
        }

        .enhanced-table-wrapper::-webkit-scrollbar-thumb {
            background: rgba(102, 126, 234, 0.5);
            border-radius: 4px;
        }

        .enhanced-table-wrapper::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.7);
        }

        .enhanced-table {
            min-width: 1000px;
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .enhanced-table thead {
            background: rgba(30, 41, 59, 0.9);
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .enhanced-table th {
            padding: 1rem 1.5rem;
            font-weight: 600;
            color: #e2e8f0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            white-space: nowrap;
            position: relative;
        }

        .enhanced-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .enhanced-table tbody tr {
            transition: all 0.3s ease;
        }

        .enhanced-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(5px);
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .ip-address {
            background: rgba(59, 130, 246, 0.2);
            border: 1px solid rgba(59, 130, 246, 0.3);
            color: #3b82f6;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            padding: 6px 10px;
            border-radius: 8px;
            font-size: 0.75rem;
        }

        .price-tag {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
        }

        .text-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Enhanced Stats Cards */
        .stats-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 1.5rem;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .floating-action-btn {
                bottom: 1rem;
                right: 1rem;
                width: 50px;
                height: 50px;
                font-size: 1.2rem;
            }
            
            .modal-content {
                padding: 1.5rem;
                margin: 1rem;
            }
            
            .enhanced-table-container {
                overflow-x: auto;
            }
            
            .modal-landscape {
                max-width: 95% !important;
                width: 95% !important;
                height: auto;
                max-height: 90vh;
            }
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
            background: rgba(102, 126, 234, 0.5);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(102, 126, 234, 0.7);
        }

        /* Action buttons enhancement */
        .action-btn {
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.8rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Printer type badges */
        .type-badge {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .type-laser {
            background: rgba(59, 130, 246, 0.2);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .type-inkjet {
            background: rgba(168, 85, 247, 0.2);
            color: #a855f7;
            border: 1px solid rgba(168, 85, 247, 0.3);
        }

        .type-multifunction {
            background: rgba(14, 165, 233, 0.2);
            color: #0ea5e9;
            border: 1px solid rgba(14, 165, 233, 0.3);
        }

        .type-industrial {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        /* Loading animation */
        .loading-spinner {
            border: 3px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            border-top: 3px solid #3b82f6;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Enhanced empty state */
        .empty-state {
            padding: 3rem 2rem;
            text-align: center;
            background: rgba(30, 41, 59, 0.5);
            border-radius: 16px;
            border: 2px dashed rgba(255, 255, 255, 0.1);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
            color: #64748b;
        }

        /* Grid layout for cards view */
        .grid-view {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .printer-grid-card {
            background: rgba(30, 41, 59, 0.7);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .printer-grid-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* View toggle buttons */
        .view-toggle {
            display: flex;
            gap: 0.5rem;
            background: rgba(30, 41, 59, 0.7);
            padding: 0.5rem;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .view-toggle button {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .view-toggle button.active {
            background: var(--printer-gradient);
            color: white;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.3);
        }

        /* Enhanced header */
        .page-header {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 1.5rem 0;
            margin-bottom: 2rem;
        }

        /* Additional CSS for form groups */
        .form-group-enhanced {
            margin-bottom: 1.5rem;
        }

        .form-help-text {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 0.5rem;
            font-style: italic;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .animate-shake {
            animation: shake 0.5s ease-in-out;
        }

        .validation-error {
            animation: fadeIn 0.5s ease;
        }

        /* IMPROVED DETAIL MODAL STYLES */
        .detail-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .detail-icon {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: var(--printer-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);
        }

        .detail-title {
            flex: 1;
        }

        .detail-title h2 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .detail-subtitle {
            color: #94a3b8;
            font-size: 1rem;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-card {
            background: rgba(30, 41, 59, 0.7);
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .detail-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .detail-card h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1.2rem;
            color: #e2e8f0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .detail-card h3 i {
            color: #3b82f6;
        }

        .detail-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .info-label i {
            width: 20px;
            text-align: center;
            color: #3b82f6;
        }

        .info-value {
            font-weight: 600;
            color: #f1f5f9;
            text-align: right;
        }

        .specs-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .spec-item {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .spec-label {
            font-size: 0.8rem;
            color: #94a3b8;
        }

        .spec-value {
            font-weight: 600;
            color: #f1f5f9;
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.2);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .status-maintenance {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .detail-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Enhanced description box */
        .description-box {
            background: rgba(15, 23, 42, 0.7);
            border-radius: 12px;
            padding: 1.5rem;
            border-left: 4px solid #3b82f6;
        }

        .description-box p {
            line-height: 1.6;
            color: #e2e8f0;
        }

        /* Animation for detail cards */
        @keyframes cardSlideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .detail-card {
            animation: cardSlideIn 0.5s ease forwards;
        }

        .detail-card:nth-child(1) { animation-delay: 0.1s; }
        .detail-card:nth-child(2) { animation-delay: 0.2s; }
        .detail-card:nth-child(3) { animation-delay: 0.3s; }

        /* Enhanced Pagination Styles */
        .pagination-container {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 1rem 1.5rem;
        }

        .page-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .page-btn:hover:not(.disabled) {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }

        .page-btn.active {
            background: var(--primary-gradient);
            color: white;
            border-color: rgba(59, 130, 246, 0.5);
        }

        .page-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .page-info {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        .quick-jump input {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(59, 130, 246, 0.3);
            color: white;
        }

        .quick-jump input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
            outline: none;
        }

        /* Enhanced Select Dropdown */
        select.form-input-enhanced,
        select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%233b82f6'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 1.5em 1.5em;
            padding-right: 2.5rem;
        }

        select option {
            background: #1e293b;
            color: #f1f5f9;
            padding: 0.5rem;
        }

        select option:hover {
            background: #334155;
        }

        /* Price badge for rental information */
        .price-badge {
            background: rgba(34, 197, 94, 0.2);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #22c55e;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
        }
    </style>
</head>
<body class="text-gray-100 min-h-screen flex">

<!-- Sidebar -->
<?php $this->load->view('partials/menu'); ?>

<!-- Main Content -->
<div class="flex-1 flex flex-col overflow-hidden">
    <!-- Enhanced Header -->
    <div class="page-header">
        <div class="px-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="mb-4 md:mb-0">
                    <h1 class="text-3xl font-bold text-gradient flex items-center gap-3">
                        <i class="fas fa-print text-blue-400"></i>
                        Printer Management
                    </h1>
                    <p class="text-gray-400 mt-2">Manage your printer fleet, configurations, and monitoring</p>
                </div>
                
                <!-- View Toggle and Search -->
                <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto items-start sm:items-center">
                    <!-- View Toggle -->
                    <div class="view-toggle">
                        <button id="tableViewBtn" class="active">
                            <i class="fas fa-table"></i>
                        </button>
                        <button id="cardViewBtn">
                            <i class="fas fa-grip-vertical"></i>
                        </button>
                    </div>
                    
                    <!-- Search -->
                    <div class="search-box rounded-lg px-4 py-2 flex items-center">
                        <i class="fas fa-search text-gray-400 mr-2"></i>
                        <input type="text" id="searchInput" placeholder="Search printers..." class="bg-transparent border-none outline-none w-full text-gray-200 placeholder-gray-400">
                    </div>
                    
                    <!-- Stats Badge -->
                    <div class="glass-card rounded-lg px-4 py-2 flex items-center">
                        <i class="fas fa-print text-blue-400 mr-2"></i>
                        <span class="text-sm font-semibold"><?= $total_records ?> Printers</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 flex-grow overflow-auto">
        <!-- Enhanced Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Total Printers</p>
                        <p class="text-2xl font-bold text-white mt-1"><?= $total_records ?></p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-print text-blue-400 text-xl"></i>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-gray-700">
                    <p class="text-xs text-gray-400">Active devices in your network</p>
                </div>
            </div>
            
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Network Printers</p>
                        <p class="text-2xl font-bold text-white mt-1">
                            <?php
                            $networkCount = 0;
                            if(!empty($printers)) {
                                foreach($printers as $p) {
                                    if(!empty($p->ip_address)) {
                                        $networkCount++;
                                    }
                                }
                            }
                            echo $networkCount;
                            ?>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-wifi text-blue-400 text-xl"></i>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-gray-700">
                    <p class="text-xs text-gray-400">Connected to network</p>
                </div>
            </div>
            
            <div class="stats-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-400 uppercase tracking-wider">Locations</p>
                        <p class="text-2xl font-bold text-white mt-1">
                            <?php
                            $locations = [];
                            if(!empty($printers)) {
                                foreach($printers as $p) {
                                    if(!empty($p->location) && !in_array($p->location, $locations)) {
                                        $locations[] = $p->location;
                                    }
                                }
                            }
                            echo count($locations);
                            ?>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-full bg-red-500/20 flex items-center justify-center">
                        <i class="fas fa-map-marker-alt text-red-400 text-xl"></i>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-t border-gray-700">
                    <p class="text-xs text-gray-400">Different locations</p>
                </div>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if($this->session->flashdata('success')): ?>
            <div class="mb-6 p-4 rounded-xl bg-green-900/50 border border-green-700 text-green-200 flex items-center fade-in">
                <i class="fas fa-check-circle mr-3 text-green-400 text-xl"></i>
                <div>
                    <p class="font-semibold">Success!</p>
                    <p class="text-sm"><?= htmlspecialchars($this->session->flashdata('success'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('error')): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-900/50 border border-red-700 text-red-200 flex items-center fade-in">
                <i class="fas fa-exclamation-circle mr-3 text-red-400 text-xl"></i>
                <div>
                    <p class="font-semibold">Error!</p>
                    <p class="text-sm"><?= htmlspecialchars($this->session->flashdata('error'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        <?php endif; ?>
        <?php if($this->session->flashdata('warning')): ?>
            <div class="mb-6 p-4 rounded-xl bg-yellow-900/50 border border-yellow-700 text-yellow-200 flex items-center fade-in">
                <i class="fas fa-exclamation-triangle mr-3 text-yellow-400 text-xl"></i>
                <div>
                    <p class="font-semibold">Warning!</p>
                    <p class="text-sm"><?= htmlspecialchars($this->session->flashdata('warning'), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        <?php endif; ?>

        <!-- Table View -->
        <div id="tableView" class="view-section">
            <!-- Enhanced Table with Horizontal Scroll -->
            <div class="enhanced-table-container">
                <div class="enhanced-table-wrapper">
                    <table class="enhanced-table">
                        <thead>
                            <tr>
                                <th class="text-center">No.</th>
                                <th>Printer ID</th>
                                <th>Type</th>
                                <th>Location</th>
                                <th>Serial Number</th>
                                <th>IP Address</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="printerTableBody">
                            <?php if(!empty($printers) && is_array($printers)): ?>
                                <?php $i = (($current_page - 1) * 50) + 1; foreach($printers as $p): ?>
                                <tr class="stagger-item fade-in">
                                    <td class="text-center">
                                        <div class="w-8 h-8 rounded-full bg-blue-500/20 flex items-center justify-center mx-auto">
                                            <span class="text-blue-300 text-sm font-medium"><?= $i++ ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mr-4">
                                                <i class="fas fa-print text-white text-sm"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-white"><?= htmlspecialchars($p->printer_id ?? 'N/A', ENT_QUOTES) ?></h4>
                                                <div class="flex items-center mt-1">
                                                    <span class="type-badge type-laser"><?= htmlspecialchars($p->type ?? 'N/A', ENT_QUOTES) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="type-badge type-laser"><?= htmlspecialchars($p->type ?? 'N/A', ENT_QUOTES) ?></span>
                                    </td>
                                    <td>
                                        <div class="flex items-center">
                                            <i class="fas fa-map-marker-alt text-red-400 mr-2 text-sm"></i>
                                            <span class="text-sm font-medium"><?= htmlspecialchars($p->location ?? 'N/A', ENT_QUOTES) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="bg-gray-700/50 px-3 py-2 rounded-lg">
                                            <code class="text-sm font-mono text-gray-300 font-semibold"><?= htmlspecialchars($p->serial_number ?? 'N/A', ENT_QUOTES) ?></code>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if(!empty($p->ip_address)): ?>
                                        <div class="ip-address inline-flex items-center">
                                            <i class="fas fa-network-wired mr-2 text-xs"></i>
                                            <?= htmlspecialchars($p->ip_address, ENT_QUOTES) ?>
                                        </div>
                                        <?php else: ?>
                                        <span class="text-gray-500 italic text-sm">No IP</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="flex justify-center space-x-2">
                                            <button onclick="openDetailModal('<?= $p->id ?>')" 
                                                    class="action-btn btn-info">
                                                <i class="fas fa-eye"></i>
                                                <span>View</span>
                                            </button>
                                            
                                            <button onclick="openEditModal(
                                                '<?= $p->id ?>',
                                                '<?= htmlspecialchars($p->printer_id ?? '', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($p->type ?? '', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($p->location ?? '', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($p->serial_number ?? '', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($p->ip_address ?? '', ENT_QUOTES) ?>',
                                                '<?= htmlspecialchars($p->deskripsi ?? '', ENT_QUOTES) ?>'
                                            )" 
                                                    class="action-btn btn-warning">
                                                <i class="fas fa-edit"></i>
                                                <span>Edit</span>
                                            </button>
                                            
                                            <button onclick="confirmDelete('<?= $p->id ?>','<?= htmlspecialchars($p->printer_id ?? '', ENT_QUOTES) ?>')" 
                                                    class="action-btn btn-danger">
                                                <i class="fas fa-trash"></i>
                                                <span>Delete</span>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-print"></i>
                                        <h3 class="text-xl font-semibold text-gray-300 mb-2">No Printers Found</h3>
                                        <p class="text-gray-400 mb-6">Get started by adding your first printer to the system</p>
                                        <button onclick="openAddModal()" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold">
                                            <i class="fas fa-plus mr-2"></i> Add First Printer
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Enhanced Pagination -->
            <div class="pagination-container mt-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <!-- Page Info -->
                    <div class="page-info">
                        Showing 
                        <span class="font-semibold text-white">
                            <?= (($current_page - 1) * 50) + 1 ?> - 
                            <?= min($current_page * 50, $total_records) ?>
                        </span> 
                        of 
                        <span class="font-semibold text-white"><?= $total_records ?></span> 
                        printers
                    </div>
                    
                    <!-- Pagination Controls -->
                    <div class="flex items-center space-x-2">
                        <!-- Previous Button -->
                        <a href="<?= $current_page > 1 ? base_url('master/printer/' . ($current_page - 1)) : '#' ?>" 
                           class="page-btn <?= $current_page > 1 ? 'bg-gray-700 hover:bg-blue-600 text-white' : 'bg-gray-800 text-gray-500 cursor-not-allowed disabled' ?>">
                            <i class="fas fa-chevron-left mr-2"></i>
                            Previous
                        </a>
                        
                        <!-- Page Numbers -->
                        <div class="flex space-x-1">
                            <?php
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $current_page + 2);
                            
                            for ($i = $start_page; $i <= $end_page; $i++):
                            ?>
                                <a href="<?= base_url('master/printer/' . $i) ?>" 
                                   class="page-btn <?= $i == $current_page ? 'bg-blue-500 text-white active' : 'bg-gray-700 hover:bg-blue-600 text-white' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- Next Button -->
                        <a href="<?= $current_page < $total_pages ? base_url('master/printer/' . ($current_page + 1)) : '#' ?>" 
                           class="page-btn <?= $current_page < $total_pages ? 'bg-gray-700 hover:bg-blue-600 text-white' : 'bg-gray-800 text-gray-500 cursor-not-allowed disabled' ?>">
                            Next
                            <i class="fas fa-chevron-right ml-2"></i>
                        </a>
                    </div>
                    
                    <!-- Page Size Info -->
                    <div class="page-info">
                        <span class="font-semibold text-white">50</span> per page
                    </div>
                </div>
                
                <!-- Quick Jump -->
                <div class="flex justify-center mt-4">
                    <div class="flex items-center space-x-2 text-sm quick-jump">
                        <span class="text-gray-400">Go to page:</span>
                        <input type="number" id="pageJumpInput" 
                               min="1" max="<?= $total_pages ?>" 
                               class="w-16 px-2 py-1 bg-gray-700 border border-gray-600 rounded text-white text-center">
                        <button onclick="jumpToPage()" 
                                class="px-3 py-1 bg-blue-500 hover:bg-blue-600 rounded transition-colors">
                            Go
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card View -->
        <div id="cardView" class="view-section hidden">
            <div class="grid-view" id="printerGridView">
                <?php if(!empty($printers) && is_array($printers)): ?>
                    <?php foreach($printers as $p): ?>
                    <div class="printer-grid-card stagger-item fade-in">
                        <div class="flex justify-between items-start mb-4">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center mr-3">
                                    <i class="fas fa-print text-white text-sm"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-white"><?= htmlspecialchars($p->printer_id ?? 'N/A', ENT_QUOTES) ?></h3>
                                    <span class="type-badge type-laser text-xs"><?= htmlspecialchars($p->type ?? 'N/A', ENT_QUOTES) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center text-sm">
                                <i class="fas fa-map-marker-alt text-red-400 mr-2 w-4"></i>
                                <span class="text-gray-300"><?= htmlspecialchars($p->location ?? 'N/A', ENT_QUOTES) ?></span>
                            </div>
                            
                            <div class="flex items-center text-sm">
                                <i class="fas fa-barcode text-gray-400 mr-2 w-4"></i>
                                <code class="text-gray-300 font-mono text-xs"><?= htmlspecialchars($p->serial_number ?? 'N/A', ENT_QUOTES) ?></code>
                            </div>
                            
                            <?php if(!empty($p->ip_address)): ?>
                            <div class="flex items-center text-sm">
                                <i class="fas fa-network-wired text-gray-400 mr-2 w-4"></i>
                                <span class="ip-address text-xs"><?= htmlspecialchars($p->ip_address, ENT_QUOTES) ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-4">
                            <p class="text-sm text-gray-400 line-clamp-2">
                                <?php if(!empty($p->deskripsi)): ?>
                                    <?= htmlspecialchars($p->deskripsi, ENT_QUOTES) ?>
                                <?php else: ?>
                                    <span class="text-gray-500 italic">No description available</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        
                        <div class="flex justify-between pt-4 border-t border-gray-700">
                            <button onclick="openDetailModal('<?= $p->id ?>')" 
                                    class="action-btn btn-info text-xs">
                                <i class="fas fa-eye"></i>
                                <span>Details</span>
                            </button>
                            
                            <button onclick="openEditModal(
                                '<?= $p->id ?>',
                                '<?= htmlspecialchars($p->printer_id ?? '', ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($p->type ?? '', ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($p->location ?? '', ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($p->serial_number ?? '', ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($p->ip_address ?? '', ENT_QUOTES) ?>',
                                '<?= htmlspecialchars($p->deskripsi ?? '', ENT_QUOTES) ?>'
                            )" 
                                    class="action-btn btn-warning text-xs">
                                <i class="fas fa-edit"></i>
                                <span>Edit</span>
                            </button>
                            
                            <button onclick="confirmDelete('<?= $p->id ?>','<?= htmlspecialchars($p->printer_id ?? '', ENT_QUOTES) ?>')" 
                                    class="action-btn btn-danger text-xs">
                                <i class="fas fa-trash"></i>
                                <span>Delete</span>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="col-span-full">
                    <div class="empty-state">
                        <i class="fas fa-print"></i>
                        <h3 class="text-xl font-semibold text-gray-300 mb-2">No Printers Found</h3>
                        <p class="text-gray-400 mb-6">Get started by adding your first printer to the system</p>
                        <button onclick="openAddModal()" class="btn-primary px-6 py-3 rounded-xl text-white font-semibold">
                            <i class="fas fa-plus mr-2"></i> Add First Printer
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Enhanced Pagination for Card View -->
            <div class="pagination-container mt-8">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                    <!-- Page Info -->
                    <div class="page-info">
                        Showing 
                        <span class="font-semibold text-white">
                            <?= (($current_page - 1) * 50) + 1 ?> - 
                            <?= min($current_page * 50, $total_records) ?>
                        </span> 
                        of 
                        <span class="font-semibold text-white"><?= $total_records ?></span> 
                        printers
                    </div>
                    
                    <!-- Pagination Controls -->
                    <div class="flex items-center space-x-2">
                        <!-- Previous Button -->
                        <a href="<?= $current_page > 1 ? base_url('master/printer/' . ($current_page - 1)) : '#' ?>" 
                           class="page-btn <?= $current_page > 1 ? 'bg-gray-700 hover:bg-blue-600 text-white' : 'bg-gray-800 text-gray-500 cursor-not-allowed disabled' ?>">
                            <i class="fas fa-chevron-left mr-2"></i>
                            Previous
                        </a>
                        
                        <!-- Page Numbers -->
                        <div class="flex space-x-1">
                            <?php
                            $start_page = max(1, $current_page - 2);
                            $end_page = min($total_pages, $current_page + 2);
                            
                            for ($i = $start_page; $i <= $end_page; $i++):
                            ?>
                                <a href="<?= base_url('master/printer/' . $i) ?>" 
                                   class="page-btn <?= $i == $current_page ? 'bg-blue-500 text-white active' : 'bg-gray-700 hover:bg-blue-600 text-white' ?>">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                        
                        <!-- Next Button -->
                        <a href="<?= $current_page < $total_pages ? base_url('master/printer/' . ($current_page + 1)) : '#' ?>" 
                           class="page-btn <?= $current_page < $total_pages ? 'bg-gray-700 hover:bg-blue-600 text-white' : 'bg-gray-800 text-gray-500 cursor-not-allowed disabled' ?>">
                            Next
                            <i class="fas fa-chevron-right ml-2"></i>
                        </a>
                    </div>
                    
                    <!-- Page Size Info -->
                    <div class="page-info">
                        <span class="font-semibold text-white">50</span> per page
                    </div>
                </div>
                
                <!-- Quick Jump -->
                <div class="flex justify-center mt-4">
                    <div class="flex items-center space-x-2 text-sm quick-jump">
                        <span class="text-gray-400">Go to page:</span>
                        <input type="number" id="pageJumpInputCard" 
                               min="1" max="<?= $total_pages ?>" 
                               class="w-16 px-2 py-1 bg-gray-700 border border-gray-600 rounded text-white text-center">
                        <button onclick="jumpToPageCard()" 
                                class="px-3 py-1 bg-blue-500 hover:bg-blue-600 rounded transition-colors">
                            Go
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Floating Action Button -->
<div class="floating-action-btn" onclick="openAddModal()">
    <i class="fas fa-plus"></i>
</div>

<!-- Modals -->
<!-- Add Printer Modal -->
<div id="addModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient flex items-center gap-2">
                <i class="fas fa-plus-circle text-blue-400"></i>
                Add New Printer
            </h2>
            <button onclick="closeAddModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <form action="<?= site_url('master/add_printer') ?>" method="post" class="space-y-6">
            <!-- Printer ID -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer ID *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-id-card text-blue-400 mr-3"></i>
                    <input type="text" name="printer_id" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter Printer ID" required>
                </div>
            </div>
            
            <!-- Printer Type dengan Dropdown -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer Type *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-print text-blue-400 mr-3"></i>
                    <select name="type" id="add_printer_type" 
                            class="w-full bg-transparent border-none outline-none text-gray-200" 
                            required>
                        <option value="">Select Printer Type</option>
                        <?php 
                        $rental_printer_types = $this->Rental_model->get_active_printer_types();
                        if(!empty($rental_printer_types)): 
                        ?>
                            <?php foreach($rental_printer_types as $type): ?>
                                <option value="<?= htmlspecialchars($type->printer_type, ENT_QUOTES) ?>">
                                    <?= htmlspecialchars($type->printer_type, ENT_QUOTES) ?> 
                                    (Rp <?= number_format($type->price, 0, ',', '.') ?> × <?= $type->qty ?> units)
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">No active printer types available</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            
            <!-- Location -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Location *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-map-marker-alt text-red-400 mr-3"></i>
                    <input type="text" name="location" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter Location" required>
                </div>
            </div>
            
            <!-- Serial Number -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Serial Number *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-barcode text-yellow-400 mr-3"></i>
                    <input type="text" name="serial_number" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter Serial Number" required>
                </div>
            </div>
            
            <!-- IP Address -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">IP Address</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-network-wired text-blue-400 mr-3"></i>
                    <input type="text" name="ip_address" 
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter IP Address">
                </div>
                <p class="form-help-text">Optional - Enter IP address for network printers</p>
            </div>
            
            <!-- Description (Auto-filled from Printer Type) -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Description *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-align-left text-cyan-400 mr-3"></i>
                    <input type="text" 
                        name="deskripsi" 
                        id="add_printer_description"
                        class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                        placeholder="Select Printer Type first to auto-fill description"
                        readonly
                        required>
                </div>
                <p class="form-help-text">
                    <i class="fas fa-info-circle mr-1"></i>
                    Auto-filled based on selected Printer Type. You can edit after selecting type.
                </p>
                <!-- Toggle untuk manual edit (optional) -->
                <div class="mt-2">
                    <label class="flex items-center gap-2 text-sm text-gray-400 cursor-pointer">
                        <input type="checkbox" id="enable_manual_description" class="w-4 h-4">
                        <span>Enable manual edit</span>
                    </label>
                </div>
            </div>

            <!-- Printer Price - HIDDEN (set default 0) -->
            <input type="hidden" name="harga_printer" value="0">
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" onclick="closeAddModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-primary px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-save mr-2"></i> Add Printer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Printer Modal - PERBAIKAN FORM ACTION -->
<div id="editModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient flex items-center gap-2">
                <i class="fas fa-edit text-blue-400"></i>
                Edit Printer
            </h2>
            <button onclick="closeEditModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        
        <!-- ✅ PERBAIKAN: Form action sekarang dinamis dengan ID -->
        <form id="editPrinterForm" method="post" class="space-y-6">
            <!-- Hidden ID Field -->
            <input type="hidden" name="id" id="edit_printer_id">
            
            <!-- Printer ID -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer ID *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-id-card text-blue-400 mr-3"></i>
                    <input type="text" 
                           name="printer_id" 
                           id="edit_printer_id_value"
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter Printer ID" 
                           required>
                </div>
            </div>
            
            <!-- Printer Type dengan Dropdown -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Printer Type *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-print text-blue-400 mr-3"></i>
                    <select name="type" 
                            id="edit_printer_type" 
                            class="w-full bg-transparent border-none outline-none text-gray-200" 
                            required>
                        <option value="">Select Printer Type</option>
                        <?php 
                        $rental_printer_types = $this->Rental_model->get_active_printer_types();
                        if(!empty($rental_printer_types)): 
                        ?>
                            <?php foreach($rental_printer_types as $type): ?>
                                <option value="<?= htmlspecialchars($type->printer_type, ENT_QUOTES) ?>">
                                    <?= htmlspecialchars($type->printer_type, ENT_QUOTES) ?> 
                                    (Rp <?= number_format($type->price, 0, ',', '.') ?> × <?= $type->qty ?> units)
                                </option>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <option value="">No active printer types available</option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            
            <!-- Location -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Location *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-map-marker-alt text-red-400 mr-3"></i>
                    <input type="text" 
                           name="location" 
                           id="edit_location"
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter Location" 
                           required>
                </div>
            </div>
            
            <!-- Serial Number -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">Serial Number *</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-barcode text-yellow-400 mr-3"></i>
                    <input type="text" 
                           name="serial_number" 
                           id="edit_serial_number"
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter Serial Number" 
                           required>
                </div>
            </div>
            
            <!-- IP Address -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">IP Address</label>
                <div class="search-box flex items-center">
                    <i class="fas fa-network-wired text-blue-400 mr-3"></i>
                    <input type="text" 
                           name="ip_address" 
                           id="edit_ip_address"
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Enter IP Address">
                </div>
                <p class="form-help-text">Optional - Enter IP address for network printers</p>
            </div>
            
            <!-- Description (Auto-filled from Printer Type) -->
            <div class="form-group-enhanced">
                <label class="form-label-enhanced">
                    Description *
                    <span class="text-xs text-gray-400 ml-2">(Auto-filled based on Printer Type)</span>
                </label>
                <div class="search-box flex items-center">
                    <i class="fas fa-align-left text-cyan-400 mr-3"></i>
                    <input type="text" 
                           name="deskripsi" 
                           id="edit_printer_description"
                           class="w-full bg-transparent border-none outline-none text-gray-200 placeholder-gray-400" 
                           placeholder="Description will be auto-filled"
                           readonly
                           required>
                </div>
                
                <!-- Info Text -->
                <p class="form-help-text mt-2">
                    <i class="fas fa-info-circle mr-1 text-blue-400"></i>
                    Current description loaded from database. Will update if you change Printer Type.
                </p>
            </div>

            <!-- Printer Price - HIDDEN -->
            <input type="hidden" name="harga_printer" value="0">
            
            <!-- Action Buttons -->
            <div class="flex justify-end space-x-3 pt-4">
                <button type="button" 
                        onclick="closeEditModal()" 
                        class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button type="submit" 
                        class="btn-success px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                    <i class="fas fa-save mr-2"></i> Update Printer
                </button>
            </div>
        </form>
    </div>
</div>

<!-- IMPROVED Detail Printer Modal (TANPA TOMBOL EDIT) -->
<div id="detailModal" class="modal-overlay">
    <div class="modal-content modal-landscape">
        <div class="detail-header">
            <div class="detail-icon">
                <i class="fas fa-print"></i>
            </div>
            <div class="detail-title">
                <h2 id="detailPrinterName">Printer Details</h2>
                <p class="detail-subtitle" id="detailPrinterType">Complete information about this printer</p>
            </div>
            <button onclick="closeDetailModal()" class="text-gray-400 hover:text-white transition-colors text-xl">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div id="detailContent">
            <!-- Content will be loaded via AJAX -->
            <div class="loading-spinner"></div>
        </div>
        
        <!-- HANYA TOMBOL CLOSE SAJA -->
        <div class="detail-actions">
            <button onclick="closeDetailModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                <i class="fas fa-times mr-2"></i> Close
            </button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="modal-overlay">
    <div class="modal-content">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gradient flex items-center gap-2">
                <i class="fas fa-exclamation-triangle text-red-400"></i>
                Confirm Delete
            </h2>
            <button onclick="closeDeleteModal()" class="text-gray-400 hover:text-white transition-colors">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div class="text-center py-4">
            <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-trash text-red-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Delete Printer</h3>
            <p class="text-gray-300 mb-4">Are you sure you want to delete printer: <span id="deletePrinterName" class="font-bold text-white"></span>?</p>
            <p class="text-sm text-red-400 mb-6">This action cannot be undone!</p>
        </div>
        <div class="flex justify-end space-x-3 pt-4">
            <button onclick="closeDeleteModal()" 
                    class="px-6 py-3 bg-gray-700 hover:bg-gray-600 rounded-xl transition-colors font-semibold">
                <i class="fas fa-times mr-2"></i> Cancel
            </button>
            <button id="confirmDeleteBtn" 
                    class="btn-danger px-6 py-3 rounded-xl text-white font-semibold transition-all flex items-center">
                <i class="fas fa-trash mr-2"></i> Delete Printer
            </button>
        </div>
    </div>
</div>

<script>
// View Toggle Functionality
document.getElementById('tableViewBtn').addEventListener('click', function() {
    document.getElementById('tableView').classList.remove('hidden');
    document.getElementById('cardView').classList.add('hidden');
    this.classList.add('active');
    document.getElementById('cardViewBtn').classList.remove('active');
});

document.getElementById('cardViewBtn').addEventListener('click', function() {
    document.getElementById('cardView').classList.remove('hidden');
    document.getElementById('tableView').classList.add('hidden');
    this.classList.add('active');
    document.getElementById('tableViewBtn').classList.remove('active');
});

// Search functionality
document.getElementById('searchInput').addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    
    // Table view search
    const tableRows = document.querySelectorAll('#printerTableBody tr');
    tableRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
    
    // Card view search
    const gridCards = document.querySelectorAll('.printer-grid-card');
    gridCards.forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Initialize animations
document.addEventListener('DOMContentLoaded', function() {
    const staggerItems = document.querySelectorAll('.stagger-item');
    staggerItems.forEach(item => {
        item.style.animationDelay = item.style.animationDelay;
        item.classList.add('fade-in');
    });
});

// Modal Functions
function openAddModal() {
    document.getElementById('addModal').classList.add('active');
}

function closeAddModal() {
    document.getElementById('addModal').classList.remove('active');
}

// PERBAIKAN: Set form action secara dinamis dengan ID printer
function openEditModal(id, printerId, type, location, serialNumber, ipAddress, deskripsi) {
    document.getElementById('editModal').classList.add('active');
    
    // ✅ SET FORM ACTION DENGAN ID
    const editForm = document.getElementById('editPrinterForm');
    editForm.action = '<?= site_url('master/edit_printer/') ?>' + id;
    
    // Populate form fields
    document.getElementById('edit_printer_id').value = id;
    document.getElementById('edit_printer_id_value').value = printerId;
    document.getElementById('edit_printer_type').value = type;
    document.getElementById('edit_location').value = location;
    document.getElementById('edit_serial_number').value = serialNumber;
    document.getElementById('edit_ip_address').value = ipAddress;
    document.getElementById('edit_printer_description').value = deskripsi;
}

function closeEditModal() {
    document.getElementById('editModal').classList.remove('active');
}

function openDetailModal(id) {
    document.getElementById('detailModal').classList.add('active');
    
    // Show loading spinner
    document.getElementById('detailContent').innerHTML = '<div class="loading-spinner"></div>';
    
    // Fetch printer details via AJAX
    fetch('<?= site_url('master/get_printer_details/') ?>' + id)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const printer = data.printer;
                
                // Update modal header
                document.getElementById('detailPrinterName').textContent = printer.printer_id;
                document.getElementById('detailPrinterType').textContent = printer.type + ' Printer';
                
                // Format number function
                const formatNumber = (num) => {
                    return new Intl.NumberFormat('id-ID').format(num);
                };
                
                // Generate detailed content
                document.getElementById('detailContent').innerHTML = `
                    <div class="detail-grid">
                        <div class="detail-card">
                            <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                            <div class="detail-info">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-id-card"></i>
                                        <span>Printer ID</span>
                                    </div>
                                    <div class="info-value">${printer.printer_id}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-print"></i>
                                        <span>Type</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="type-badge type-laser">${printer.type}</span>
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span>Location</span>
                                    </div>
                                    <div class="info-value">${printer.location}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-barcode"></i>
                                        <span>Serial Number</span>
                                    </div>
                                    <div class="info-value">
                                        <code class="font-mono">${printer.serial_number}</code>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="detail-card">
                            <h3><i class="fas fa-network-wired"></i> Network & Specifications</h3>
                            <div class="detail-info">
                                ${printer.ip_address ? `
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-wifi"></i>
                                        <span>IP Address</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="ip-address">${printer.ip_address}</span>
                                    </div>
                                </div>
                                ` : ''}
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Last Updated</span>
                                    </div>
                                    <div class="info-value">${new Date().toLocaleDateString()}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-circle"></i>
                                        <span>Status</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="status-indicator status-active">
                                            <i class="fas fa-circle"></i> Active
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Printer Type & Price Card -->
                        <div class="detail-card">
                            <h3><i class="fas fa-print"></i> Printer Rental Information</h3>
                            <div class="detail-info">
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-print"></i>
                                        <span>Printer Type:</span>
                                    </div>
                                    <div class="info-value">${printer.type}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-label">
                                        <i class="fas fa-tag"></i>
                                        <span>Rental Price per Month:</span>
                                    </div>
                                    <div class="info-value">
                                        <span class="price-badge">Rp ${formatNumber(printer.harga_printer || 0)}</span>
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-3">
                                <i class="fas fa-info-circle mr-1"></i>
                                Toner management is now handled in the Rental Data menu
                            </p>
                        </div>
                        
                        <div class="detail-card" style="grid-column: 1 / -1;">
                            <h3><i class="fas fa-align-left"></i> Description</h3>
                            <div class="description-box">
                                <p>${printer.deskripsi || 'No description available for this printer.'}</p>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                document.getElementById('detailContent').innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-exclamation-triangle text-yellow-400 text-4xl mb-4"></i>
                        <p class="text-gray-300">${data.message}</p>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('detailContent').innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-circle text-red-400 text-4xl mb-4"></i>
                    <p class="text-gray-300">Error loading printer details</p>
                </div>
            `;
        });
}

function closeDetailModal() {
    document.getElementById('detailModal').classList.remove('active');
}

function confirmDelete(id, printerName) {
    document.getElementById('deletePrinterName').textContent = printerName;
    document.getElementById('deleteModal').classList.add('active');
    
    // Set up confirm delete button
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    confirmBtn.onclick = function() {
        // Change button to loading state
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Deleting...';
        confirmBtn.disabled = true;
        
        // Perform delete
        window.location.href = '<?= site_url('master/delete_printer/') ?>' + id;
    };
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
    
    // Reset delete button
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    confirmBtn.innerHTML = '<i class="fas fa-trash mr-2"></i> Delete Printer';
    confirmBtn.disabled = false;
    confirmBtn.onclick = null;
}

// Close modals when clicking outside
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('modal-overlay')) {
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => {
            modal.classList.remove('active');
        });
    }
});

// Close modals with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modals = document.querySelectorAll('.modal-overlay');
        modals.forEach(modal => {
            modal.classList.remove('active');
        });
    }
});

// Quick jump to page
function jumpToPage() {
    const pageInput = document.getElementById('pageJumpInput');
    const page = parseInt(pageInput.value);
    const totalPages = <?= $total_pages ?>;
    
    if (page >= 1 && page <= totalPages) {
        window.location.href = '<?= base_url('master/printer/') ?>' + page;
    } else {
        alert('Please enter a valid page number between 1 and ' + totalPages);
    }
}

// Quick jump to page for card view
function jumpToPageCard() {
    const pageInput = document.getElementById('pageJumpInputCard');
    const page = parseInt(pageInput.value);
    const totalPages = <?= $total_pages ?>;
    
    if (page >= 1 && page <= totalPages) {
        window.location.href = '<?= base_url('master/printer/') ?>' + page;
    } else {
        alert('Please enter a valid page number between 1 and ' + totalPages);
    }
}

// Enter key support for quick jump
document.getElementById('pageJumpInput')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        jumpToPage();
    }
});

document.getElementById('pageJumpInputCard')?.addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        jumpToPageCard();
    }
});

// Auto-fill description berdasarkan printer type
document.getElementById('add_printer_type').addEventListener('change', function() {
    const selectedType = this.value;
    const descriptionInput = document.getElementById('add_printer_description');
    
    if (!selectedType) {
        descriptionInput.value = '';
        descriptionInput.placeholder = 'Select Printer Type first to auto-fill description';
        return;
    }
    
    // AJAX call untuk get description dari printer type
    fetch('<?= site_url("rental/get_printer_type_description") ?>?type=' + encodeURIComponent(selectedType))
        .then(response => response.json())
        .then(data => {
            if (data.success && data.description) {
                descriptionInput.value = data.description;
                descriptionInput.placeholder = '';
            } else {
                // Fallback: generate default description
                descriptionInput.value = 'Sewa Printer ' + selectedType;
            }
        })
        .catch(error => {
            console.error('Error fetching description:', error);
            // Fallback jika AJAX gagal
            descriptionInput.value = 'Sewa Printer ' + selectedType;
        });
});

// Toggle manual edit untuk description
document.getElementById('enable_manual_description').addEventListener('change', function() {
    const descriptionInput = document.getElementById('add_printer_description');
    descriptionInput.readOnly = !this.checked;
    
    if (this.checked) {
        descriptionInput.classList.remove('bg-transparent');
        descriptionInput.classList.add('bg-slate-700');
        descriptionInput.focus();
    } else {
        descriptionInput.classList.remove('bg-slate-700');
        descriptionInput.classList.add('bg-transparent');
    }
});

// Auto-fill description untuk edit modal
document.getElementById('edit_printer_type').addEventListener('change', function() {
    const selectedType = this.value;
    const descriptionInput = document.getElementById('edit_printer_description');
    
    if (!selectedType) {
        return;
    }
    
    // AJAX call untuk get description dari printer type
    fetch('<?= site_url("rental/get_printer_type_description") ?>?type=' + encodeURIComponent(selectedType))
        .then(response => response.json())
        .then(data => {
            if (data.success && data.description) {
                descriptionInput.value = data.description;
            } else {
                // Fallback: generate default description
                descriptionInput.value = 'Sewa Printer ' + selectedType;
            }
        })
        .catch(error => {
            console.error('Error fetching description:', error);
            // Fallback jika AJAX gagal
            descriptionInput.value = 'Sewa Printer ' + selectedType;
        });
});

// Toggle manual edit untuk description di edit modal
document.getElementById('edit_enable_manual_description').addEventListener('change', function() {
    const descriptionInput = document.getElementById('edit_printer_description');
    descriptionInput.readOnly = !this.checked;
    
    if (this.checked) {
        descriptionInput.classList.remove('bg-transparent');
        descriptionInput.classList.add('bg-slate-700');
        descriptionInput.focus();
    } else {
        descriptionInput.classList.remove('bg-slate-700');
        descriptionInput.classList.add('bg-transparent');
    }
});
</script>

</body>
</html>
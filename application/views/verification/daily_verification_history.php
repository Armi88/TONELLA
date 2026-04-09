<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e8e 100%);
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
        }
        
        .glass-card {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .signer-card {
            background: linear-gradient(135deg, rgba(103, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            border: 1px solid rgba(103, 126, 234, 0.3);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .signer-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(103, 126, 234, 0.2);
        }
        
        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        
        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        
        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(239, 68, 68, 0.3);
        }
        
        .btn-secondary {
            background: rgba(100, 116, 139, 0.2);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .btn-secondary:hover {
            background: rgba(100, 116, 139, 0.3);
        }
        
        .badge {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .badge-pending {
            background: rgba(251, 191, 36, 0.2);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.3);
        }
        
        .badge-verified {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }
        
        .badge-rejected {
            background: rgba(239, 68, 68, 0.2);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
    </style>
</head>
<body>
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <?php $this->load->view('menu'); ?>
        
        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-white mb-2"><?= $page_title ?></h1>
                        <p class="text-gray-400"><?= $page_subtitle ?></p>
                    </div>
                    <a href="<?= base_url('daily-verification'); ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i> Back to List
                    </a>
                </div>
            </div>
            
            <!-- Report Info -->
            <div class="glass-card rounded-lg p-6 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Report Number</div>
                        <div class="text-lg font-bold text-blue-400"><?= $report->report_number ?></div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Report Date</div>
                        <div class="text-lg font-semibold text-white"><?= date('d M Y', strtotime($report->report_date)) ?></div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Admin</div>
                        <div class="text-lg font-semibold text-white"><?= $report->admin_name ?></div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-400 mb-1">Status</div>
                        <div>
                            <?php if ($report->status === 'pending'): ?>
                                <span class="badge badge-pending">
                                    <i class="fas fa-clock"></i> Pending
                                </span>
                            <?php elseif ($report->status === 'verified'): ?>
                                <span class="badge badge-verified">
                                    <i class="fas fa-check-circle"></i> Verified
                                </span>
                            <?php elseif ($report->status === 'rejected'): ?>
                                <span class="badge badge-rejected">
                                    <i class="fas fa-times-circle"></i> Rejected
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Selected Signers -->
            <div class="glass-card rounded-lg p-6 mb-6">
                <h2 class="text-xl font-bold text-white mb-6">
                    <i class="fas fa-pen-fancy mr-2 text-purple-400"></i>
                    Selected Signers
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Vendor -->
                    <div class="signer-card">
                        <div class="text-sm text-gray-400 mb-3">Vendor Representative</div>
                        <?php if (isset($signers_info['vendor'])): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-lg">
                                    <?= strtoupper(substr($signers_info['vendor']->name, 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="text-white font-semibold"><?= $signers_info['vendor']->name ?></div>
                                    <div class="text-sm text-gray-400"><?= isset($signers_info['vendor']->position) ? $signers_info['vendor']->position : 'N/A' ?></div>
                                    <?php if (isset($signers_info['vendor']->phone)): ?>
                                    <div class="text-xs text-gray-500"><?= $signers_info['vendor']->phone ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-500 italic">Not selected</div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Organik 1 -->
                    <div class="signer-card">
                        <div class="text-sm text-gray-400 mb-3">Organik 1</div>
                        <?php if (isset($signers_info['organik1'])): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-green-500 to-teal-500 flex items-center justify-center text-white font-bold text-lg">
                                    <?= strtoupper(substr($signers_info['organik1']->name, 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="text-white font-semibold"><?= $signers_info['organik1']->name ?></div>
                                    <div class="text-sm text-gray-400"><?= isset($signers_info['organik1']->position) ? $signers_info['organik1']->position : 'N/A' ?></div>
                                    <?php if (isset($signers_info['organik1']->phone)): ?>
                                    <div class="text-xs text-gray-500"><?= $signers_info['organik1']->phone ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-500 italic">Not selected</div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Organik 2 -->
                    <div class="signer-card">
                        <div class="text-sm text-gray-400 mb-3">Organik 2</div>
                        <?php if (isset($signers_info['organik2'])): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-gradient-to-r from-orange-500 to-red-500 flex items-center justify-center text-white font-bold text-lg">
                                    <?= strtoupper(substr($signers_info['organik2']->name, 0, 1)) ?>
                                </div>
                                <div>
                                    <div class="text-white font-semibold"><?= $signers_info['organik2']->name ?></div>
                                    <div class="text-sm text-gray-400"><?= isset($signers_info['organik2']->position) ? $signers_info['organik2']->position : 'N/A' ?></div>
                                    <?php if (isset($signers_info['organik2']->phone)): ?>
                                    <div class="text-xs text-gray-500"><?= $signers_info['organik2']->phone ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-gray-500 italic">Not selected</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Verification Actions -->
            <?php if ($report->status === 'pending'): ?>
            <div class="glass-card rounded-lg p-6">
                <h2 class="text-xl font-bold text-white mb-6">
                    <i class="fas fa-clipboard-check mr-2 text-green-400"></i>
                    Verification Actions
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Approve -->
                    <div class="border border-green-500/30 rounded-lg p-6 bg-green-500/5">
                        <h3 class="text-lg font-semibold text-green-400 mb-4">
                            <i class="fas fa-check-circle mr-2"></i> Approve Report
                        </h3>
                        <p class="text-gray-400 mb-4">Confirm that the selected signers are correct and approve this daily report.</p>
                        <textarea id="approve_notes" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 text-white placeholder-gray-500" rows="3" placeholder="Optional notes..."></textarea>
                        <button onclick="approveReport()" class="btn btn-success w-full mt-4">
                            <i class="fas fa-check mr-2"></i> Approve Report
                        </button>
                    </div>
                    
                    <!-- Reject -->
                    <div class="border border-red-500/30 rounded-lg p-6 bg-red-500/5">
                        <h3 class="text-lg font-semibold text-red-400 mb-4">
                            <i class="fas fa-times-circle mr-2"></i> Reject Report
                        </h3>
                        <p class="text-gray-400 mb-4">If there's an issue with the selected signers, reject this report with a reason.</p>
                        <textarea id="reject_notes" class="w-full p-3 rounded-lg bg-gray-800 border border-gray-700 text-white placeholder-gray-500" rows="3" placeholder="Rejection reason (required)..."></textarea>
                        <button onclick="rejectReport()" class="btn btn-danger w-full mt-4">
                            <i class="fas fa-times mr-2"></i> Reject Report
                        </button>
                    </div>
                </div>
            </div>
            <?php elseif ($report->status === 'verified'): ?>
            <div class="glass-card rounded-lg p-6 bg-green-500/10 border-green-500/30">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-green-500/20 flex items-center justify-center">
                        <i class="fas fa-check-circle text-4xl text-green-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-green-400">Report Verified</h3>
                        <p class="text-gray-300">This report has been verified by <?= isset($report->verified_by_name) ? $report->verified_by_name : 'N/A' ?> on <?= isset($report->verified_at) ? date('d M Y H:i', strtotime($report->verified_at)) : 'N/A' ?></p>
                        <?php if (isset($report->verification_notes) && !empty($report->verification_notes)): ?>
                        <p class="text-sm text-gray-400 mt-2"><strong>Notes:</strong> <?= $report->verification_notes ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php elseif ($report->status === 'rejected'): ?>
            <div class="glass-card rounded-lg p-6 bg-red-500/10 border-red-500/30">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-red-500/20 flex items-center justify-center">
                        <i class="fas fa-times-circle text-4xl text-red-400"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-red-400">Report Rejected</h3>
                        <p class="text-gray-300">This report has been rejected by <?= isset($report->verified_by_name) ? $report->verified_by_name : 'N/A' ?> on <?= isset($report->verified_at) ? date('d M Y H:i', strtotime($report->verified_at)) : 'N/A' ?></p>
                        <?php if (isset($report->verification_notes) && !empty($report->verification_notes)): ?>
                        <p class="text-sm text-gray-400 mt-2"><strong>Reason:</strong> <?= $report->verification_notes ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function approveReport() {
            const notes = $('#approve_notes').val();
            const reportId = <?= $report->id ?>;
            
            Swal.fire({
                title: 'Approve Report?',
                text: 'Are you sure you want to approve this daily report?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Approve',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('daily-verification/approve') ?>',
                        type: 'POST',
                        data: {
                            report_id: reportId,
                            notes: notes
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Success!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#10b981'
                                }).then(() => {
                                    window.location.href = '<?= base_url('daily-verification') ?>';
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonColor: '#ef4444'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to approve report. Please try again.',
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        }
        
        function rejectReport() {
            const notes = $('#reject_notes').val();
            const reportId = <?= $report->id ?>;
            
            if (!notes.trim()) {
                Swal.fire({
                    title: 'Rejection Reason Required',
                    text: 'Please provide a reason for rejecting this report.',
                    icon: 'warning',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }
            
            Swal.fire({
                title: 'Reject Report?',
                text: 'Are you sure you want to reject this daily report?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Reject',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url('daily-verification/reject') ?>',
                        type: 'POST',
                        data: {
                            report_id: reportId,
                            notes: notes
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Rejected!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#10b981'
                                }).then(() => {
                                    window.location.href = '<?= base_url('daily-verification') ?>';
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: response.message,
                                    icon: 'error',
                                    confirmButtonColor: '#ef4444'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'Failed to reject report. Please try again.',
                                icon: 'error',
                                confirmButtonColor: '#ef4444'
                            });
                        }
                    });
                }
            });
        }
    </script>
</body>
</html>
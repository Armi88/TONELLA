<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $title ?? 'Monthly Verification'; ?></title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo pasti.png') ?>" />

<style>
:root {
    --primary-gradient: linear-gradient(135deg,#667eea 0%,#764ba2 100%);
    --danger-gradient: linear-gradient(135deg,#ff6b6b 0%,#ff8e8e 100%);
}
body { font-family:'Inter',sans-serif; background:linear-gradient(135deg,#0f172a 0%,#1e293b 100%); min-height:100vh; }
.glass-card { background:rgba(30,41,59,0.7); backdrop-filter:blur(10px); border:1px solid rgba(255,255,255,0.1); transition:all 0.3s ease; }
.glass-card:hover { transform:translateY(-5px); box-shadow:0 15px 30px rgba(0,0,0,0.3); }
.status-badge { padding:6px 12px; border-radius:20px; font-size:0.75rem; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; }
.status-pending { background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%); color:white; }
.status-verified { background:linear-gradient(135deg,#10b981 0%,#047857 100%); color:white; }
.status-rejected { background:linear-gradient(135deg,#ef4444 0%,#dc2626 100%); color:white; }
.table-container { border-radius:16px; overflow:hidden; box-shadow:0 10px 30px rgba(0,0,0,0.3); }
.table-header { background:rgba(30,41,59,0.8); backdrop-filter:blur(10px); }
.table-row { transition:all 0.3s ease; border-bottom:1px solid rgba(255,255,255,0.05); }
.table-row:hover { background:rgba(255,255,255,0.05); transform:translateX(5px); }
.btn-primary { background:var(--primary-gradient); transition:all 0.3s ease; }
.btn-primary:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(102,126,234,0.3); }
.btn-danger { background:var(--danger-gradient); transition:all 0.3s ease; }
.btn-danger:hover { transform:translateY(-2px); box-shadow:0 10px 20px rgba(239,68,68,0.3); }
.btn-pdf { background:linear-gradient(135deg,#ef4444 0%,#b91c1c 100%); }
.hidden { display:none !important; }
</style>
</head>

<body class="text-gray-100 min-h-screen flex">

<?php $this->load->view('partials/menu'); ?>

<div class="flex-1 flex flex-col overflow-hidden">
    <div class="p-6 flex-grow overflow-auto">

        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">Monthly Verification</h1>
                <p class="text-gray-400 mt-2">Manage monthly report verification by Super Admin</p>
            </div>
            <form method="get" class="flex items-center gap-2">
                <select name="status" class="bg-gray-800 text-gray-200 text-sm rounded-lg p-2 border border-gray-700 focus:outline-none focus:ring focus:ring-indigo-500">
                    <option value="all" <?= ($filter_status ?? '')==='all'?'selected':'' ?>>All Status</option>
                    <option value="pending" <?= ($filter_status ?? '')==='pending'?'selected':'' ?>>Pending</option>
                    <option value="verified" <?= ($filter_status ?? '')==='verified'?'selected':'' ?>>Verified</option>
                    <option value="rejected" <?= ($filter_status ?? '')==='rejected'?'selected':'' ?>>Rejected</option>
                </select>
                <button type="submit" class="btn-primary px-4 py-2 rounded-lg text-white text-sm shadow transition flex items-center">
                    <i class="fas fa-filter mr-2"></i> Filter
                </button>
            </form>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <div class="glass-card p-5 rounded-xl flex justify-between items-center">
                <div><p class="text-sm text-gray-400">Pending</p><h2 class="text-3xl font-bold text-yellow-400"><?= $pending_count??0; ?></h2></div>
                <i class="fas fa-hourglass-half text-yellow-400 text-2xl"></i>
            </div>
            <div class="glass-card p-5 rounded-xl flex justify-between items-center">
                <div><p class="text-sm text-gray-400">Verified</p><h2 class="text-3xl font-bold text-green-400"><?= $verified_count??0; ?></h2></div>
                <i class="fas fa-check-circle text-green-400 text-2xl"></i>
            </div>
            <div class="glass-card p-5 rounded-xl flex justify-between items-center">
                <div><p class="text-sm text-gray-400">Rejected</p><h2 class="text-3xl font-bold text-red-400"><?= $rejected_count??0; ?></h2></div>
                <i class="fas fa-times-circle text-red-400 text-2xl"></i>
            </div>
        </div>

        <!-- Table -->
        <div class="glass-card p-6 rounded-2xl">
            <h2 class="text-lg font-semibold mb-4">Verification List</h2>
            <div class="overflow-x-auto table-container">
                <table class="min-w-full text-sm text-gray-300">
                    <thead class="table-header">
                        <tr class="text-left uppercase text-xs text-gray-400">
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-4">Report Number</th>
                            <th class="py-3 px-4">Admin Name</th>
                            <th class="py-3 px-4">From Date</th>
                            <th class="py-3 px-4">To Date</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody id="verification-tbody">
                        <?php if(!empty($verifications)): $no=1; foreach($verifications as $v): ?>
                        <tr id="row-<?= $v->id ?>" class="table-row">
                            <td class="py-3 px-4"><?= $no++; ?></td>
                            <td class="py-3 px-4 report-number"><?= htmlspecialchars($v->report_number??'-'); ?></td>
                            <td class="py-3 px-4 admin-name"><?= htmlspecialchars($v->admin_name??'-'); ?></td>
                            <td class="py-3 px-4 from-date"><?= !empty($v->from_date)?date('d M Y',strtotime($v->from_date)):'-'; ?></td>
                            <td class="py-3 px-4 to-date"><?= !empty($v->to_date)?date('d M Y',strtotime($v->to_date)):'-'; ?></td>
                            <td class="py-3 px-4 status-cell">
                                <span class="status-badge <?= $v->status==='pending'?'status-pending':($v->status==='verified'?'status-verified':'status-rejected'); ?>">
                                    <?= ucfirst($v->status); ?>
                                </span>
                            </td>
                            <td class="py-3 px-4 action-cell">
                                <div class="flex flex-wrap gap-2 items-center">
                                    <?php if($v->status==='pending'): ?>
                                        <a href="#" data-id="<?= $v->id ?>" class="btn-primary px-3 py-1.5 rounded-lg text-xs font-medium verify-btn">
                                            <i class="fas fa-check mr-1"></i> Verify
                                        </a>
                                        <a href="#" data-id="<?= $v->id ?>" class="btn-danger px-3 py-1.5 rounded-lg text-xs font-medium reject-btn">
                                            <i class="fas fa-times mr-1"></i> Reject
                                        </a>
                                        <div class="flex gap-2 pdf-links hidden">
                                            <a href="<?= base_url('verification/export_pdf/'.$v->id.'/1'); ?>" class="btn-pdf px-3 py-1.5 rounded-lg text-xs text-white">PDF 1</a>
                                            <a href="<?= base_url('verification/export_pdf/'.$v->id.'/2'); ?>" class="btn-pdf px-3 py-1.5 rounded-lg text-xs text-white">PDF 2</a>
                                        </div>
                                    <?php elseif($v->status==='verified'): ?>
                                        <div class="flex gap-2 pdf-links">
                                            <a href="<?= base_url('verification/export_pdf/'.$v->id.'/1'); ?>" class="btn-pdf px-3 py-1.5 rounded-lg text-xs text-white">PDF 1</a>
                                            <a href="<?= base_url('verification/export_pdf/'.$v->id.'/2'); ?>" class="btn-pdf px-3 py-1.5 rounded-lg text-xs text-white">PDF 2</a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-500 italic text-xs">Rejected</span>
                                        <div class="flex gap-2 pdf-links hidden">
                                            <a href="<?= base_url('verification/export_pdf/'.$v->id.'/1'); ?>" class="btn-pdf px-3 py-1.5 rounded-lg text-xs text-white">PDF 1</a>
                                            <a href="<?= base_url('verification/export_pdf/'.$v->id.'/2'); ?>" class="btn-pdf px-3 py-1.5 rounded-lg text-xs text-white">PDF 2</a>
                                        </div>
                                    <?php endif; ?>

                                    <button class="btn-primary px-3 py-1.5 rounded-lg text-xs detail-btn" data-id="<?= $v->id ?>"> <i class="fas fa-eye mr-1"></i> Detail </button>
                                    <button class="btn-primary px-3 py-1.5 rounded-lg text-xs edit-btn" data-id="<?= $v->id ?>"> <i class="fas fa-edit mr-1"></i> Edit </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; else: ?>
                        <tr><td colspan="8" class="text-center py-6 text-gray-500 italic">No verification data found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- Modal Detail & Edit -->
<div id="modal-detail" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-gray-800 text-gray-100 rounded-xl p-6 w-11/12 md:w-2/3 max-h-[90vh] overflow-y-auto shadow-2xl border border-gray-700">
        <h2 class="text-lg font-semibold mb-2" id="modal-title">Detail</h2>
        <div id="modal-content" class="text-sm text-gray-200"></div>
        <div class="flex justify-end gap-3 mt-4">
            <button id="modal-close" class="px-4 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-sm">Close</button>
        </div>
    </div>
</div>

<!-- Confirm Action -->
<div id="action-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-gray-800 text-gray-100 rounded-xl p-6 w-80 shadow-2xl border border-gray-700">
        <h2 class="text-lg font-semibold mb-2">Confirm Action</h2>
        <p class="text-sm text-gray-400 mb-4" id="action-message">Are you sure?</p>
        <div class="flex justify-end gap-3">
            <button id="action-cancel" class="px-4 py-2 rounded-lg bg-gray-700 hover:bg-gray-600 text-sm">Cancel</button>
            <button id="action-confirm" class="px-4 py-2 rounded-lg text-sm transition">Yes</button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded',()=>{

    const modal = document.getElementById('modal-detail');
    const modalTitle = document.getElementById('modal-title');
    const modalContent = document.getElementById('modal-content');
    const closeModal = document.getElementById('modal-close');

    closeModal.addEventListener('click',()=> modal.style.display='none');

    function showModal(title,html){
        modalTitle.textContent = title;
        modalContent.innerHTML = html;
        modal.style.display = 'flex';
        bindDetailEditButtons();
    }

    const actionModal = document.getElementById('action-modal');
    const actionMsg = document.getElementById('action-message');
    const actionConfirm = document.getElementById('action-confirm');
    const actionCancel = document.getElementById('action-cancel');
    let currentAction = null;

    function showAction(message,onConfirm){
        actionMsg.textContent = message;
        actionModal.style.display = 'flex';
        currentAction = onConfirm;
    }

    actionCancel.addEventListener('click',()=>{ actionModal.style.display='none'; currentAction=null; });
    actionConfirm.addEventListener('click',()=>{ actionModal.style.display='none'; if(currentAction) currentAction(); currentAction=null; });

    function bindDetailEditButtons(){
        document.querySelectorAll('.detail-btn,.edit-btn').forEach(btn=>{
            if(btn.dataset.bound) return;
            btn.dataset.bound = true;
            btn.addEventListener('click', async ()=>{
                const id = btn.dataset.id;
                try{
                    const res = await fetch('<?= base_url("verification/get_detail/") ?>'+id);
                    const data = await res.json();
                    if(btn.classList.contains('detail-btn')){
                        showModal('Detail Report #'+data.report_number,`
                            <p><strong>Report Number:</strong> ${data.report_number}</p>
                            <p><strong>Admin Name:</strong> ${data.admin_name}</p>
                            <p><strong>From Date:</strong> ${data.from_date}</p>
                            <p><strong>To Date:</strong> ${data.to_date}</p>
                            <p><strong>Status:</strong> ${data.status}</p>
                            <p><strong>Description:</strong> ${data.description??'-'}</p>
                        `);
                    } else {
                        showModal('Edit Report #'+data.report_number,`
                            <form class="edit-form flex flex-col gap-2" data-id="${id}">
                                <label>Report Number:</label>
                                <input type="text" name="report_number" value="${data.report_number}" class="p-2 rounded bg-gray-700 text-gray-100">
                                <label>Admin Name:</label>
                                <input type="text" name="admin_name" value="${data.admin_name}" class="p-2 rounded bg-gray-700 text-gray-100">
                                <label>From Date:</label>
                                <input type="date" name="from_date" value="${data.from_date}" class="p-2 rounded bg-gray-700 text-gray-100">
                                <label>To Date:</label>
                                <input type="date" name="to_date" value="${data.to_date}" class="p-2 rounded bg-gray-700 text-gray-100">
                                <label>Status:</label>
                                <select name="status" class="p-2 rounded bg-gray-700 text-gray-100">
                                    <option value="pending" ${data.status==='pending'?'selected':''}>Pending</option>
                                    <option value="verified" ${data.status==='verified'?'selected':''}>Verified</option>
                                    <option value="rejected" ${data.status==='rejected'?'selected':''}>Rejected</option>
                                </select>
                                <label>Description:</label>
                                <textarea name="description" class="p-2 rounded bg-gray-700 text-gray-100">${data.description??''}</textarea>
                                <button type="submit" class="btn-primary px-4 py-2 rounded mt-2 text-sm">Save</button>
                            </form>
                        `);
                    }
                } catch(e){ alert('Failed to load data'); console.error(e); }
            });
        });
    }

    modal.addEventListener('submit',async(e)=>{
        if(!e.target.classList.contains('edit-form')) return;
        e.preventDefault();
        const form = e.target;
        const id = form.dataset.id;
        const formData = new FormData(form);
        try{
            const res = await fetch('<?= base_url("verification/edit/") ?>'+id,{ method:'POST', body:formData });
            const data = await res.json();
            if(data.success){
                const row = document.getElementById('row-'+id);
                row.querySelector('.report-number').textContent = data.verification.report_number;
                row.querySelector('.admin-name').textContent = data.verification.admin_name;
                row.querySelector('.from-date').textContent = data.verification.from_date;
                row.querySelector('.to-date').textContent = data.verification.to_date;
                const statusCell = row.querySelector('.status-cell .status-badge');
                statusCell.textContent = data.verification.status.charAt(0).toUpperCase()+data.verification.status.slice(1);
                statusCell.className='status-badge '+(data.verification.status==='pending'?'status-pending':(data.verification.status==='verified'?'status-verified':'status-rejected'));
                // update action cell
                const actionCell = row.querySelector('.action-cell .flex');
                actionCell.querySelector('.pdf-links').classList.toggle('hidden', data.verification.status!=='verified');
                modal.style.display='none';
            } else alert('Failed to save changes');
        } catch(e){ alert('Error while saving'); console.error(e); }
    });

    function bindVerifyRejectButtons(){
        document.querySelectorAll('.verify-btn,.reject-btn').forEach(btn=>{
            if(btn.dataset.bound2) return;
            btn.dataset.bound2=true;
            btn.addEventListener('click', async(e)=>{
                e.preventDefault();
                const id = btn.dataset.id;
                const action = btn.classList.contains('verify-btn')?'verify':'reject';
                showAction(`Are you sure you want to ${action} this report?`, async ()=>{
                    try{
                        const res = await fetch('<?= base_url("verification/") ?>'+action+'/'+id,{ method:'POST' });
                        const data = await res.json();
                        if(data.success){
                            const row = document.getElementById('row-'+id);
                            const statusCell = row.querySelector('.status-cell .status-badge');
                            statusCell.textContent = data.verification.status.charAt(0).toUpperCase()+data.verification.status.slice(1);
                            statusCell.className='status-badge '+(data.verification.status==='pending'?'status-pending':(data.verification.status==='verified'?'status-verified':'status-rejected'));
                            const actionCell = row.querySelector('.action-cell .flex');
                            const pdfLinks = actionCell.querySelector('.pdf-links');
                            if(data.verification.status==='verified'){
                                pdfLinks.classList.remove('hidden');
                            } else pdfLinks.classList.add('hidden');
                        } else alert('Failed to update status');
                    } catch(e){ alert('Error'); console.error(e); }
                });
            });
        });
    }

    bindDetailEditButtons();
    bindVerifyRejectButtons();

});
</script>
</body>
</html>

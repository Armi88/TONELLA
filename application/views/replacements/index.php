<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?= $title ?? 'Ink Replacement' ?></title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/logo.png'); ?>" />
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen flex">

<?php $this->load->view('partials/menu'); ?>

<div class="flex-1 flex flex-col">
    <div class="p-6 flex-grow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Toner Replacement</h1>
            <button onclick="openReplacementModal('add')" class="bg-blue-800 hover:bg-blue-900 px-4 py-2 rounded text-white shadow">
                + Add Replacement
            </button>
        </div>

        <!-- Replacement Table -->
        <div class="bg-gray-800 rounded-xl shadow-lg overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-700 text-gray-200">
                    <tr>
                        <th class="px-4 py-2">No.</th>
                        <th class="px-4 py-2">Printer</th>
                        <th class="px-4 py-2">Type</th>
                        <th class="px-4 py-2">Location</th>
                        <th class="px-4 py-2">Serial Number</th>
                        <th class="px-4 py-2">IP</th>
                        <th class="px-4 py-2">Date</th>
                        <th class="px-4 py-2">Toner</th>
                        <th class="px-4 py-2">Qty</th>
                        <th class="px-4 py-2">Harga</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2 text-right">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php if(!empty($replacements)): ?>
                    <?php $no=1; foreach($replacements as $rep): ?>
                        <?php 
                            $inksList = isset($rep->inks) && is_array($rep->inks) ? $rep->inks : [
                                [
                                    'ink_id'=>$rep->ink_id ?? 0,
                                    'ink_name'=>$rep->ink_name ?? '',
                                    'qty'=>$rep->qty ?? 0,
                                    'harga'=>$rep->harga ?? 0
                                ]
                            ];
                            $inkNames = [];
                            $totalQty = 0;
                            $totalHarga = 0;
                            foreach($inksList as $ink){
                                $inkNames[] = htmlspecialchars($ink['ink_name'] ?? '', ENT_QUOTES, 'UTF-8');
                                $totalQty += (int)($ink['qty'] ?? 0);
                                $totalHarga += (int)($ink['qty'] ?? 0) * (float)($ink['harga'] ?? 0);
                            }
                            $status = $rep->status ?? 'pending';
                            $statusClass = $status === 'finish' ? 'bg-green-600' : 'bg-yellow-600';
                        ?>
                        <tr class="border-b border-gray-700 hover:bg-gray-700/40">
                            <td class="px-4 py-2"><?= $no++ ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_name ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_type ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_location ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_serial ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->printer_ip ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($rep->date ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="px-4 py-2"><?= implode(', ', $inkNames) ?></td>
                            <td class="px-4 py-2"><?= $totalQty ?></td>
                            <td class="px-4 py-2"><?= 'Rp '.number_format($totalHarga,0,',','.') ?></td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 rounded text-xs <?= $statusClass ?>">
                                    <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td class="px-4 py-2 text-right">
                                <button onclick='openReplacementModal("edit", <?= json_encode($rep) ?>)' class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 px-2 py-1 rounded text-sm">Edit</button>
                                <button onclick="showDeletePopup(<?= (int)$rep->id ?>)" class="bg-red-500 hover:bg-red-600 text-gray-900 px-2 py-1 rounded text-sm">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="12" class="text-center py-4 text-gray-400">No replacement data available</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php $this->load->view('partials/footer'); ?>
</div>

<!-- MODAL ADD/EDIT -->
<div id="replacementModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-gray-800 text-gray-100 p-6 rounded shadow-lg w-full sm:w-[900px] max-w-4xl my-8 max-h-[85vh] overflow-y-auto">
        <h2 id="modalTitle" class="text-2xl font-bold mb-4">Add Replacement</h2>
        <form id="replacementForm" class="space-y-4">
            <input type="hidden" name="id" id="replacement_id">

            <div>
                <label class="block mb-1 text-sm">Date</label>
                <input id="modal_date" type="date" name="date" class="w-full p-2 rounded bg-gray-700 text-gray-100" required>
            </div>

            <div>
                <label class="block mb-1 text-sm">Printer</label>
                <select id="modal_printer" name="printer_id" class="w-full p-2 rounded bg-gray-700 text-gray-100" required>
                    <option value="">-- Select Printer --</option>
                    <?php foreach($printers as $p): ?>
                        <?php $printer_label = ($p->name ?? 'Printer '.$p->id).(isset($p->type)?' ('.$p->type.')':''); ?>
                        <option value="<?= (int)$p->id ?>"><?= htmlspecialchars($printer_label, ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div id="modal_inks_wrapper"></div>
            <button type="button" id="addInkBtnModal" class="px-3 py-1 bg-blue-600 rounded text-white text-sm mb-4">+ Add Toner</button>

            <!-- Status hanya muncul di Edit -->
            <div id="statusWrapper" class="hidden">
                <label class="block mb-1 text-sm">Status</label>
                <select name="status" id="modal_status" class="w-full p-2 rounded bg-gray-700 text-gray-100">
                    <option value="pending">Pending</option>
                    <option value="finish">Finish</option>
                </select>
            </div>

            <div class="flex justify-end space-x-3 mt-4">
                <button type="button" onclick="closeReplacementModal()" class="px-4 py-2 bg-gray-600 rounded">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 rounded text-white">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- TEMPLATE INK ROW -->
<div id="inkTemplate" class="hidden grid grid-cols-1 md:grid-cols-4 gap-4 mb-3 ink-item">
    <div>
        <label class="block mb-1 text-sm">Toner</label>
        <select name="ink_id[]" class="w-full p-2 rounded bg-gray-700 text-gray-100 ink-select" required>
            <option value="">-- Select Toner --</option>
            <?php foreach($inks as $i): ?>
                <option value="<?= (int)$i->id ?>" data-price="<?= $i->price ?>"><?= htmlspecialchars($i->name ?? '', ENT_QUOTES, 'UTF-8') ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block mb-1 text-sm">Qty</label>
        <input type="number" name="quantity[]" min="1" class="w-full p-2 rounded bg-gray-700 text-gray-100 qty-input" value="1" required>
    </div>
    <div>
        <label class="block mb-1 text-sm">Harga</label>
        <input type="number" name="harga[]" class="w-full p-2 rounded bg-gray-700 text-gray-100 harga-input" readonly>
    </div>
    <div class="flex items-end">
        <button type="button" class="remove-ink-row px-3 py-1 bg-red-600 rounded text-white text-sm">Remove</button>
    </div>
</div>

<script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
<script>
function openReplacementModal(type='add', data=null){
    const modal = document.getElementById('replacementModal');
    const title = document.getElementById('modalTitle');
    const form = document.getElementById('replacementForm');
    const wrapper = document.getElementById('modal_inks_wrapper');
    const addBtn = document.getElementById('addInkBtnModal');
    const statusWrapper = document.getElementById('statusWrapper');
    form.reset(); wrapper.innerHTML='';

    if(type==='add'){
        title.textContent = 'Add Replacement';
        form.dataset.action = '<?= site_url("replacement/add") ?>';
        addBtn.style.display='inline-block';
        statusWrapper.classList.add('hidden'); // status hidden di add
        addInkRowModal();
    } else if(type==='edit' && data){
        title.textContent = 'Edit Replacement';
        form.dataset.action = '<?= site_url("replacement/update") ?>/'+data.id;
        document.getElementById('replacement_id').value = data.id;
        document.getElementById('modal_date').value = data.date;
        document.getElementById('modal_printer').value = data.printer_id;
        statusWrapper.classList.remove('hidden'); // tampil di edit
        document.getElementById('modal_status').value = data.status || 'pending';

        (data.inks || []).forEach(ink=>{
            const row = addInkRowModal();
            row.querySelector('.ink-select').value = ink.ink_id;
            row.querySelector('.qty-input').value = ink.qty;
            updateHarga(row);
        });
    }
    modal.classList.remove('hidden');
}

function closeReplacementModal(){ document.getElementById('replacementModal').classList.add('hidden'); }

function addInkRowModal(){
    const wrapper = document.getElementById('modal_inks_wrapper');
    const template = document.getElementById('inkTemplate');
    const clone = template.cloneNode(true); clone.id=''; clone.classList.remove('hidden');
    wrapper.appendChild(clone); updateHarga(clone); updateRemoveButtonsModal(); return clone;
}

function updateRemoveButtonsModal(){
    const wrapper = document.getElementById('modal_inks_wrapper');
    const items = wrapper.querySelectorAll('.ink-item');
    items.forEach(row=>{
        const btn = row.querySelector('.remove-ink-row');
        btn.disabled = items.length===1;
        btn.classList.toggle('opacity-50', items.length===1);
    });
}

document.getElementById('modal_inks_wrapper').addEventListener('click', function(e){
    if(e.target.classList.contains('remove-ink-row')){
        const row = e.target.closest('.ink-item');
        const wrapper = document.getElementById('modal_inks_wrapper');
        if(wrapper.querySelectorAll('.ink-item').length>1) row.remove();
        updateRemoveButtonsModal();
    }
});

document.getElementById('modal_inks_wrapper').addEventListener('change', e=>{
    if(e.target.classList.contains('ink-select')) updateHarga(e.target.closest('.ink-item'));
});
document.getElementById('modal_inks_wrapper').addEventListener('input', e=>{
    if(e.target.classList.contains('qty-input')) updateHarga(e.target.closest('.ink-item'));
});
document.getElementById('addInkBtnModal').addEventListener('click', ()=>{ addInkRowModal(); });

function updateHarga(row){
    const select = row.querySelector('.ink-select');
    const qtyInput = row.querySelector('.qty-input');
    const hargaInput = row.querySelector('.harga-input');
    const price = parseFloat(select.selectedOptions[0]?.dataset.price || 0);
    const qty = parseFloat(qtyInput.value || 0);
    hargaInput.value = price * qty;
}

// AJAX SAVE
document.getElementById('replacementForm').addEventListener('submit', function(e){
    e.preventDefault(); 
    const form = this; 
    const formData = new FormData(form);
    const inks = []; 
    document.querySelectorAll('#modal_inks_wrapper .ink-item').forEach(row=>{
        const ink_id = row.querySelector('.ink-select').value;
        const qty = row.querySelector('.qty-input').value;
        const harga = row.querySelector('.harga-input').value;
        inks.push({ink_id, qty, harga});
    });
    formData.append('inks_json', JSON.stringify(inks));

    const statusWrapper = document.getElementById('statusWrapper');
    if(!statusWrapper.classList.contains('hidden')){
        formData.append('status', document.getElementById('modal_status').value);
    }

    fetch(form.dataset.action, {method:'POST', body:formData})
    .then(res=>res.json())
    .then(data=>{ if(data.success) location.reload(); else alert(data.message || 'Failed to save replacement'); })
    .catch(err=>{ console.error(err); alert('Error saving replacement'); });
});

// DELETE
function showDeletePopup(id){
    if(confirm('Are you sure you want to delete this replacement?')){
        fetch('<?= site_url("replacement/delete") ?>/'+id, {method:'POST'})
        .then(res=>res.json())
        .then(data=>{ if(data.success) location.reload(); else alert(data.message || 'Failed to delete'); });
    }
}
</script>
</body>
</html>

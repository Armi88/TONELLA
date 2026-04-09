<form action="<?= base_url('replacement/add'); ?>" method="post" class="space-y-4 bg-gray-800 p-6 rounded-lg shadow-md">
    <div>
        <label class="block mb-1">Location</label>
        <input type="text" name="location" class="w-full p-2 rounded bg-gray-700 border border-gray-600" required>
    </div>
    <div>
        <label class="block mb-1">Division</label>
        <input type="text" name="division" class="w-full p-2 rounded bg-gray-700 border border-gray-600" required>
    </div>
    <div>
        <label class="block mb-1">Select Toner</label>
        <select name="ink_id" class="w-full p-2 rounded bg-gray-700 border border-gray-600" required>
            <option value="">-- Pilih Ink --</option>
            <?php foreach($inks as $ink): ?>
                <option value="<?= $ink->id ?>"><?= $ink->name ?> (Stock: <?= $ink->stock ?>)</option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label class="block mb-1">Quantity</label>
        <input type="number" name="quantity" class="w-full p-2 rounded bg-gray-700 border border-gray-600" required>
    </div>
    <div>
        <label class="block mb-1">Notes</label>
        <textarea name="notes" class="w-full p-2 rounded bg-gray-700 border border-gray-600"></textarea>
    </div>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded">Save</button>
</form>

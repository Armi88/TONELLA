<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Ink</title>
<link href="<?= base_url('tailwind.css'); ?>" rel="stylesheet">
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">

<header class="bg-gray-800 shadow p-4 flex justify-between items-center">
    <h1 class="text-2xl font-bold">Manage Ink</h1>
    <a href="<?= base_url('dashboard'); ?>" 
       class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded transition">Back</a>
</header>

<main class="p-6">
    <a href="<?= base_url('ink/add'); ?>" class="bg-green-600 hover:bg-green-700 px-4 py-2 rounded mb-4 inline-block">Add Ink</a>

    <table class="min-w-full bg-gray-800 rounded-lg shadow overflow-hidden">
        <thead>
            <tr class="bg-gray-700">
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Stock</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($inks as $ink): ?>
            <tr class="border-b border-gray-700">
                <td class="p-3"><?= $ink->id ?></td>
                <td class="p-3"><?= $ink->name ?></td>
                <td class="p-3"><?= $ink->stock ?></td>
                <td class="p-3">
                    <a href="<?= base_url('ink/edit/'.$ink->id) ?>" class="bg-yellow-500 hover:bg-yellow-600 px-2 py-1 rounded">Edit</a>
                    <a href="<?= base_url('ink/delete/'.$ink->id) ?>" class="bg-red-600 hover:bg-red-700 px-2 py-1 rounded" onclick="return confirm('Delete this item?')">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>

<?php $this->load->view('partials/footer'); ?>
</body>
</html>

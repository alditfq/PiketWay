<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Manajemen Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
    <style>
        body.dark {
            background-color: #0b1120;
            /* halaman gelap */
            color: #e6eef8;
        }

        /* Kartu / kontainer putih -> gelap */
        body.dark .bg-white {
            background-color: #1C2327 !important;
            color: #e6eef8;
        }

        /* teks abu-abu -> lebih terang untuk gelap */
        body.dark .text-gray-700,
        body.dark .text-gray-500,
        body.dark .text-gray-700 a {
            color: #cfe8ff !important;
        }

        /* latar baris table header */
        body.dark .bg-gray-100 {
            background-color: rgba(255, 255, 255, 0.03) !important;
            color: #d7e9ff !important;
        }

        /* badge warna */
        body.dark .bg-green-100 {
            background-color: rgba(34, 197, 94, 0.12) !important;
            color: #86efac !important;
        }

        body.dark .bg-yellow-100 {
            background-color: rgba(250, 204, 21, 0.08) !important;
            color: #fef08a !important;
        }

        body.dark .bg-gray-100 {
            background-color: rgba(255, 255, 255, 0.03) !important;
            color: #cbd5e1 !important;
        }

        /* border warna */
        body.dark .border {
            border-color: rgba(255, 255, 255, 0.06) !important;
        }

        /* tombol utama biru */
        body.dark .bg-blue-600 {
            background-color: #0f6fbf !important;
            color: #ffffff !important;
        }

        body.dark .bg-blue-700:hover {
            background-color: #155fa3 !important;
        }

        body.dark .bg-blue-600:hover {
            background-color: #155fa3 !important;
        }

        /* tombol sekunder */
        body.dark .bg-gray-200 {
            background-color: rgba(255, 255, 255, 0.03) !important;
            color: #d1d8e6 !important;
        }

        body.dark .bg-gray-300:hover {
            background-color: rgba(255, 255, 255, 0.04) !important;
        }

        /* modal overlay */
        body.dark .bg-black.bg-opacity-50 {
            background-color: rgba(2, 6, 23, 0.7) !important;
        }

        /* input, select, textarea */
        body.dark input[type="text"],
        body.dark input[type="password"],
        body.dark select,
        body.dark textarea {
            background-color: #071224 !important;
            color: #e6eef8 !important;
            border-color: rgba(255, 255, 255, 0.06) !important;
        }

        /* ikon warna */
        body.dark .material-symbols-outlined {
            color: #e6eef8;
        }

        /* empty state text */
        body.dark .text-gray-500 {
            color: #9aa7bf !important;
        }

        /* tombol action (edit/delete) */
        body.dark .text-blue-600 {
            color: #7fb0ff !important;
        }

        body.dark .text-blue-800:hover {
            color: #121315ff !important;
        }

        body.dark .text-red-600 {
            color: #ff7b88 !important;
        }

        body.dark .text-red-800:hover {
            color: #ff9aa8 !important;
        }

        /* memastikan box shadows halus pada gelap */
        body.dark .shadow-md {
            box-shadow: 0 6px 18px rgba(2, 6, 23, 0.6);
        }

        body.dark .shadow-lg {
            box-shadow: 0 12px 30px rgba(2, 6, 23, 0.7);
        }

        /* responsive tweak - border-collapse tetap terlihat */
        body.dark table {
            border-color: rgba(255, 255, 255, 0.03);
        }

        /* Hover row */
        body.dark tr.hover\:bg-gray-50:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }
    </style>
</head>

<body class="dark min-h-screen font-[Poppins] flex flex-col">
    <header class="relative flex items-center justify-between rounded-b-2xl bg-gradient-to-r from-blue-600 to-teal-500 p-4 shadow-lg">
        <a href="<?php echo e(route('dashboard.kelas')); ?>" class="p-2 rounded-full hover:bg-white/20 transition">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h1 class="text-lg font-bold">Manajemen Siswa</h1>
        <button id="darkModeToggle" class="p-2 rounded-full hover:bg-white/20 transition"></button>
    </header>

    <!-- Content -->
    <main class="flex-grow container mx-auto p-6">
        <!-- Tombol Tambah -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-lg font-semibold text-gray-700">Daftar Siswa</h2>
            <button onclick="openModal('createModal')"
                class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
                <span class="material-symbols-outlined">add</span>
                Tambah Siswa
            </button>
        </div>

        <!-- Table -->
        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-100 text-gray-700">
                        <th class="p-3 border">#</th>
                        <th class="p-3 border">Nama</th>
                        <th class="p-3 border">NIS</th>
                        <th class="p-3 border">Role</th>
                        <th class="p-3 border text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="p-3 border"><?php echo e($index + 1); ?></td>
                        <td class="p-3 border"><?php echo e($siswa->nama); ?></td>
                        <td class="p-3 border"><?php echo e($siswa->nis); ?></td>
                        <td class="p-3 border">
                            <?php if($siswa->role === 'ketua_kelas'): ?>
                            <span class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-sm font-semibold">Ketua Kelas</span>
                            <?php elseif($siswa->role === 'ketua_hari'): ?>
                            <span class="px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 text-sm font-semibold">Ketua Hari</span>
                            <?php else: ?>
                            <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-700 text-sm font-semibold">Siswa</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 border text-center flex justify-center gap-2">
                            <!-- Tombol Edit -->
                            <button
                                class="text-blue-600 hover:text-blue-800"
                                data-id="<?php echo e($siswa->id); ?>"
                                data-nama="<?php echo e($siswa->nama); ?>"
                                data-nis="<?php echo e($siswa->nis); ?>"
                                data-role="<?php echo e($siswa->role); ?>"
                                onclick="openEditModal(this)">
                                <span class="material-symbols-outlined">edit</span>
                            </button>
                            <!-- Tombol Hapus -->
                            <form action="<?php echo e(route('siswa.destroy', $siswa->id)); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus?')"
                                    class="text-red-600 hover:text-red-800">
                                    <span class="material-symbols-outlined">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center text-gray-500 p-4">Belum ada data siswa.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
    <!-- Modal Tambah -->
    <div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 shadow-lg">
            <h2 class="text-lg font-bold mb-4">Tambah Siswa</h2>
            <form action="<?php echo e(route('siswa.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label class="block text-sm font-medium">Nama</label>
                    <input type="text" name="nama" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">NIS</label>
                    <input type="text" name="nis" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">Role</label>
                    <select name="role" id="createRole" onchange="togglePassword('create')" class="w-full border rounded px-3 py-2">
                        <option value="siswa">Siswa</option>
                        <option value="ketua_kelas">Ketua Kelas</option>
                        <option value="ketua_hari">Ketua Hari</option>
                    </select>
                </div>
                <div class="mb-3 hidden" id="createPasswordField">
                    <label class="block text-sm font-medium">Password</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div class="bg-white p-6 rounded-lg w-96 shadow-lg">
            <h2 class="text-lg font-bold mb-4">Edit Siswa</h2>
            <form id="editForm" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="mb-3">
                    <label class="block text-sm font-medium">Nama</label>
                    <input type="text" id="edit_nama" name="nama" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">NIS</label>
                    <input type="text" id="edit_nis" name="nis" required class="w-full border rounded px-3 py-2">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">Role</label>
                    <select id="edit_role" name="role" onchange="togglePassword('edit')" class="w-full border rounded px-3 py-2">
                        <option value="siswa">Siswa</option>
                        <option value="ketua_kelas">Ketua Kelas</option>
                        <option value="ketua_hari">Ketua Hari</option>
                    </select>
                </div>
                <div class="mb-3 hidden" id="editPasswordField">
                    <label class="block text-sm font-medium">Password (Opsional)</label>
                    <input type="password" name="password" class="w-full border rounded px-3 py-2">
                </div>
                <div class="flex justify-end gap-2 mt-4">
                    <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        function openEditModal(el) {
            document.getElementById('editForm').action = "/siswa/" + el.dataset.id;
            document.getElementById('edit_nama').value = el.dataset.nama;
            document.getElementById('edit_nis').value = el.dataset.nis;
            document.getElementById('edit_role').value = el.dataset.role;
            togglePassword('edit');
            openModal('editModal');
        }

        function togglePassword(prefix) {
            let role = document.getElementById(prefix + '_role')?.value || document.getElementById(prefix + 'Role')?.value;
            let field = document.getElementById(prefix + 'PasswordField');
            if (role === 'ketua_kelas' || role === 'ketua_hari') {
                field.classList.remove('hidden');
            } else {
                field.classList.add('hidden');
            }
        }
    </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/siswa/index.blade.php ENDPATH**/ ?>
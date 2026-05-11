<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kelola Jadwal Mingguan - PiketWay</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }

      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    .animate-fadeIn {
      animation: fadeIn 0.2s ease-out;
    }

    /* ================= DARK MODE ================= */
    body.dark {
      background-color: #1E293B;
      color: #F1F5F9;
    }

    /* Card / container */
    body.dark .bg-white {
      background-color: #334155 !important;
      color: #F1F5F9;
    }

    /* Text */
    body.dark .text-gray-900,
    body.dark .text-gray-700,
    body.dark .text-gray-600,
    body.dark .text-gray-500 {
      color: #CBD5E1 !important;
    }

    /* Table header */
    body.dark thead.bg-gray-200 {
      background-color: #2D3748 !important;
      color: #E2E8F0 !important;
    }

    /* Hover row */
    body.dark tr.hover\:bg-gray-50:hover {
      background-color: rgba(255, 255, 255, 0.05) !important;
    }

    /* Alert box */
    body.dark .bg-green-100 {
      background-color: rgba(34, 197, 94, 0.15) !important;
      color: #86EFAC !important;
    }

    body.dark .bg-red-100 {
      background-color: rgba(239, 68, 68, 0.15) !important;
      color: #FCA5A5 !important;
    }

    /* Border */
    body.dark .border,
    body.dark table tr {
      border-color: rgba(255, 255, 255, 0.08) !important;
    }

    /* Tombol biru */
    body.dark .bg-blue-600 {
      background-color: #3B82F6 !important;
      color: #ffffff !important;
    }

    body.dark .hover\:bg-blue-700:hover {
      background-color: #2563EB !important;
    }

    /* Tombol abu */
    body.dark .bg-gray-500 {
      background-color: #475569 !important;
      color: #E2E8F0 !important;
    }

    body.dark .hover\:bg-gray-600:hover {
      background-color: #64748B !important;
    }

    body.dark .bg-gray-300 {
      background-color: #475569 !important;
      color: #E2E8F0 !important;
    }

    body.dark .hover\:bg-gray-400:hover {
      background-color: #64748B !important;
    }

    /* Modal overlay */
    body.dark .bg-black\/50 {
      background-color: rgba(15, 23, 42, 0.7) !important;
    }

    /* Input & Select */
    body.dark input[type="text"],
    body.dark input[type="password"],
    body.dark select,
    body.dark textarea {
      background-color: #1E293B !important;
      color: #F1F5F9 !important;
      border-color: rgba(255, 255, 255, 0.1) !important;
    }

    /* Icon */
    body.dark .material-symbols-outlined {
      color: #E2E8F0;
    }

    /* Aksi table */
    body.dark .text-blue-600 {
      color: #60A5FA !important;
    }

    body.dark .hover\:text-blue-800:hover {
      color: #93C5FD !important;
    }

    body.dark .text-red-600 {
      color: #F87171 !important;
    }

    body.dark .hover\:text-red-800:hover {
      color: #FCA5A5 !important;
    }

    /* Shadow */
    body.dark .shadow-md {
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.4);
    }

    body.dark .shadow-lg {
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5);
    }

    @keyframes fadeInDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fadeInDown {
      animation: fadeInDown 0.5s ease-out;
    }

    .hover\:scale-[1.01] {
  transform: scale(1.01);
}

  </style>
</head>

<body class="dark text-gray-900 min-h-screen flex flex-col">
  <header class="flex flex-wrap items-center justify-between bg-gradient-to-r from-blue-600 to-teal-500 text-white px-4 py-3 shadow-lg">
    <a href="<?php echo e(route('dashboard.kelas')); ?>" class="p-2 rounded-full hover:bg-white/20 transition">
      <span class="material-symbols-outlined">arrow_back</span>
    </a>
    <h1 class="text-base sm:text-lg font-bold text-center flex-1">Kelola Jadwal Mingguan</h1>
    <button onclick="openModal('createModal')"
      class="flex items-center gap-2 bg-white text-blue-600 px-3 py-2 rounded-lg shadow hover:bg-gray-100 transition mt-2 sm:mt-0">
      <span class="material-symbols-outlined">add</span>
      <span class="hidden sm:inline">Tambah Jadwal</span>
    </button>
  </header>

  <main class="flex-grow p-6 animate-fadeInDown">
    <div class="bg-white shadow-md rounded-lg overflow-hidden">
      <?php if(session('success')): ?>
      <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        <?php echo e(session('success')); ?>

      </div>
      <?php endif; ?>

      <?php if($errors->any()): ?>
      <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        <ul>
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <li><?php echo e($error); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
      <?php endif; ?>

      <div class="overflow-x-auto">
        <table class="w-full border-collapse text-sm sm:text-base">
          <thead class="bg-gray-200 text-gray-700">
            <tr>
              <th class="p-2 sm:p-3 text-left">Hari</th>
              <th class="p-2 sm:p-3 text-left">Ketua Hari</th>
              <th class="p-2 sm:p-3 text-left">Siswa Bertugas</th>
              <th class="p-2 sm:p-3 text-center">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $jadwal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr class="border-b hover:bg-gray-50 transition">
              <!-- Hari -->
              <td class="p-3 font-semibold text-blue-600">
                <?php echo e($jadwal->hari); ?>

              </td>

              <!-- Ketua Hari -->
              <td class="p-3"><?php echo e($jadwal->ketuaHari->nama ?? '-'); ?></td>

              <!-- Siswa Bertugas -->
              <td class="p-3">
                <ul class="list-disc ml-5 text-gray-700">
                  <?php $__currentLoopData = $jadwal->siswaBawahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><?php echo e($siswa->nama); ?></li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
              </td>

              <td class="p-3 flex justify-center gap-3">
                <!-- Edit -->
                <a href="javascript:void(0)"
                  onclick="openEditModal({ 
                    id: <?php echo e($jadwal->id); ?>, 
                    hari: '<?php echo e($jadwal->hari); ?>', 
                    ketua_hari_id: <?php echo e($jadwal->ketua_hari_id); ?>, 
                    siswa_bawahan: <?php echo json_encode($jadwal->siswaBawahan->pluck('id'), 15, 512) ?> 
                  })"
                  class="text-blue-600 hover:text-blue-800">
                  <span class="material-symbols-outlined">edit</span>
                </a>

                <!-- Hapus -->
                <button onclick="openDeleteModal(<?php echo e($jadwal->id); ?>)"
                  class="text-red-600 hover:text-red-800">
                  <span class="material-symbols-outlined">delete</span>
                </button>
              </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
              <td colspan="4" class="text-center p-4 text-gray-500">
                Belum ada jadwal piket
              </td>
            </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>

  <!-- Modal Tambah -->
  <div id="createModal" class="hidden fixed inset-0 bg-black/50 items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 animate-fadeIn">
      <h2 class="text-lg font-bold mb-4">Tambah Jadwal</h2>
      <form action="<?php echo e(route('jadwal.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
          <label class="block mb-1 font-medium">Hari</label>
          <select name="hari" class="w-full border rounded-lg p-2" required>
            <option value="senin">Senin</option>
            <option value="selasa">Selasa</option>
            <option value="rabu">Rabu</option>
            <option value="kamis">Kamis</option>
            <option value="jumat">Jumat</option>
          </select>
        </div>
        <!-- Ketua Hari -->
        <div class="mb-3">
          <label class="block mb-1 font-medium">Ketua Hari</label>
          <select name="ketua_hari_id" class="w-full border rounded-lg p-2" required>
            <?php $__currentLoopData = $ketuaHaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($siswa->id); ?>"><?php echo e($siswa->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>

        <!-- Siswa Bertugas -->
        <div class="mb-4">
          <label class="block mb-1 font-medium">Siswa Bertugas</label>
          <select name="siswa_bawahan[]" class="w-full border rounded-lg p-2" multiple required>
            <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($siswa->id); ?>"><?php echo e($siswa->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <p class="text-xs text-gray-500 mt-1">* Pilih lebih dari satu dengan Ctrl/Command</p>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="closeModal('createModal')"
            class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">Batal</button>
          <button type="submit"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit -->
  <div id="editModal" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center transition-opacity duration-300 opacity-0">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6 transform scale-90 transition-transform duration-300">
      <h2 class="text-lg font-bold mb-4">Edit Jadwal</h2>
      <form id="editForm" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <div class="mb-3">
          <label class="block mb-1 font-medium">Hari</label>
          <select name="hari" id="edit_hari" class="w-full border rounded-lg p-2" required>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jum'at">Jumat</option>
          </select>
        </div>
        <div class="mb-3">
          <label class="block mb-1 font-medium">Ketua Hari</label>
          <select name="ketua_hari_id" id="edit_ketua" class="w-full border rounded-lg p-2">
            <?php $__currentLoopData = $ketuaHaris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($siswa->id); ?>"><?php echo e($siswa->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </div>
        <div class="mb-4">
          <label class="block mb-1 font-medium">Siswa Bertugas</label>
          <select name="siswa_bawahan[]" id="edit_siswa" class="w-full border rounded-lg p-2" multiple>
            <?php $__currentLoopData = $siswas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $siswa): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($siswa->id); ?>"><?php echo e($siswa->nama); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <p class="text-xs text-gray-500 mt-1">* Pilih lebih dari satu dengan Ctrl/Command</p>
        </div>
        <div class="flex justify-end gap-2">
          <button type="button" onclick="closeEditModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg">Batal</button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg">Update</button>
        </div>
      </form>
    </div>
  </div>

  <div id="deleteModal" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg w-96 p-6 text-center transform scale-95 opacity-0 transition-all duration-200">
      <h2 class="text-lg font-bold mb-4">Hapus Jadwal</h2>
      <p class="text-gray-600 mb-6">Yakin ingin menghapus jadwal ini?</p>
      <form id="deleteForm" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('DELETE'); ?>
        <div class="flex justify-center gap-3">
          <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</button>
          <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openModal(id) {
      document.getElementById(id).classList.remove("hidden");
      document.getElementById(id).classList.add("flex");
    }

    function closeModal(id) {
      document.getElementById(id).classList.add("hidden");
      document.getElementById(id).classList.remove("flex");
    }

    const editModal = document.getElementById("editModal");
    const modalContent = editModal.querySelector("div");

    function openEditModal(data) {
      document.getElementById("editForm").action = "/jadwal/" + data.id;
      document.getElementById("edit_ketua").value = data.ketua_hari_id;

      // isi siswa bertugas
      const siswaSelect = document.getElementById("edit_siswa");
      [...siswaSelect.options].forEach(opt => {
        opt.selected = data.siswa_bawahan.includes(parseInt(opt.value));
      });

      editModal.classList.remove("hidden");
      setTimeout(() => {
        editModal.classList.remove("opacity-0");
        modalContent.classList.remove("scale-90");
        modalContent.classList.add("scale-100");
      }, 50);
    }

    function closeEditModal() {
      editModal.classList.add("opacity-0");
      modalContent.classList.remove("scale-100");
      modalContent.classList.add("scale-90");
      setTimeout(() => {
        editModal.classList.add("hidden");
      }, 300);
    }

    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const deleteContent = deleteModal.querySelector("div");

    function openDeleteModal(id) {
      deleteForm.action = "/jadwal/" + id;
      deleteModal.classList.remove("hidden");
      setTimeout(() => {
        deleteContent.classList.remove("scale-95", "opacity-0");
        deleteContent.classList.add("scale-100", "opacity-100");
      }, 10);
    }

    function closeDeleteModal() {
      deleteContent.classList.remove("scale-100", "opacity-100");
      deleteContent.classList.add("scale-95", "opacity-0");
      setTimeout(() => deleteModal.classList.add('hidden'), 200);
    }
  </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/jadwal/index.blade.php ENDPATH**/ ?>
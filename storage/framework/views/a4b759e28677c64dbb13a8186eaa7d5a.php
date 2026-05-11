<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Ketua Hari - PiketWay</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
</head>

<body class="bg-gray-100 font-[Poppins] bg-[#111618]">

  <main class="space-y-6 pb-6">
    <!-- Header -->
    <section class="relative bg-gradient-to-br from-blue-600 to-teal-500 rounded-b-[3rem] px-6 pt-10 pb-16 text-white shadow-lg">
      <div class="absolute top-4 right-4 flex items-center gap-2">
        <!-- Logout -->
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline-block">
          <?php echo csrf_field(); ?>
          <button type="submit" class="flex items-center justify-center rounded-full h-10 w-10 bg-white/20 text-white hover:bg-white/40 transition" title="Logout">
            <span class="material-symbols-outlined text-2xl">logout</span>
          </button>
        </form>
        <!-- Menu -->
        <button id="menuButton" class="flex items-center justify-center rounded-full h-10 w-10 bg-white/20 text-white hover:bg-white/40 transition">
          <span class="material-symbols-outlined text-2xl">menu</span>
        </button>
      </div>


      <!-- Profile -->
      <div class="relative flex flex-col items-center text-center mt-6">
        <div class="w-16 h-16 rounded-full bg-green-600 flex items-center justify-center shadow-md">
          <span class="material-symbols-outlined text-white text-3xl">calendar_month</span>
        </div>
        <h1 class="text-xl font-bold text-white mt-3 drop-shadow"><?php echo e($user->nama); ?></h1>
        <p class="text-sm text-white/90">Selamat Bertugas, Petugas Piket!</p>
      </div>
    </section>

    <!-- Info Hari -->
    <section class="p-6 -mt-20">
      <div class="bg-blue-100 p-4 rounded-2xl shadow-md flex items-center justify-around text-center mb-6">
        <div>
          <h3 class="text-sm font-semibold text-gray-800">Hari Piket</h3>
          <p class="text-xs text-gray-600">
            <?php echo e($jadwal->hari ?? '-'); ?>

          </p>
        </div>
        <div class="w-px h-10 bg-gray-300"></div>
        <div>
          <h3 class="text-sm font-semibold text-gray-800">Siswa Bertugas</h3>
          <p class="text-xs text-gray-600"><?php echo e($bawahan->count()); ?> Siswa</p>
        </div>
      </div>

      <!-- Card Menu -->
      <div class="grid grid-cols-1 gap-5">
        <!-- Jadwal -->
        <a href="<?php echo e(route('jadwal.mingguan')); ?>"
          class="bg-indigo-200 p-4 rounded-2xl shadow hover:shadow-lg transition flex items-center gap-4">
          <div class="flex items-center justify-center rounded-full h-12 w-12 bg-indigo-300">
            <span class="material-symbols-outlined text-3xl text-indigo-700">event_note</span>
          </div>
          <div>
            <h3 class="text-base font-semibold text-gray-900">Jadwal Piket Mingguan</h3>
            <p class="text-xs text-gray-700 mt-1">Lihat jadwal mingguan kamu</p>
          </div>
        </a>

        <!-- Laporan -->
        <a href="<?php echo e(route('laporan.harian')); ?>"
          class="bg-rose-200 p-4 rounded-2xl shadow hover:shadow-lg transition flex items-center justify-between">
          <div>
            <h3 class="text-base font-semibold text-gray-900">Laporan Piket</h3>
            <p class="text-xs text-gray-700 mt-1">Catat dulu biar ga ada yang ngeles</p>
          </div>
          <div class="flex items-center justify-center rounded-full h-12 w-12 bg-rose-300">
            <span class="material-symbols-outlined text-3xl text-rose-700">assignment</span>
          </div>
        </a>
      </div>
    </section>
  </main>

  <!-- Sidebar -->
  <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none"></div>
  <aside id="sidebar" class="fixed top-0 right-0 h-full w-72 bg-white shadow-lg z-50 transform translate-x-full transition">
    <div class="p-6">
      <div class="flex justify-between items-center mb-8">
        <h2 class="text-xl font-bold text-gray-900">Menu</h2>
        <button id="closeMenuButton" class="text-gray-500 hover:text-blue-600">
          <span class="material-symbols-outlined text-2xl">close</span>
        </button>
      </div>
      <nav class="flex flex-col gap-4">
        <a href="<?php echo e(route('dashboard.hari')); ?>" class="flex items-center gap-4 p-3 rounded-lg bg-blue-50 text-blue-600">
          <span class="material-symbols-outlined">dashboard</span>
          <p class="text-base font-semibold">Dashboard</p>
        </a>
        <a href="<?php echo e(route('jadwal.mingguan')); ?>" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-100 transition">
          <span class="material-symbols-outlined">calendar_month</span>
          <p class="text-base">Jadwal</p>
        </a>
        <a href="<?php echo e(route('laporan.harian')); ?>" class="flex items-center gap-4 p-3 rounded-lg hover:bg-gray-100 transition">
          <span class="material-symbols-outlined">assignment</span>
          <p class="text-base">Laporan</p>
        </a>
      </nav>
    </div>
  </aside>

  <!-- Script -->
  <script>
    const menuButton = document.getElementById('menuButton');
    const closeMenuButton = document.getElementById('closeMenuButton');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const themeToggle = document.getElementById('theme-toggle');

    menuButton.addEventListener('click', () => {
      sidebar.classList.remove('translate-x-full');
      overlay.classList.remove('opacity-0', 'pointer-events-none');
      overlay.classList.add('opacity-100');
    });

    closeMenuButton.addEventListener('click', closeSidebar);
    overlay.addEventListener('click', closeSidebar);

    function closeSidebar() {
      sidebar.classList.add('translate-x-full');
      overlay.classList.add('opacity-0', 'pointer-events-none');
      overlay.classList.remove('opacity-100');
    }
  </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/dashboard/hari.blade.php ENDPATH**/ ?>
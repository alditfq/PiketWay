<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Ketua Kelas - PiketWay</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary-color: #3b82f6;
      --secondary-color: #10b981;
      --soft-blue: #eff6ff;
      --soft-green: #f0fdf4;
      --bg-light: #f8fafc;
      --bg-dark: #1f2937;
      --text-light: #f9fafb;
      --text-dark: #111827;
      --card-light: #ffffff;
      --card-dark: #374151;
    }

    .dark {
      --bg-light: #1f2937;
      --bg-dark: #f8fafc;
      --text-light: #111827;
      --text-dark: #f9fafb;
      --card-light: #374151;
      --card-dark: #ffffff;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: var(--bg-light);
      color: var(--text-dark);
    }

    .bg-card {
      background-color: var(--card-light);
    }

    .text-main {
      color: var(--text-dark);
    }

    .text-subtle {
      color: var(--text-dark);
      opacity: 0.8;
    }

    #sidebar {
      transition: transform 0.3s ease-in-out;
    }

    #sidebar.translate-x-full {
      transform: translateX(100%);
    }

    #sidebar-overlay {
      transition: opacity 0.3s ease-in-out;
    }
  </style>
</head>

<body class="transition-colors duration-300 bg-[#111618] text-white font-[Plus Jakarta Sans] min-h-screen">

  <div class="relative flex size-full min-h-screen flex-col overflow-x-hidden">
    <div class="flex-grow">
      <main class="space-y-6 pb-6">

        <!-- Header -->
        <section class="relative bg-gradient-to-br from-blue-600 to-teal-500 rounded-b-[2.5rem] px-6 pt-8 pb-8 text-white shadow-lg animate-fadeIn">
          <div class="relative z-10 flex items-center justify-between">
            <div class="flex items-center gap-4">
              <div class="w-16 h-16 rounded-full bg-blue-700 flex items-center justify-center shadow-md">
                <span class="material-symbols-outlined text-white text-3xl">school</span>
              </div>
              <div>
                <h1 class="text-lg font-bold text-white"><?php echo e($user->nama ?? 'User'); ?></h1>
                <p class="text-xs text-gray-200">Selamat Datang, Ketua Kelas!</p>
              </div>
            </div>
            <div class="flex items-center gap-2">
              <button id="menuButton" class="flex items-center justify-center rounded-full h-9 w-9 bg-white/20 text-white hover:bg-white/40 transition">
                <span class="material-symbols-outlined text-2xl">menu</span>
              </button>
              <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline-block">
                <?php echo csrf_field(); ?>
                <button type="submit" class="flex items-center justify-center rounded-full h-10 w-10 bg-white/20 text-white hover:bg-white/40 transition" title="Logout">
                  <span class="material-symbols-outlined text-2xl">logout</span>
                </button>
              </form>
            </div>
          </div>
        </section>

        <!-- Content -->
        <section class="p-6 -mt-12 animate-fadeIn">
          <!-- Jadwal Hari Ini -->
          <div class="bg-[#1C2327] p-6 rounded-2xl shadow-md mb-6 hover:shadow-lg hover:shadow-blue-500/30 transition">
            <h2 class="text-lg font-bold text-white mb-2">Jadwal Piket Hari Ini</h2>
            <p class="text-sm text-gray-400 mb-4"><?php echo e(now()->translatedFormat('l, d F Y')); ?></p>
            <a href="<?php echo e(route('laporan.today')); ?>"
              class="inline-block w-full text-center bg-blue-600 text-white font-bold py-3 px-6 rounded-full shadow-md hover:bg-blue-700 transition transform hover:scale-104">
              Cek Kehadiran
            </a>
          </div>

          <!-- Menu Cards -->
          <div class="grid grid-cols-2 gap-5">
            <!-- Kelola User -->
            <a href="<?php echo e(route('siswa.index')); ?>"
              class="bg-[#1C2327] p-4 rounded-2xl shadow-sm transition flex flex-col items-center text-center 
           animate-fadeIn delay-1 hover:shadow-xl hover:ring-2 hover:ring-blue-400/40 hover:scale-104 transform transition">
              <div class="flex items-center justify-center rounded-full size-16 bg-blue-900 mb-3">
                <span class="material-symbols-outlined text-3xl text-blue-400">groups</span>
              </div>
              <h3 class="text-sm font-semibold text-white">Kelola User (Siswa)</h3>
            </a>

            <!-- Kelola Laporan -->
            <a href="<?php echo e(route('laporan.rekap')); ?>"
              class="bg-[#1C2327] p-4 rounded-2xl shadow-sm transition flex flex-col items-center text-center 
           animate-fadeIn delay-2 hover:shadow-xl hover:ring-2 hover:ring-green-400/40 hover:scale-104 transform transition">
              <div class="flex items-center justify-center rounded-full size-16 bg-green-900 mb-3">
                <span class="material-symbols-outlined text-3xl text-green-400">summarize</span>
              </div>
              <h3 class="text-sm font-semibold text-white">Kelola Laporan Piket</h3>
            </a>

            <!-- Lihat Jadwal -->
            <a href="<?php echo e(route('jadwal.mingguan')); ?>"
              class="bg-[#1C2327] p-4 rounded-2xl shadow-sm transition flex flex-col items-center text-center 
           animate-fadeIn delay-3 hover:shadow-xl hover:ring-2 hover:ring-purple-400/40 hover:scale-104 transform transition">
              <div class="flex items-center justify-center rounded-full size-16 bg-purple-900 mb-3">
                <span class="material-symbols-outlined text-3xl text-purple-400">event_note</span>
              </div>
              <h3 class="text-sm font-semibold text-white">Lihat Jadwal Piket</h3>
            </a>

            <!-- Kelola Jadwal -->
            <?php if(auth()->user()->role === 'ketua_kelas'): ?>
            <a href="<?php echo e(route('jadwal.index')); ?>"
              class="bg-[#1C2327] p-4 rounded-2xl shadow-sm transition flex flex-col items-center text-center 
           animate-fadeIn delay-4 hover:shadow-xl hover:ring-2 hover:ring-yellow-400/40 hover:scale-104 transform transition">
              <div class="flex items-center justify-center rounded-full size-16 bg-yellow-900 mb-3">
                <span class="material-symbols-outlined text-3xl text-yellow-400">event_note</span>
              </div>
              <h3 class="text-sm font-semibold text-white">Kelola Jadwal Piket</h3>
            </a>
            <?php endif; ?>
          </div>

        </section>
      </main>
    </div>
  </div>

  <!-- Sidebar -->
  <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none"></div>
  <aside id="sidebar" class="fixed top-0 right-0 h-full w-72 bg-card shadow-lg z-50 transform translate-x-full">
    <div class="p-6">
      <div class="flex justify-between items-center mb-8">
        <h2 class="text-xl font-bold text-main">Menu</h2>
        <button id="closeMenuButton" class="text-gray-500 hover:text-[var(--primary-color)]">
          <span class="material-symbols-outlined text-2xl">close</span>
        </button>
      </div>
      <nav class="flex flex-col gap-4">
        <a href="<?php echo e(route('dashboard.kelas')); ?>" class="flex items-center gap-4 p-3 rounded-lg text-[var(--primary-color)] bg-blue-50">
          <span class="material-symbols-outlined">dashboard</span>
          <p class="text-base font-semibold">Dashboard</p>
        </a>
        <a href="<?php echo e(route('jadwal.mingguan')); ?>" class="flex items-center gap-4 p-3 rounded-lg text-[var(--secondary-color)] hover:bg-gray-300 transition">
          <span class="material-symbols-outlined">calendar_month</span>
          <p class="text-base">Jadwal</p>
        </a>
        <a href="<?php echo e(route('siswa.index')); ?>" class="flex items-center gap-4 p-3 rounded-lg text-[var(--secondary-color)] hover:bg-gray-300 transition">
          <span class="material-symbols-outlined">groups</span>
          <p class="text-base">Anggota</p>
        </a>
      </nav>
    </div>
  </aside>

  <!-- Script -->
  <script>
    const menuButton = document.getElementById('menuButton');
    const closeMenuButton = document.getElementById('closeMenuButton');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');

    menuButton.addEventListener('click', () => {
      sidebar.classList.remove('translate-x-full');
      sidebarOverlay.classList.remove('opacity-0', 'pointer-events-none');
      sidebarOverlay.classList.add('opacity-100');
    });
    closeMenuButton.addEventListener('click', closeSidebar);
    sidebarOverlay.addEventListener('click', closeSidebar);

    function closeSidebar() {
      sidebar.classList.add('translate-x-full');
      sidebarOverlay.classList.add('opacity-0', 'pointer-events-none');
      sidebarOverlay.classList.remove('opacity-100');
    }
  </script>
</body>

</html><?php /**PATH C:\xampp\htdocs\piketway\resources\views/dashboard/kelas.blade.php ENDPATH**/ ?>